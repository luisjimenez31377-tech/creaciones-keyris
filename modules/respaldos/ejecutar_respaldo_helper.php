<?php
// Servicio compartido de respaldo logico mediante mariadb-dump (CU-11 y CU-12).
// Ejecuta el volcado usando archivo temporal seguro (0600), valida > 0 bytes y audita en respaldos_bd.

declare(strict_types=1);

// Formatea un tamano en bytes a una lectura humana en KB o MB.
function formatearTamanoArchivo(int $bytes): string
{
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2, ',', '.') . ' MB';
    }
    return number_format(max(1, $bytes) / 1024, 2, ',', '.') . ' KB';
}

// Ejecuta mariadb-dump en backups/, valida integridad (> 0 bytes) y registra auditoria en respaldos_bd.
function ejecutarVolcadoRespaldo(
    PDO $pdo,
    string $tipoEjecucion,
    ?int $idUsuario,
    string $dbHost,
    string $dbName,
    string $dbUser,
    string $dbPass
): array {
    $directorioBackups = realpath(__DIR__ . '/../../backups');
    if ($directorioBackups === false || !is_dir($directorioBackups) || !is_writable($directorioBackups)) {
        return [
            'ok'      => false,
            'mensaje' => 'La carpeta backups/ no existe o no posee permisos de escritura para el servidor.',
            'archivo' => '',
        ];
    }

    $prefijo = ($tipoEjecucion === 'Automático') ? 'respaldo_auto_' : 'respaldo_manual_';
    $nombreArchivo = $prefijo . date('Ymd_His') . '.sql';
    $rutaDestino = $directorioBackups . DIRECTORY_SEPARATOR . $nombreArchivo;

    $binarioDump = is_executable('/usr/bin/mariadb-dump')
        ? '/usr/bin/mariadb-dump'
        : (is_executable('/usr/bin/mysqldump') ? '/usr/bin/mysqldump' : 'mariadb-dump');

    // Crea un archivo de opciones temporal (0600) para evitar exponer credenciales en la linea de comandos.
    $archivoTmp = tempnam(sys_get_temp_dir(), 'ck_dump_');
    if ($archivoTmp === false) {
        return [
            'ok'      => false,
            'mensaje' => 'No se pudo preparar la configuración temporal de respaldo.',
            'archivo' => $nombreArchivo,
        ];
    }

    $exitoso = false;
    $mensajeError = 'No se pudo generar el volcado SQL de la base de datos.';

    try {
        chmod($archivoTmp, 0600);
        $passEscapada = str_replace(['\\', '"'], ['\\\\', '\\"'], $dbPass);
        $contenidoCnf = "[client]\n"
            . "host={$dbHost}\n"
            . "user={$dbUser}\n"
            . "password=\"{$passEscapada}\"\n";
        file_put_contents($archivoTmp, $contenidoCnf);

        $comando = escapeshellcmd($binarioDump)
            . ' --defaults-extra-file=' . escapeshellarg($archivoTmp)
            . ' --single-transaction --routines --triggers --default-character-set=utf8mb4'
            . ' --result-file=' . escapeshellarg($rutaDestino)
            . ' ' . escapeshellarg($dbName)
            . ' 2>&1';

        $salida = [];
        $codigoRetorno = 1;
        exec($comando, $salida, $codigoRetorno);

        if ($codigoRetorno === 0 && is_file($rutaDestino) && filesize($rutaDestino) > 0) {
            $exitoso = true;
        } else {
            if (is_file($rutaDestino)) {
                @unlink($rutaDestino);
            }
            error_log('Fallo en mariadb-dump (codigo ' . $codigoRetorno . '): ' . implode(' | ', $salida));
        }
    } finally {
        if (is_file($archivoTmp)) {
            @unlink($archivoTmp);
        }
    }

    // Registra el resultado del intento (Exitoso o Fallido) en la tabla de auditoria respaldos_bd.
    $estadoRegistro = $exitoso ? 'Exitoso' : 'Fallido';
    $stmtAudit = $pdo->prepare(
        'INSERT INTO respaldos_bd (id_usuario, tipo_ejecucion, nombre_archivo, estado)
         VALUES (:id_usuario, :tipo_ejecucion, :nombre_archivo, :estado)'
    );
    $stmtAudit->execute([
        ':id_usuario'     => $idUsuario,
        ':tipo_ejecucion' => $tipoEjecucion,
        ':nombre_archivo' => $nombreArchivo,
        ':estado'         => $estadoRegistro,
    ]);

    if ($exitoso) {
        $tamano = formatearTamanoArchivo((int) filesize($rutaDestino));
        return [
            'ok'      => true,
            'mensaje' => 'Respaldo ' . strtolower($tipoEjecucion) . ' generado correctamente (' . $nombreArchivo . ', ' . $tamano . ').',
            'archivo' => $nombreArchivo,
        ];
    }

    return [
        'ok'      => false,
        'mensaje' => $mensajeError,
        'archivo' => $nombreArchivo,
    ];
}
