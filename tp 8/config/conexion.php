<?php
/**
 * GameZone — Conexión segura a MySQL mediante PDO
 * config/conexion.php (TP N° 7)
 */

require_once __DIR__ . '/env.php';

$host    = DB_HOST;
$port    = DB_PORT;
$db      = DB_NAME;
$user    = DB_USER;
$pass    = DB_PASS;
$charset = DB_CHARSET;

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    if (APP_ENV === 'local') {
        die('Error crítico de conexión a la base de datos: ' . gz_e($e->getMessage()));
    }
    die('Error crítico de conexión con el servidor de base de datos.');
}
