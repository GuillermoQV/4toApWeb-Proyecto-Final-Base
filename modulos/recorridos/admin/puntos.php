<?php
declare(strict_types=1);
require_once __DIR__ . '/../../../nucleo/comun.php';
requerir_rol('editor', 'coordinacion');
require_once __DIR__ . '/../includes/recorridos.php';

$escena = rec_escena_admin(rec_id($_GET['escena_id'] ?? null));
$escenaId = (int)$escena['id'];
$url = 'puntos.php?escena_id=' . $escenaId;
$punto = isset($_GET['id']) ? rec_punto_admin(rec_id($_GET['id']), $escenaId) : null;
[$titulo, $descripcion] = rec_textos($punto);
$accion = $_POST['accion'] ?? '';

rec_post($url, function () use ($accion, $punto, $escena, $escenaId, $titulo, $descripcion): void {
    if ($accion === 'eliminar' && $punto) {
        rec_eliminar_con_medios((int)$escena['recorrido_id'], 'punto', (int)$punto['id']);
        return;
    }
    if ($accion !== 'guardar') {
        throw new DomainException('Elige una acción válida.');
    }
    rec_validar_textos($titulo, $descripcion);
    if ($punto) {
        rec_consulta('UPDATE rec_puntos SET titulo = ?, descripcion = ? WHERE id = ? AND escena_id = ?',
            [$titulo, $descripcion, $punto['id'], $escenaId]);
    } else {
        // Las coordenadas se guardan para conservar el esquema del módulo.
        rec_consulta('INSERT INTO rec_puntos (escena_id, titulo, descripcion, x, y) VALUES (?, ?, ?, 50, 50)',
            [$escenaId, $titulo, $descripcion]);
    }
}, $accion === 'eliminar' ? 'Punto eliminado.' : 'Punto guardado.');

rec_cabecera('Puntos de interés de ' . $escena['titulo']);
$rutaModulo = RUTA_BASE . '/modulos/recorridos';
$puntos = rec_puntos($escenaId);
$formularioVisible = $punto !== null || rec_es_post();
?>
<link rel="stylesheet" href="<?= e($rutaModulo . '/css/admin-puntos-tabla.css') ?>">
<p><a href="escenas.php?recorrido_id=<?= (int)$escena['recorrido_id'] ?>">Volver a escenas</a></p>

<div class="rec-puntos-encabezado">
  <p class="rec-puntos-contexto">Administra los puntos de interés de esta escena.</p>
  <?php if (!$punto): ?>
    <button class="boton boton--primario" type="button" id="rec-punto-abrir"
            aria-expanded="<?= $formularioVisible ? 'true' : 'false' ?>"
            aria-controls="rec-punto-formulario" <?= $formularioVisible ? 'hidden' : '' ?>>
      + Agregar punto
    </button>
  <?php endif; ?>
</div>

<section class="rec-puntos-formulario" id="rec-punto-formulario" <?= $formularioVisible ? '' : 'hidden' ?>>
  <div class="rec-puntos-formulario__encabezado">
    <h2><?= $punto ? 'Editar punto' : 'Nuevo punto' ?></h2>
    <?php if (!$punto): ?>
      <button class="rec-puntos-cerrar" type="button" id="rec-punto-cerrar">Cerrar</button>
    <?php endif; ?>
  </div>
  <form class="panel rec-formulario" method="post">
    <?= campo_token() ?>
    <?php rec_campos_texto($titulo, $descripcion); ?>
    <button class="boton boton--primario" name="accion" value="guardar">
      <?= $punto ? 'Guardar cambios' : 'Guardar punto' ?>
    </button>
    <?php if ($punto): ?>
      <a class="boton boton--secundario" href="<?= e($url) ?>">Cancelar</a>
    <?php endif; ?>
  </form>
</section>

<h2 class="rec-puntos-titulo-lista">Puntos de interés existentes</h2>
<div class="rec-puntos-tabla-contenedor">
  <table class="rec-puntos-tabla">
    <thead>
      <tr>
        <th scope="col">Punto de interés</th>
        <th scope="col">Descripción</th>
        <th scope="col">Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$puntos): ?>
        <tr>
          <td class="rec-puntos-vacio" colspan="3">Todavía no hay puntos de interés en esta escena.</td>
        </tr>
      <?php else: ?>
        <?php foreach ($puntos as $fila): ?>
          <?php $filaId = (int)$fila['id']; ?>
          <tr>
            <th scope="row" class="rec-puntos-nombre"><?= e($fila['titulo']) ?></th>
            <td class="rec-puntos-descripcion">
              <?= trim((string)$fila['descripcion']) !== '' ? nl2br(e($fila['descripcion'])) : '—' ?>
            </td>
            <td class="rec-puntos-acciones">
              <a class="boton boton--secundario rec-puntos-accion"
                 href="<?= e($url . '&id=' . $filaId) ?>">Editar</a>
              <form method="post" action="<?= e($url . '&id=' . $filaId) ?>" class="rec-puntos-form-eliminar">
                <?= campo_token() ?>
                <button class="boton boton--peligro rec-puntos-accion" name="accion" value="eliminar"
                        onclick="return confirm('¿Eliminar este punto y sus imágenes y videos?')">
                  Eliminar
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<script defer src="<?= e($rutaModulo . '/js/admin-puntos-formulario.js') ?>"></script>
<?php rec_pie(); ?>
