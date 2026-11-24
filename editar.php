<?php
/** editar.php — MODIFICACIÓN (Update). Carga el registro por id, lo muestra y lo actualiza. */
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/funciones.php';

$pdo = getConexion();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$registro = false;

if ($id) {
    $st = $pdo->prepare('SELECT * FROM puntajes WHERE id = ?');
    $st->execute([$id]);
    $registro = $st->fetch();
}
if (!$registro) {
    set_flash('error', 'El puntaje que intentás editar no existe.');
    header('Location: index.php');
    exit;
}

$errores = [];
$valores = $registro + ['nuevo_jugador' => ''];   // valores actuales para precargar el formulario

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $valores = validar_puntaje($pdo, $_POST, $errores);
    if (!$errores) {
        $idJugador = resolver_jugador($pdo, $valores);
        $st = $pdo->prepare(
            'UPDATE puntajes
             SET id_jugador = ?, puntaje = ?, burbujas = ?, sala_alcanzada = ?, resultado = ?, fecha = ?
             WHERE id = ?'
        );
        $st->execute([
            $idJugador, (int)$valores['puntaje'], (int)$valores['burbujas'],
            (int)$valores['sala_alcanzada'], $valores['resultado'], $valores['fecha'], $id,
        ]);
        set_flash('ok', 'Puntaje actualizado correctamente.');
        header('Location: index.php');
        exit;
    }
}

$jugadores = jugadores_todos($pdo);
$titulo = 'Editar Puntaje';
$accion = 'editar.php?id=' . $id;
$textoBoton = 'Guardar Cambios';
require __DIR__ . '/includes/header.php';
?>
<h1>Editar Puntaje</h1>
<p class="subtitulo">Registro número <?= (int)$id ?>.</p>
<?php require __DIR__ . '/includes/form_puntaje.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
