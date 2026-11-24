<?php
/** alta.php — ALTA (Create). Muestra el formulario y, al enviarlo, inserta el registro. */
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/funciones.php';

$pdo = getConexion();
$errores = [];
$valores = [
    'id_jugador' => '', 'nuevo_jugador' => '', 'puntaje' => '', 'burbujas' => '0',
    'sala_alcanzada' => '1', 'resultado' => 'derrota', 'fecha' => date('Y-m-d'),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $valores = validar_puntaje($pdo, $_POST, $errores);
    if (!$errores) {
        $idJugador = resolver_jugador($pdo, $valores);
        $st = $pdo->prepare(
            'INSERT INTO puntajes (id_jugador, puntaje, burbujas, sala_alcanzada, resultado, fecha)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $st->execute([
            $idJugador, (int)$valores['puntaje'], (int)$valores['burbujas'],
            (int)$valores['sala_alcanzada'], $valores['resultado'], $valores['fecha'],
        ]);
        set_flash('ok', 'Puntaje registrado correctamente.');
        header('Location: index.php');   // patrón Post/Redirect/Get: evita reenviar al recargar
        exit;
    }
}

$jugadores = jugadores_todos($pdo);
$titulo = 'Nuevo Puntaje';
$accion = 'alta.php';
$textoBoton = 'Guardar Puntaje';
require __DIR__ . '/includes/header.php';
?>
<h1>Nuevo Puntaje</h1>
<p class="subtitulo">Registrá una partida de Última Burbuja.</p>
<?php require __DIR__ . '/includes/form_puntaje.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
