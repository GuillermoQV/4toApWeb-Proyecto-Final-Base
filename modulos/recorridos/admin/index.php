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
<link rel="stylesheet" href="<?= e(RUTA_BASE . '/modulos/recorridos/css/admin-tabla.css') ?>">
<p><a href="<?= e(RUTA_BASE . '/panel.php') ?>">Volver al panel</a></p>
<?php if ($puedeCrear): ?>
  <p><a class="boton boton--primario" href="editar.php">Nuevo recorrido</a></p>
  <?php rec_filtro_categorias($opciones, $categoria); ?>
<?php endif; ?>
<?php if (!$valido): ?>
  <p class="alerta alerta--error" role="alert">Selecciona una opción del listado.</p>
<?php elseif (!$recorridos): ?>
  <p class="vacio"><?= $categoria === null ? 'Todavía no hay recorridos en tu panel.' : 'No hay recorridos para esta selección.' ?></p>
<?php else: ?>
  <div class="rec-tabla-contenedor" role="region" aria-label="Listado de recorridos" tabindex="0">
    <table class="rec-tabla-admin" data-recorridos-tabla>
      <thead>
        <tr>
          <th scope="col">Recorrido</th>
          <th scope="col">Carrera</th>
          <th scope="col">Estado</th>
          <th scope="col">Editar</th>
          <th scope="col">Administrar escenas</th>
          <th scope="col">Ver recorrido</th>
          <?php if ($coordinacion): ?><th scope="col">Publicación</th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recorridos as $fila): ?>
          <?php
            $id = (int)$fila['id'];
            $estado = (string)$fila['estado'];
            $accion = ['borrador' => 'Publicar', 'publicado' => 'Archivar', 'archivado' => 'Desarchivar'][$estado] ?? null;
            $claseAccion = ['Publicar' => 'publicar', 'Archivar' => 'archivar', 'Desarchivar' => 'desarchivar'][$accion] ?? '';
          ?>
          <tr data-recorrido-id="<?= $id ?>" data-carrera="<?= e($fila['carrera']) ?>" data-estado="<?= e($estado) ?>">
            <th scope="row" class="rec-tabla-titulo"><?= e($fila['titulo']) ?></th>
            <td><?= e($fila['carrera']) ?></td>
            <td><span class="rec-estado rec-estado--<?= e($estado) ?>"><?= e(ucfirst($estado)) ?></span></td>
            <td><a class="boton boton--secundario rec-accion" href="editar.php?id=<?= $id ?>">Editar</a></td>
            <td><a class="boton boton--primario rec-accion rec-accion--escenas" href="escenas.php?recorrido_id=<?= $id ?>">Administrar escenas</a></td>
            <td>
              <?php if ($estado === 'publicado'): ?>
                <a class="boton boton--secundario rec-accion" href="../ver.php?id=<?= $id ?>">Ver recorrido</a>
              <?php else: ?>
                <span class="rec-no-disponible">No publicado</span>
                <a class="rec-enlace-eliminar" href="eliminar.php?id=<?= $id ?>">Eliminar</a>
              <?php endif; ?>
            </td>
            <?php if ($coordinacion): ?>
              <td>
                <?php if ($accion !== null): ?>
                  <form method="post" action="estado.php" class="rec-form-estado">
                    <?= campo_token() ?>
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button class="boton boton--primario rec-accion rec-accion-estado rec-accion-estado--<?= e($claseAccion) ?>" name="accion" value="<?= e(strtolower($accion)) ?>"><?= e($accion) ?></button>
                  </form>
                <?php endif; ?>
              </td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
<?php rec_paginador($pagina, $paginas, $categoria); ?>
<?php rec_pie(); ?>
