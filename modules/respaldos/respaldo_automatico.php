<?php
// Script CLI de respaldo automatico diario programable via cron/systemd timer (CU-12).
// Bloquea ejecucion web directa; genera volcado .sql en backups/ y registra auditoria con id_usuario NULL.

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Acceso permitido únicamente desde línea de comandos.');
}

require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/ejecutar_respaldo_helper.php';

$resultado = ejecutarVolcadoRespaldo($pdo, 'Automático', null, $dbHost, $dbName, $dbUser, $dbPass);
echo '[' . date('Y-m-d H:i:s') . '] ' . $resultado['mensaje'] . PHP_EOL;
exit($resultado['ok'] ? 0 : 1);
