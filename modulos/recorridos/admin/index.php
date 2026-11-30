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
<?php endif; ?>
