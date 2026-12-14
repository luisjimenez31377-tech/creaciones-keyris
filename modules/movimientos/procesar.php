<?php
// Controlador transaccional ACID para registrar entradas y mermas de materiales (CU-06).
// PHP 8 puro; valida rol, CSRF, proveedor en entradas, saldo 3FN en mermas y patron PRG.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador', 'Almacenista']);
require_once __DIR__ . '/../../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('modules/movimientos/index.php');
}

$tokenCsrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
if (!validarCsrf($tokenCsrf)) {
    setFlash('error', 'Token de seguridad inválido. Intente nuevamente.');
    redirigir('modules/movimientos/index.php');
}

$tipoMovimiento = trim((string) ($_POST['tipo_movimiento'] ?? ''));
$idMaterial = (int) ($_POST['id_material'] ?? 0);
$idProveedorRaw = (int) ($_POST['id_proveedor'] ?? 0);
$cantidadRaw = str_replace(',', '.', trim((string) ($_POST['cantidad'] ?? '')));
$motivoObservacion = trim((string) ($_POST['motivo_observacion'] ?? ''));
$idUsuario = (int) ($_SESSION['id_usuario'] ?? 0);

if (!in_array($tipoMovimiento, ['Entrada', 'Merma'], true)) {
    setFlash('error', 'El tipo de movimiento debe ser Entrada o Merma.');
    redirigir('modules/movimientos/index.php');
}

if ($idMaterial <= 0 || $cantidadRaw === '' || !is_numeric($cantidadRaw) || (float) $cantidadRaw <= 0) {
    setFlash('error', 'Seleccione un material e indique una cantidad mayor a cero.');
    redirigir('modules/movimientos/index.php');
}

if ($motivoObservacion === '' || strlen($motivoObservacion) > 200) {
    setFlash('error', 'Indique un motivo u observación válido (máximo 200 caracteres).');
    redirigir('modules/movimientos/index.php');
}

$cantidad = round((float) $cantidadRaw, 2);

// Regla de negocio CU-06: en Entrada el proveedor es obligatorio; en Merma va NULL.
$idProveedor = null;
if ($tipoMovimiento === 'Entrada') {
    if ($idProveedorRaw <= 0) {
        setFlash('error', 'Para registrar una Entrada debe seleccionar un proveedor válido.');
        redirigir('modules/movimientos/index.php');
    }
    $idProveedor = $idProveedorRaw;
}

try {
    $pdo->beginTransaction();

    // Bloquea la fila del material para serializar calculos concurrentes de saldo 3FN.
    $stmtMat = $pdo->prepare(
        'SELECT id_material, nombre, unidad_medida FROM materiales WHERE id_material = :id_material FOR UPDATE'
    );
    $stmtMat->execute([':id_material' => $idMaterial]);
    $material = $stmtMat->fetch();

    if (!$material) {
        $pdo->rollBack();
        setFlash('error', 'El material seleccionado no existe.');
        redirigir('modules/movimientos/index.php');
    }

    if ($tipoMovimiento === 'Entrada') {
        $stmtProv = $pdo->prepare('SELECT COUNT(*) FROM proveedores WHERE id_proveedor = :id_proveedor');
        $stmtProv->execute([':id_proveedor' => $idProveedor]);
        if ((int) $stmtProv->fetchColumn() === 0) {
            $pdo->rollBack();
            setFlash('error', 'El proveedor seleccionado no existe en el directorio.');
            redirigir('modules/movimientos/index.php');
        }
    } else {
        // En Merma valida dentro de la transaccion que el saldo 3FN cubra la cantidad solicitada.
        $saldoActual = obtenerSaldoMaterial($pdo, $idMaterial);
        if ($cantidad > $saldoActual) {
            $pdo->rollBack();
            $saldoFormateado = number_format($saldoActual, 2, ',', '.');
            setFlash(
                'error',
                'Saldo disponible insuficiente para registrar la merma. Existencia actual: '
                . $saldoFormateado . ' ' . $material['unidad_medida'] . '.'
            );
            redirigir('modules/movimientos/index.php');
        }
    }

    // Inserta el movimiento inmutable en el Kardex sin modificar columnas estaticas de stock.
    $stmtInsert = $pdo->prepare(
        'INSERT INTO movimientos_inventario (id_material, id_usuario, id_proveedor, tipo_movimiento, cantidad, motivo_observacion)
         VALUES (:id_material, :id_usuario, :id_proveedor, :tipo_movimiento, :cantidad, :motivo_observacion)'
    );
    $stmtInsert->execute([
        ':id_material'        => $idMaterial,
        ':id_usuario'         => $idUsuario,
        ':id_proveedor'       => $idProveedor,
        ':tipo_movimiento'    => $tipoMovimiento,
        ':cantidad'           => $cantidad,
        ':motivo_observacion' => $motivoObservacion,
    ]);

    $nuevoSaldo = obtenerSaldoMaterial($pdo, $idMaterial);
    $pdo->commit();

    setFlash(
        'exito',
        $tipoMovimiento . ' registrada correctamente para ' . $material['nombre']
        . '. Saldo actualizado: ' . number_format($nuevoSaldo, 2, ',', '.') . ' ' . $material['unidad_medida'] . '.'
    );
    redirigir('modules/movimientos/index.php');
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Error en movimientos/procesar.php: ' . $e->getMessage());
    setFlash('error', 'No se pudo registrar el movimiento de inventario.');
    redirigir('modules/movimientos/index.php');
}
