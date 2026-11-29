<?php
declare(strict_types=1);
require_once __DIR__ . '/../../nucleo/comun.php';
require_once __DIR__ . '/includes/recorridos.php';

$recorrido = rec_recorrido_publico(rec_id($_GET['id'] ?? null));
$id = (int)$recorrido['id'];
$escenas = rec_escenas($id);
$posicion = 0;

// Buscamos el id pedido dentro de las escenas de este recorrido.
if (isset($_GET['escena'])) {
    $ids = array_map('intval', array_column($escenas, 'id'));
    $posicion = array_search(rec_id($_GET['escena']), $ids, true);
    if ($posicion === false) {
        no_encontrado('Escena no disponible en este recorrido.');
    }
}
$escena = $escenas[$posicion] ?? null;
rec_cabecera($escena['titulo'] ?? $recorrido['titulo'], $recorrido['area'], 'escenas');
?>
<p><a href="index.php">Inicio de recorridos</a></p>
<p class="leyenda"><?= e($recorrido['titulo']) ?> · <?= e($recorrido['carrera']) ?></p>
<?php if (!$escena): ?>
  <p class="vacio">Este recorrido todavía no tiene escenas disponibles.</p>
<?php else: ?>
  <?php
  $escenaId = (int)$escena['id'];
  $archivos = rec_archivos_por_punto($escenaId);
  $puntos = rec_puntos($escenaId);
  ?>
  <p><?= e($escena['descripcion']) ?></p>
  <nav class="rec-escena-nav" aria-label="Escenas del recorrido">
    <div class="rec-escena-flechas">
      <?php rec_enlace_escena($escenas[$posicion - 1] ?? null, $id, 'Anterior'); ?>
      <?php rec_enlace_escena($escenas[$posicion + 1] ?? null, $id, 'Siguiente'); ?>
      <span class="rec-escena-contador">Escena <?= $posicion + 1 ?> de <?= count($escenas) ?></span>
    </div>
    <form class="rec-escena-ir" method="get" action="ver.php#escenas">
      <input type="hidden" name="id" value="<?= $id ?>">
      <input type="hidden" name="escena" value="<?= $escenaId ?>">
      <button class="boton boton--primario" type="submit">Ir</button>
    </form>
  </nav>
  <div class="panel rec-reproductor">
    <div class="rec-reproductor__contenido">
      <div class="rec-reproductor__medio">
        <?php if (empty($archivos[0])): ?><p>Esta escena todavía no tiene medios principales.</p><?php endif; ?>
        <?php foreach ($archivos[0] ?? [] as $medio) {
            rec_mostrar_medio($medio, $escena['titulo']);
        } ?>
      </div>
      <form class="rec-escena-selector" method="get" action="ver.php#escenas">
        <input type="hidden" name="id" value="<?= $id ?>">
        <label class="campo__etiqueta" for="escena-en-imagen">Ir a escena</label>
        <select class="campo__control" id="escena-en-imagen" name="escena" onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()">
          <?php foreach (array_column($escenas, 'titulo', 'id') as $opcionId => $titulo): ?>
            <option value="<?= e((string)$opcionId) ?>" <?= (int)$opcionId === $escenaId ? 'selected' : '' ?>><?= e($titulo) ?></option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>
  </div>
  <?php if ($puntos): ?>
    <h2>Puntos de interés</h2>
    <div class="fila">
      <?php foreach ($puntos as $i => $punto): ?>
        <?php
        $clave = 'punto-' . (int)$punto['id'];
        $medios = $archivos[$punto['id']] ?? [];
        ?>
        <button class="boton boton--secundario" type="button" data-abrir="<?= e($clave) ?>" aria-haspopup="dialog"><?= $i + 1 ?>. <?= e($punto['titulo']) ?></button>
        <dialog class="panel rec-dialogo" id="<?= e($clave) ?>" aria-labelledby="<?= e($clave . '-titulo') ?>">
          <div class="fila fila--separada">
            <h2 id="<?= e($clave . '-titulo') ?>"><?= e($punto['titulo']) ?></h2>
            <form method="dialog"><button class="boton boton--secundario" autofocus>Cerrar</button></form>
          </div>
          <p><?= e($punto['descripcion']) ?></p>
          <div class="rec-carrusel">
            <?php foreach ($medios as $medio): ?>
              <div><?php rec_mostrar_medio($medio, $punto['titulo']); ?></div>
            <?php endforeach; ?>
          </div>
          <?php if (count($medios) > 1): ?>
            <div class="fila" aria-label="Archivos del punto">
              <button class="boton boton--secundario" type="button" data-paso="-1">Anterior</button>
              <span data-contador aria-live="polite"></span>
              <button class="boton boton--secundario" type="button" data-paso="1">Siguiente</button>
            </div>
          <?php endif; ?>
        </dialog>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/includes/visor.php'; ?>
<script src="js/galeria.js" defer></script>
<?php rec_pie(); ?>
