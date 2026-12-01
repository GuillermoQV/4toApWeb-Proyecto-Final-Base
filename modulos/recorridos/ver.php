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
rec_cabecera($recorrido['carrera'], $recorrido['area'], 'escenas');
?>
<p><a href="index.php">Inicio de recorridos</a></p>
<h2 class="rec-titulo-recorrido" title="<?= e($recorrido['titulo']) ?>"><?= e($recorrido['titulo']) ?></h2>
<?php if (!$escena): ?>
  <p class="vacio">Este recorrido todavía no tiene escenas disponibles.</p>
<?php else: ?>
  <?php
  $escenaId = (int)$escena['id'];
  $archivos = rec_archivos_por_punto($escenaId);
  $puntos = rec_puntos($escenaId);

  // El grupo 0 es la escena completa; después se agregan los medios de cada punto.
  $gruposVisor = [[
      'id' => '0',
      'titulo' => $escena['titulo'],
      'medios' => $archivos[0] ?? [],
      'vacio' => 'Esta escena todavía no tiene archivos.',
  ]];
  foreach ($puntos as $punto) {
      $puntoId = (int)$punto['id'];
      $gruposVisor[] = [
          'id' => (string)$puntoId,
          'titulo' => $punto['titulo'],
          'medios' => $archivos[$puntoId] ?? [],
          'vacio' => 'Este punto de interés todavía no tiene archivos.',
      ];
  }
  $indiceMedio = 0;
  foreach ($gruposVisor as &$grupo) {
      $grupo['inicio'] = $indiceMedio;
      $grupo['cantidad'] = max(1, count($grupo['medios']));
      $indiceMedio += $grupo['cantidad'];
  }
  unset($grupo);
  ?>
  <nav class="rec-escena-nav" aria-label="Navegación de escenas">
    <div class="rec-escena-flechas">
      <?php rec_enlace_escena($escenas[$posicion - 1] ?? null, $id, 'Anterior'); ?>
      <?php rec_enlace_escena($escenas[$posicion + 1] ?? null, $id, 'Siguiente'); ?>
      <strong class="rec-escena-nombre" title="<?= e($escena['titulo']) ?>"><?= e($escena['titulo']) ?></strong>
    </div>
  </nav>

  <div class="panel rec-reproductor">
    <div class="rec-reproductor__contenido">
      <div class="rec-reproductor__medio">
        <div class="rec-visor-escena" id="rec-visor-escena" data-grupo-actual="0">
          <div class="rec-visor-escena__pista" id="rec-visor-pista">
            <?php foreach ($gruposVisor as $grupo): ?>
              <?php if ($grupo['medios']): ?>
                <?php foreach ($grupo['medios'] as $medio): ?>
                  <div class="rec-visor-escena__archivo" data-grupo="<?= e($grupo['id']) ?>" <?= $grupo['id'] !== '0' ? 'hidden' : '' ?>>
                    <?php rec_mostrar_medio($medio, $grupo['titulo']); ?>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <div class="rec-visor-escena__archivo rec-visor-escena__vacio" data-grupo="<?= e($grupo['id']) ?>" aria-label="Sin archivos" <?= $grupo['id'] !== '0' ? 'hidden' : '' ?>></div>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
          <div class="rec-visor-escena__controles" id="rec-visor-controles" hidden>
            <button class="rec-visor-escena__flecha" type="button" data-archivo-paso="-1" aria-label="Archivo anterior">‹</button>
            <button class="rec-visor-escena__flecha" type="button" data-archivo-paso="1" aria-label="Archivo siguiente">›</button>
          </div>
          <div class="rec-visor-escena__puntos" id="rec-visor-puntos" aria-label="Posición del carrusel" hidden></div>
        </div>
      </div>

      <div class="rec-escena-selector">
        <div class="rec-escena-selector__campo">
          <label class="campo__etiqueta" for="escena-en-imagen">Escena</label>
          <form method="get" action="ver.php#escenas">
            <input type="hidden" name="id" value="<?= $id ?>">
            <select class="campo__control" id="escena-en-imagen" name="escena"
                    onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()">
              <?php foreach ($escenas as $indice => $opcionEscena): ?>
                <option value="<?= (int)$opcionEscena['id'] ?>" <?= (int)$opcionEscena['id'] === $escenaId ? 'selected' : '' ?>>
                  <?= e(($indice + 1) . ' de ' . count($escenas) . ' · ' . $opcionEscena['titulo']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </form>
        </div>
        <div class="rec-punto-selector">
          <label class="campo__etiqueta" for="punto-interes-selector">Punto de interés</label>
          <select class="campo__control" id="punto-interes-selector">
            <option value="" data-inicio="0" data-cantidad="<?= $gruposVisor[0]['cantidad'] ?>">Escena completa</option>
            <?php foreach (array_slice($gruposVisor, 1) as $grupo): ?>
              <option value="<?= e($grupo['id']) ?>" data-inicio="<?= $grupo['inicio'] ?>" data-cantidad="<?= $grupo['cantidad'] ?>">
                <?= e($grupo['titulo']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/visor.php'; ?>
<script src="js/galeria.js" defer></script>
<?php rec_pie(); ?>
