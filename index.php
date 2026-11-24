<?php
/** index.php — LISTADO (Read). Muestra todos los puntajes con el nombre del jugador (JOIN). */
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/funciones.php';

$pdo = getConexion();
$sql = 'SELECT p.id, j.nombre AS jugador, p.puntaje, p.burbujas, p.sala_alcanzada, p.resultado, p.fecha
        FROM puntajes p
        INNER JOIN jugadores j ON j.id = p.id_jugador
        ORDER BY p.puntaje DESC, p.fecha DESC';
$puntajes = $pdo->query($sql)->fetchAll();

$titulo = 'Ranking';
require __DIR__ . '/includes/header.php';
?>
<section class="encabezado-seccion">
  <div>
    <h1>Ranking De Puntajes</h1>
    <p class="subtitulo">
      <?= count($puntajes) ?> registros guardados · Mejor puntaje:
      <?= $puntajes ? number_format((int)$puntajes[0]['puntaje'], 0, ',', '.') : 0 ?>
    </p>
  </div>
  <a class="btn" href="alta.php">+ Nuevo Puntaje</a>
</section>

<?php if (!$puntajes): ?>
  <p class="vacio">Todavía no hay puntajes cargados. Creá el primero con el botón de arriba.</p>
<?php else: ?>
  <div class="tabla-wrap">
    <table class="tabla">
      <thead>
        <tr>
          <th>#</th><th>Jugador</th><th class="num">Puntaje</th><th class="num">Burbujas</th>
          <th class="num">Sala</th><th>Resultado</th><th>Fecha</th><th>Acciones</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($puntajes as $i => $p): ?>
        <tr>
          <td class="pos"><?= $i + 1 ?></td>
          <td><?= e($p['jugador']) ?></td>
          <td class="num"><?= number_format((int)$p['puntaje'], 0, ',', '.') ?></td>
          <td class="num"><?= (int)$p['burbujas'] ?></td>
          <td class="num"><?= (int)$p['sala_alcanzada'] ?>/6</td>
          <td><span class="chip chip-<?= e($p['resultado']) ?>"><?= e(ucfirst($p['resultado'])) ?></span></td>
          <td><?= e(date('d/m/Y', strtotime($p['fecha']))) ?></td>
          <td class="acciones">
            <a class="btn btn-sec btn-chico" href="editar.php?id=<?= (int)$p['id'] ?>">Editar</a>
            <form method="post" action="eliminar.php" onsubmit="return confirm('¿Seguro que querés eliminar este puntaje?');">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
              <button type="submit" class="btn btn-peligro btn-chico">Eliminar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
