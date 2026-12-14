<?php
// Controlador de ejecucion de respaldo manual y verificacion diaria automatica (CU-11 y CU-12).
// PHP 8 puro; valida rol Administrador, CSRF y aplica patron PRG sin exponer credenciales.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador']);
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/ejecutar_respaldo_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('modules/respaldos/index.php');
}

$tokenCsrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
if (!validarCsrf($tokenCsrf)) {
    setFlash('error', 'Token de seguridad inválido. Intente nuevamente.');
    redirigir('modules/respaldos/index.php');
}

$accion = trim((string) ($_POST['accion'] ?? ''));
$idUsuario = (int) ($_SESSION['id_usuario'] ?? 0);

try {
    if ($accion === 'respaldo_manual') {
        $resultado = ejecutarVolcadoRespaldo($pdo, 'Manual', $idUsuario, $dbHost, $dbName, $dbUser, $dbPass);
        setFlash($resultado['ok'] ? 'exito' : 'error', $resultado['mensaje']);
        redirigir('modules/respaldos/index.php');
    }

    if ($accion === 'verificar_automatico') {
        // Verifica si ya existe un respaldo exitoso registrado en la fecha actual (CU-12).
        $stmtHoy = $pdo->prepare(
            "SELECT COUNT(*) FROM respaldos_bd
             WHERE estado = 'Exitoso' AND DATE(fecha_hora) = CURDATE()"
        );
        $stmtHoy->execute();

        if ((int) $stmtHoy->fetchColumn() > 0) {
            setFlash('exito', 'Ya existe un respaldo exitoso correspondiente al día de hoy.');
            redirigir('modules/respaldos/index.php');
        }

        // En respaldo automatico el usuario se registra como NULL segun DA-12 / Modelo Relacional.
        $resultado = ejecutarVolcadoRespaldo($pdo, 'Automático', null, $dbHost, $dbName, $dbUser, $dbPass);
        setFlash($resultado['ok'] ? 'exito' : 'error', $resultado['mensaje']);
        redirigir('modules/respaldos/index.php');
    }

    setFlash('error', 'Acción de respaldo no reconocida.');
    redirigir('modules/respaldos/index.php');
} catch (PDOException $e) {
    error_log('Error en respaldos/procesar.php: ' . $e->getMessage());
    setFlash('error', 'Error interno al registrar el respaldo de la base de datos.');
    redirigir('modules/respaldos/index.php');
}
