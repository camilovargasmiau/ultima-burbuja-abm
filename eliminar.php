<?php
/** eliminar.php — BAJA (Delete). Solo acepta POST (nunca por link), con token CSRF. */
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
csrf_check();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $st = getConexion()->prepare('DELETE FROM puntajes WHERE id = ?');
    $st->execute([$id]);
    if ($st->rowCount() > 0) {
        set_flash('ok', 'Puntaje eliminado.');
    } else {
        set_flash('error', 'No se encontró el puntaje a eliminar.');
    }
} else {
    set_flash('error', 'Identificador inválido.');
}
header('Location: index.php');
exit;
