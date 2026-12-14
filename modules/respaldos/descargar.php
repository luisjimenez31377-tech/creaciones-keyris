<?php
// Controlador de descarga autenticada de archivos .sql de respaldo (CU-11).
// PHP 8 puro; valida rol Administrador, pertenencia del archivo a backups/ y tamano > 0 bytes.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador']);
require_once __DIR__ . '/../../config/conexion.php';

$idRespaldo = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($idRespaldo === false || $idRespaldo === null || $idRespaldo <= 0) {
    setFlash('error', 'Identificador de respaldo inválido.');
    redirigir('modules/respaldos/index.php');
}

$stmt = $pdo->prepare(
    "SELECT nombre_archivo, estado FROM respaldos_bd WHERE id_respaldo = :id_respaldo LIMIT 1"
);
$stmt->execute([':id_respaldo' => $idRespaldo]);
$registro = $stmt->fetch();

if (!$registro || $registro['estado'] !== 'Exitoso') {
    setFlash('error', 'El respaldo solicitado no está disponible para descarga.');
    redirigir('modules/respaldos/index.php');
}

$directorioBackups = realpath(__DIR__ . '/../../backups');
$nombreSeguro = basename((string) $registro['nombre_archivo']);
$rutaArchivo = $directorioBackups !== false
    ? realpath($directorioBackups . DIRECTORY_SEPARATOR . $nombreSeguro)
    : false;

// Evita path traversal verificando que la ruta real resida estrictamente dentro de backups/.
if (
    $directorioBackups === false ||
    $rutaArchivo === false ||
    !str_starts_with($rutaArchivo, $directorioBackups . DIRECTORY_SEPARATOR) ||
    !is_file($rutaArchivo) ||
    filesize($rutaArchivo) <= 0
) {
    setFlash('error', 'El archivo físico de respaldo no se encontró o está vacío.');
    redirigir('modules/respaldos/index.php');
}

header('Content-Type: application/sql; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $nombreSeguro . '"');
header('Content-Length: ' . (string) filesize($rutaArchivo));
header('Cache-Control: no-store, no-cache, must-revalidate');

readfile($rutaArchivo);
exit;
