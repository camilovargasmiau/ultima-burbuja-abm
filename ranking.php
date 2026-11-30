<?php
/**
 * ranking.php — devuelve los 5 mejores puntajes en JSON, para mostrarlos en el juego.
 * Ubicación: carpeta tp4-ultima-burbuja/ (al lado de index.php).
 */
require_once __DIR__ . '/conexion.php';

header('Content-Type: application/json; charset=utf-8');

$sql = 'SELECT j.nombre AS jugador, p.puntaje, p.resultado
        FROM puntajes p
        INNER JOIN jugadores j ON j.id = p.id_jugador
        ORDER BY p.puntaje DESC, p.fecha DESC
        LIMIT 5';
echo json_encode(getConexion()->query($sql)->fetchAll());
