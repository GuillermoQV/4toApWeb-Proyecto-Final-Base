<?php
declare(strict_types=1);
require_once __DIR__ . '/../../../nucleo/comun.php';
requerir_rol('editor', 'coordinacion');
require_once __DIR__ . '/../includes/recorridos.php';

$coordinacion = rol() === 'coordinacion';
$carreraId = carrera_del_usuario();
$puedeCrear = $coordinacion || $carreraId !== null;
$opciones = ['' => 'Todas'];
if ($coordinacion) {
    $opciones['general'] = 'General';
}
if ($puedeCrear) {
    $sql = 'SELECT id, nombre FROM carreras';
    $valores = [];
    if (!$coordinacion) {
        $sql .= ' WHERE id = ?';
        $valores[] = $carreraId;
    }
    $carreras = rec_consulta($sql . ' ORDER BY nombre', $valores)->fetchAll();
    $opciones += array_column($carreras, 'nombre', 'id');
}

$filtro = $_GET['carrera'] ?? '';
$categoria = $filtro === 'general' ? 'general' : rec_id($filtro);
$valido = $filtro === '' || ($categoria !== null && isset($opciones[$categoria]));
[$recorridos, $pagina, $paginas] = rec_paginar(
    $puedeCrear && $valido ? rec_listado($coordinacion ? $categoria : $carreraId, false) : []
);
rec_cabecera('Administrar recorridos');
?>
<p><a href="<?= e(RUTA_BASE . '/panel.php') ?>">Volver al panel</a></p>
<?php if ($puedeCrear): ?>
  <p><a class="boton boton--primario" href="editar.php">Nuevo recorrido</a></p>
  <?php rec_filtro_categorias($opciones, $categoria); ?>
<?php endif; ?>
<?php if (!$valido): ?>
  <p class="alerta alerta--error" role="alert">Selecciona una opción del listado.</p>
<?php elseif (!$recorridos): ?>
  <p class="vacio"><?= $categoria === null ? 'Todavía no hay recorridos en tu panel.' : 'No hay recorridos para esta selección.' ?></p>
<?php endif; ?>
<div class="rejilla">
  <?php foreach ($recorridos as $fila): ?>
    <?php $id = (int)$fila['id']; ?>
    <article class="tarjeta tarjeta__cuerpo rec-tarjeta rec-admin-tarjeta">
      <h2 class="tarjeta__titulo"><?= e($fila['titulo']) ?></h2>
      <p><?= e($fila['carrera']) ?> · <strong><?= e(ucfirst($fila['estado'])) ?></strong></p>
      <ul>
        <li><a href="editar.php?id=<?= $id ?>">Editar recorrido</a></li>
        <li><a href="escenas.php?recorrido_id=<?= $id ?>">Administrar escenas</a></li>
        <?php if ($fila['estado'] === 'publicado'): ?>
          <li><a href="../ver.php?id=<?= $id ?>">Ver recorrido público</a></li>
        <?php else: ?>
          <li><a href="eliminar.php?id=<?= $id ?>">Eliminar recorrido</a></li>
        <?php endif; ?>
      </ul>
      <?php if ($coordinacion): ?>
        <?php $accion = ['borrador' => 'Publicar', 'publicado' => 'Archivar', 'archivado' => 'Desarchivar'][$fila['estado']]; ?>
        <form method="post" action="estado.php">
          <?= campo_token() ?>
          <input type="hidden" name="id" value="<?= $id ?>">
          <button class="boton boton--primario" name="accion" value="<?= e(strtolower($accion)) ?>"><?= e($accion) ?></button>
        </form>
      <?php endif; ?>
    </article>
  <?php endforeach; ?>
</div>
<?php rec_paginador($pagina, $paginas, $categoria); ?>
<?php rec_pie(); ?>
