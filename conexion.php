<?php
/**
 * conexion.php
 * Conexión a MySQL usando PDO. Uso:  $pdo = getConexion();
 *
 * Valores configurados para MAMP (usuario "root", contraseña "root", puerto 8889).
 * Si usás XAMPP, cambialos a: contraseña '' (vacía) y puerto 3306.
 */
const DB_HOST = '127.0.0.1';
const DB_PORT = 8889;
const DB_NAME = 'ultima_burbuja';
const DB_USER = 'root';
const DB_PASS = 'root';

function getConexion(): PDO
{
    static $pdo = null;   // una sola conexión por petición
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // errores como excepciones
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,                   // sentencias preparadas reales
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            exit('No se pudo conectar a la base de datos. Revisá los datos en conexion.php.');
        }
    }
    return $pdo;
}
