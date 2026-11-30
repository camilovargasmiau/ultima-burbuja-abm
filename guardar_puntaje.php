<?php
/**
 * guardar_puntaje.php — lo llama el JUEGO (p5.js) al terminar la partida.
 * Recibe un JSON por POST, lo valida con las mismas funciones del ABM
 * y guarda el puntaje en la base. Responde JSON.
 *
 * Ubicación: carpeta tp4-ultima-burbuja/ (al lado de index.php).
 */
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/funciones.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Solo se acepta POST.']);
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);
if (!is_array($datos)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'El cuerpo debe ser un JSON válido.']);
    exit;
}

$pdo = getConexion();
$errores = [];

// Mismo formato que usa el formulario del ABM. El juego no elige un jugador de
// una lista: manda el nombre, y resolver_jugador() lo busca o lo crea.
$entrada = [
    'id_jugador'     => 0,
    'nuevo_jugador'  => $datos['nombre']   ?? '',
    'puntaje'        => $datos['puntaje']  ?? '',
    'burbujas'       => $datos['burbujas'] ?? '0',
    'sala_alcanzada' => $datos['sala']     ?? '1',
    'resultado'      => $datos['resultado'] ?? '',   // 'victoria' o 'derrota'
    'fecha'          => date('Y-m-d'),
];

$valores = validar_puntaje($pdo, $entrada, $errores);
if ($valores['nuevo_jugador'] === '') {
    $errores['jugador'] = 'Falta el nombre del jugador.';
}

if ($errores) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'errores' => $errores]);
    exit;
}

$idJugador = resolver_jugador($pdo, $valores);
$st = $pdo->prepare(
    'INSERT INTO puntajes (id_jugador, puntaje, burbujas, sala_alcanzada, resultado, fecha)
     VALUES (?, ?, ?, ?, ?, ?)'
);
$st->execute([
    $idJugador, (int)$valores['puntaje'], (int)$valores['burbujas'],
    (int)$valores['sala_alcanzada'], $valores['resultado'], $valores['fecha'],
]);

echo json_encode(['ok' => true, 'id' => (int)$pdo->lastInsertId()]);
