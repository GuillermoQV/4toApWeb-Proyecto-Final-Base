<?php
declare(strict_types=1);
require_once __DIR__ . '/../../nucleo/comun.php';
require_once __DIR__ . '/includes/recorridos.php';

$filtro = $_GET['carrera'] ?? '';
$categoria = $filtro === 'general' ? 'general' : rec_id($filtro);
$valido = $filtro === '' || $categoria === 'general' || ($categoria !== null && carrera($categoria));
[$recorridos, $pagina, $paginas] = rec_paginar($valido ? rec_listado($categoria) : []);
rec_cabecera('Recorridos virtuales');
?>
<?php
$opciones = ['' => 'Todos los recorridos', 'general' => 'General'] + array_column(carreras(), 'nombre', 'id');
rec_filtro_categorias($opciones, $categoria);
?>
<?php if (!$valido): ?>
  <p class="alerta alerta--error" role="alert">Selecciona una opción del listado.</p>
<?php elseif (!$recorridos): ?>
  <p class="vacio">Todavía no hay recorridos publicados para esta selección.</p>
<?php endif; ?>
<div class="rejilla rec-listado-publico">
  <?php foreach ($recorridos as $fila): ?>
    <article class="tarjeta tarjeta__cuerpo rec-tarjeta">
      <p class="leyenda"><?= e($fila['carrera']) ?></p>
      <h2 class="tarjeta__titulo"><?= e($fila['titulo']) ?></h2>
      <p><?= e($fila['descripcion']) ?></p>
      <a class="boton boton--primario" href="ver.php?id=<?= (int)$fila['id'] ?>">Abrir recorrido</a>
    </article>
  <?php endforeach; ?>
</div>
<?php rec_paginador($pagina, $paginas, $categoria); ?>
<?php rec_pie(); ?>
