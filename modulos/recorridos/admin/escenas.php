<?php
declare(strict_types=1);
require_once __DIR__ . '/../../../nucleo/comun.php';
requerir_rol('editor', 'coordinacion');
require_once __DIR__ . '/../includes/recorridos.php';

$recorrido = rec_recorrido_admin(rec_id($_GET['recorrido_id'] ?? null));
$recorridoId = (int)$recorrido['id'];
$id = rec_id($_POST['mover'] ?? null);
$accionOrden = $_POST['accion_orden'] ?? null;
$esAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

// El movimiento se procesa en el servidor, pero las peticiones AJAX no recargan
// la página: así solo cambia la fila afectada y la pantalla permanece quieta.
if (rec_es_post()) {
    if (!is_string($_POST['token'] ?? null)) {
        http_response_code(400);
        exit('Petición no válida.');
    }
    verificar_token();
    try {
        if ($id === null || !in_array($accionOrden, ['subir', 'bajar'], true)) {
            throw new DomainException('No se pudo identificar el movimiento solicitado.');
        }
        rec_transaccion($recorridoId, function () use ($recorridoId, $id, $accionOrden): void {
            $lista = rec_escenas($recorridoId);
            $ids = array_map('intval', array_column($lista, 'id'));
            $indice = array_search($id, $ids, true);
            if ($indice === false) {
                throw new DomainException('La escena no pertenece a este recorrido.');
            }
            if (($accionOrden === 'subir' && $indice === 0) ||
                ($accionOrden === 'bajar' && $indice === count($ids) - 1)) {
                throw new DomainException('La escena ya está en esa posición límite.');
            }
            $destino = $indice + ($accionOrden === 'subir' ? 0 : 2);
            rec_renumerar($recorridoId, $id, $destino);
        });

        if ($esAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => true, 'message' => 'Orden actualizado.'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        mensaje('exito', 'Orden actualizado.');
        redirigir('escenas.php?recorrido_id=' . $recorridoId . '#escena-' . $id);
    } catch (DomainException $error) {
        if ($esAjax) {
            http_response_code(422);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => false, 'message' => $error->getMessage()], JSON_UNESCAPED_UNICODE);
            exit;
        }
        mensaje('error', $error->getMessage());
    } catch (Throwable $error) {
        error_log('REC: ' . $error->getMessage());
        if ($esAjax) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => false, 'message' => 'No se pudo guardar el cambio.'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        mensaje('error', 'No se pudo guardar el cambio.');
    }
}

$escenas = rec_escenas($recorridoId);
rec_cabecera('Escenas de ' . $recorrido['titulo']);
?>
<link rel="stylesheet" href="<?= e(RUTA_BASE . '/modulos/recorridos/css/admin-escenas-tabla.css') ?>">
<script src="<?= e(RUTA_BASE . '/modulos/recorridos/js/orden-escenas-sin-recarga.js') ?>" defer></script>
<p><a href="index.php">Volver a recorridos</a></p>
<p><a class="boton boton--primario" href="escena-editar.php?recorrido_id=<?= $recorridoId ?>">Nueva escena</a></p>
<?php if (!$escenas): ?>
  <p class="vacio">Este recorrido todavía no tiene escenas.</p>
<?php else: ?>
  <div class="rec-escenas-tabla-contenedor" role="region" aria-label="Listado de escenas" tabindex="0">
    <table class="rec-escenas-tabla" data-rec-escenas-tabla>
      <thead>
        <tr>
          <th scope="col" class="rec-escenas-col-orden">Orden</th>
          <th scope="col">Escena</th>
          <th scope="col">Descripción</th>
          <th scope="col">Editar</th>
          <th scope="col">Puntos de interés</th>
          <th scope="col">Cargar medios</th>
          <?php if ($recorrido['estado'] !== 'publicado'): ?><th scope="col">Eliminar</th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($escenas as $i => $escena): ?>
          <?php $id = (int)$escena['id']; ?>
          <tr id="escena-<?= $id ?>">
            <td class="rec-escenas-numero">
              <span class="rec-escenas-numero-valor"><?= $i + 1 ?></span>
              <form class="rec-escenas-orden" method="post" data-rec-orden-form aria-label="Cambiar orden de la escena <?= e($escena['titulo']) ?>">
                <?= campo_token() ?>
                <input type="hidden" name="mover" value="<?= $id ?>">
                <button class="rec-escenas-flecha" type="submit" name="accion_orden" value="subir" aria-label="Subir escena" title="Subir escena" <?= $i === 0 ? 'disabled' : '' ?>>↑</button>
                <button class="rec-escenas-flecha" type="submit" name="accion_orden" value="bajar" aria-label="Bajar escena" title="Bajar escena" <?= $i + 1 === count($escenas) ? 'disabled' : '' ?>>↓</button>
              </form>
            </td>
            <th scope="row" class="rec-escenas-titulo"><?= e($escena['titulo']) ?></th>
            <td class="rec-escenas-descripcion"><?= e($escena['descripcion'] !== '' ? $escena['descripcion'] : 'Sin descripción') ?></td>
            <td><a class="boton boton--secundario rec-escenas-accion" href="escena-editar.php?id=<?= $id ?>">Editar escena</a></td>
            <td><a class="boton boton--secundario rec-escenas-accion" href="puntos.php?escena_id=<?= $id ?>">Puntos de interés</a></td>
            <td><a class="boton boton--secundario rec-escenas-accion" href="medios.php?escena_id=<?= $id ?>">Cargar medios</a></td>
            <?php if ($recorrido['estado'] !== 'publicado'): ?>
              <td><a class="rec-escenas-eliminar" href="escena-eliminar.php?id=<?= $id ?>">Eliminar escena</a></td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <p class="rec-escenas-ayuda" data-rec-orden-mensaje aria-live="polite">Usa las flechas de cada fila para subir o bajar la escena una posición. El cambio se guarda automáticamente.</p>
<?php endif; ?>
<?php rec_pie(); ?>
