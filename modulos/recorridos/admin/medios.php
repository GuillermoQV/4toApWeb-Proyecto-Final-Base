<?php
declare(strict_types=1);
require_once __DIR__ . '/../../../nucleo/comun.php';
requerir_rol('editor', 'coordinacion');
require_once __DIR__ . '/../includes/recorridos.php';

$escena = rec_escena_admin(rec_id($_GET['escena_id'] ?? null));
$id = (int)$escena['id'];
$eliminar = isset($_POST['eliminar']);
$mostrarFormulario = rec_es_post() && !$eliminar;

rec_post('medios.php?escena_id=' . $id, function () use ($escena, $eliminar): void {
    if ($eliminar) {
        rec_eliminar_medio($escena, rec_id($_POST['eliminar']));
    } else {
        rec_subir_medio($escena, $_POST['tipo'] ?? '', $_POST['punto_id'] ?? '');
    }
}, $eliminar ? 'Medio eliminado.' : 'Medio guardado.');

rec_cabecera('Medios de ' . $escena['titulo']);
?>
<link rel="stylesheet" href="<?= e(RUTA_BASE . '/modulos/recorridos/css/admin-medios-tabla.css') ?>">
<p><a href="escenas.php?recorrido_id=<?= (int)$escena['recorrido_id'] ?>">Volver a escenas</a></p>
<div class="rec-medios-cargar">
  <button class="boton boton--primario" id="rec-mostrar-formulario-medio" type="button"
          aria-expanded="<?= $mostrarFormulario ? 'true' : 'false' ?>" aria-controls="rec-formulario-medio">
    + Cargar nuevo medio
  </button>
  <form class="panel rec-formulario rec-medios-formulario" id="rec-formulario-medio" method="post" enctype="multipart/form-data" <?= $mostrarFormulario ? '' : 'hidden' ?>>
    <?= campo_token() ?>
    <?php
    rec_selector('tipo', 'Tipo', ['imagen' => 'Imagen JPEG, PNG o WebP (5 MB)', 'video' => 'Video MP4 (30 MB)']);
    $opciones = ['' => 'Escena completa'] + array_column(rec_puntos($id), 'titulo', 'id');
    rec_selector('punto_id', 'Ubicación', $opciones);
    ?>
    <label class="campo__etiqueta" for="archivo">Archivo</label>
    <input class="campo__control" id="archivo" name="archivo" type="file" accept="image/jpeg,image/png,image/webp,video/mp4" required>
    <p>La escena admite una imagen principal. Los puntos admiten varias imágenes y videos.</p>
    <div class="rec-medios-formulario__acciones">
      <button class="boton boton--primario" type="submit">Subir medio</button>
      <button class="boton boton--secundario" id="rec-cerrar-formulario-medio" type="button">Cancelar</button>
    </div>
  </form>
</div>
<h2>Archivos de esta escena</h2>
<?php $medios = rec_medios_de_escena($id); ?>
<div class="rec-medios-tabla-contenedor">
  <table class="rec-medios-tabla">
    <thead>
      <tr>
        <th scope="col">Tipo</th>
        <th scope="col">Ubicación</th>
        <th scope="col">Archivo</th>
        <th scope="col">Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$medios): ?>
        <tr><td class="rec-medios-vacio" colspan="4">La escena aún no tiene medios.</td></tr>
      <?php else: ?>
        <?php foreach ($medios as $medio): ?>
          <tr>
            <td><span class="rec-medios-tipo"><?= e(ucfirst($medio['tipo'])) ?></span></td>
            <td><?= e($medio['punto'] ?? 'Escena completa') ?></td>
            <td>
              <a href="../medio.php?id=<?= (int)$medio['id'] ?>" data-visor="<?= e($medio['tipo']) ?>">
                Abrir <?= e($medio['tipo'] === 'video' ? 'video' : 'imagen') ?>
              </a>
            </td>
            <td>
              <form method="post" class="rec-medios-eliminar-form">
                <?= campo_token() ?>
                <button class="boton boton--peligro boton--pequeno" name="eliminar" value="<?= (int)$medio['id'] ?>">Eliminar medio</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<script defer src="<?= e(RUTA_BASE . '/modulos/recorridos/js/admin-medios-formulario.js') ?>"></script>
<?php require __DIR__ . '/../includes/visor.php'; ?>
<?php rec_pie(); ?>
