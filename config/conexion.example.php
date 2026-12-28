<?php
// Plantilla de conexion PDO a MariaDB para el sistema Creaciones Keyris C.A.
// Copiar este archivo como config/conexion.php y completar con credenciales locales (CU-01 a CU-12).

declare(strict_types=1);

$dbHost = '127.0.0.1';
$dbName = 'creaciones_keyris_db';
$dbUser = 'TU_USUARIO_MARIADB';
$dbPass = 'TU_CONTRASENA_MARIADB';
$dbCharset = 'utf8mb4';

$dsn = "mysql:host={$dbHost};dbname={$dbName};charset={$dbCharset}";

// Desactiva preparaciones emuladas para garantizar consultas preparadas nativas contra SQLi.
$opcionesPdo = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $opcionesPdo);
} catch (PDOException $e) {
    error_log('Error de conexion a MariaDB: ' . $e->getMessage());
    http_response_code(500);
    exit('Error interno de conexion con la base de datos.');
}
