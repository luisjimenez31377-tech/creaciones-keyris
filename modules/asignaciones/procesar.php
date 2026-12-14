<?php
// Controlador transaccional ACID para prestamo y devolucion de herramientas (CU-08).
// PHP 8 puro; actualiza atomicamente asignaciones_herramientas y herramientas dentro de PDO.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador', 'Almacenista']);
require_once __DIR__ . '/../../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('modules/asignaciones/index.php');
}

$tokenCsrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
if (!validarCsrf($tokenCsrf)) {
    setFlash('error', 'Token de seguridad inválido. Intente nuevamente.');
    redirigir('modules/asignaciones/index.php');
}

$accion = trim((string) ($_POST['accion'] ?? ''));
$idUsuario = (int) ($_SESSION['id_usuario'] ?? 0);

try {
    if ($accion === 'asignar') {
        $idHerramienta = (int) ($_POST['id_herramienta'] ?? 0);
        $nombreReceptor = trim((string) ($_POST['nombre_receptor'] ?? ''));

        if ($idHerramienta <= 0 || $nombreReceptor === '' || strlen($nombreReceptor) > 100) {
            setFlash('error', 'Seleccione una herramienta e indique el nombre del receptor en el taller.');
            redirigir('modules/asignaciones/index.php');
        }

        $pdo->beginTransaction();

        // Bloquea la herramienta para garantizar que no sea prestada dos veces simultaneamente.
        $stmtHer = $pdo->prepare(
            'SELECT id_herramienta, nombre, disponibilidad, estado_fisico
             FROM herramientas
             WHERE id_herramienta = :id_herramienta
             FOR UPDATE'
        );
        $stmtHer->execute([':id_herramienta' => $idHerramienta]);
        $herramienta = $stmtHer->fetch();

        if (!$herramienta) {
            $pdo->rollBack();
            setFlash('error', 'La herramienta seleccionada no existe.');
            redirigir('modules/asignaciones/index.php');
        }

        if ($herramienta['disponibilidad'] !== 'Disponible') {
            $pdo->rollBack();
            setFlash('error', 'La herramienta ya se encuentra asignada actualmente.');
            redirigir('modules/asignaciones/index.php');
        }

        if ($herramienta['estado_fisico'] !== 'Operativa') {
            $pdo->rollBack();
            setFlash('error', 'Solo se pueden asignar herramientas en estado Operativa.');
            redirigir('modules/asignaciones/index.php');
        }

        $stmtInsert = $pdo->prepare(
            'INSERT INTO asignaciones_herramientas (id_herramienta, id_usuario, nombre_receptor)
             VALUES (:id_herramienta, :id_usuario, :nombre_receptor)'
        );
        $stmtInsert->execute([
            ':id_herramienta'  => $idHerramienta,
            ':id_usuario'      => $idUsuario,
            ':nombre_receptor' => $nombreReceptor,
        ]);

        $stmtUpdateHer = $pdo->prepare(
            "UPDATE herramientas SET disponibilidad = 'Asignada' WHERE id_herramienta = :id_herramienta"
        );
        $stmtUpdateHer->execute([':id_herramienta' => $idHerramienta]);

        $pdo->commit();
        setFlash('exito', 'Herramienta "' . $herramienta['nombre'] . '" asignada correctamente a ' . $nombreReceptor . '.');
        redirigir('modules/asignaciones/index.php');
    }

    if ($accion === 'devolver') {
        $idAsignacion = (int) ($_POST['id_asignacion'] ?? 0);
        $estadoDevolucion = trim((string) ($_POST['estado_devolucion'] ?? 'Operativa'));
        $estadosValidos = ['Operativa', 'En mantenimiento', 'Dañada'];

        if ($idAsignacion <= 0 || !in_array($estadoDevolucion, $estadosValidos, true)) {
            setFlash('error', 'Datos de devolución inválidos.');
            redirigir('modules/asignaciones/index.php');
        }

        $pdo->beginTransaction();

        $stmtAsig = $pdo->prepare(
            'SELECT id_asignacion, id_herramienta, fecha_devolucion
             FROM asignaciones_herramientas
             WHERE id_asignacion = :id_asignacion
             FOR UPDATE'
        );
        $stmtAsig->execute([':id_asignacion' => $idAsignacion]);
        $asignacion = $stmtAsig->fetch();

        if (!$asignacion || $asignacion['fecha_devolucion'] !== null) {
            $pdo->rollBack();
            setFlash('alerta', 'La asignación ya fue devuelta anteriormente o no existe.');
            redirigir('modules/asignaciones/index.php');
        }

        $stmtCerrar = $pdo->prepare(
            'UPDATE asignaciones_herramientas
             SET fecha_devolucion = NOW(),
                 estado_devolucion = :estado_devolucion
             WHERE id_asignacion = :id_asignacion'
        );
        $stmtCerrar->execute([
            ':estado_devolucion' => $estadoDevolucion,
            ':id_asignacion'     => $idAsignacion,
        ]);

        // Devuelve la disponibilidad al almacen y sincroniza el estado fisico reportado al recibirla.
        $stmtHer = $pdo->prepare(
            "UPDATE herramientas
             SET disponibilidad = 'Disponible',
                 estado_fisico = :estado_fisico
             WHERE id_herramienta = :id_herramienta"
        );
        $stmtHer->execute([
            ':estado_fisico'  => $estadoDevolucion,
            ':id_herramienta' => (int) $asignacion['id_herramienta'],
        ]);

        $pdo->commit();
        setFlash('exito', 'Devolución registrada correctamente (estado reportado: ' . $estadoDevolucion . ').');
        redirigir('modules/asignaciones/index.php');
    }

    setFlash('error', 'Acción no reconocida.');
    redirigir('modules/asignaciones/index.php');
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Error en asignaciones/procesar.php: ' . $e->getMessage());
    setFlash('error', 'No se pudo completar la operación sobre la herramienta.');
    redirigir('modules/asignaciones/index.php');
}
