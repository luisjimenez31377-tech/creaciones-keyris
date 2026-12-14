<?php
// Controlador de supervision de respaldos manuales y automaticos (CU-11 y CU-12).
// Acceso exclusivo para Administrador; audita respaldos_bd y verifica archivos fisicos en backups/.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador']);
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/ejecutar_respaldo_helper.php';

$directorioBackups = realpath(__DIR__ . '/../../backups') ?: (__DIR__ . '/../../backups');
$backupsEscribible = is_dir($directorioBackups) && is_writable($directorioBackups);

// Consulta historial de respaldos unido al usuario responsable (NULL en automaticos).
$stmtRespaldos = $pdo->prepare(
    'SELECT r.id_respaldo, r.tipo_ejecucion, r.nombre_archivo, r.fecha_hora, r.estado,
            u.nombre_completo AS nombre_usuario
     FROM respaldos_bd r
     LEFT JOIN usuarios u ON r.id_usuario = u.id_usuario
     ORDER BY r.fecha_hora DESC, r.id_respaldo DESC'
);
$stmtRespaldos->execute();
$filasRespaldos = $stmtRespaldos->fetchAll();

// Verifica existencia fisica y tamano (> 0 bytes) en backups/ para cada registro auditado.
$respaldos = [];
$totalExitosos = 0;
$respaldoHoyExiste = false;
$fechaHoy = date('Y-m-d');

foreach ($filasRespaldos as $fila) {
    $archivoSeguro = basename((string) $fila['nombre_archivo']);
    $rutaFisica = $directorioBackups . DIRECTORY_SEPARATOR . $archivoSeguro;
    $existeArchivo = is_file($rutaFisica) && filesize($rutaFisica) > 0;
    $tamanoTexto = $existeArchivo ? formatearTamanoArchivo((int) filesize($rutaFisica)) : 'No disponible';

    if ($fila['estado'] === 'Exitoso') {
        $totalExitosos++;
        if (str_starts_with((string) $fila['fecha_hora'], $fechaHoy) && $existeArchivo) {
            $respaldoHoyExiste = true;
        }
    }

    $fila['existe_archivo'] = $existeArchivo;
    $fila['tamano_texto'] = $tamanoTexto;
    $respaldos[] = $fila;
}

$csrfToken = generarCsrf();
$tituloPagina = 'Respaldos de Base de Datos';
$moduloActivo = 'respaldos';

require __DIR__ . '/vista_respaldos.php';
