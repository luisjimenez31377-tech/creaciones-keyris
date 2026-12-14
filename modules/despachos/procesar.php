<?php
// Controlador transaccional ACID para registrar despachos de materiales al taller (CU-07).
// PHP 8 puro; bloquea fila con FOR UPDATE, valida saldo 3FN >= cantidad e impide saldos negativos.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador', 'Almacenista']);
require_once __DIR__ . '/../../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('modules/despachos/index.php');
}

$tokenCsrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
if (!validarCsrf($tokenCsrf)) {
    setFlash('error', 'Token de seguridad inválido. Intente nuevamente.');
    redirigir('modules/despachos/index.php');
}

$idMaterial = (int) ($_POST['id_material'] ?? 0);
$cantidadRaw = str_replace(',', '.', trim((string) ($_POST['cantidad'] ?? '')));
$motivoObservacion = trim((string) ($_POST['motivo_observacion'] ?? ''));
$idUsuario = (int) ($_SESSION['id_usuario'] ?? 0);

if ($idMaterial <= 0 || $cantidadRaw === '' || !is_numeric($cantidadRaw) || (float) $cantidadRaw <= 0) {
    setFlash('error', 'Seleccione un material e indique una cantidad mayor a cero.');
    redirigir('modules/despachos/index.php');
}

if ($motivoObservacion === '' || strlen($motivoObservacion) > 200) {
    setFlash('error', 'Indique la orden de producción o destino en taller (máximo 200 caracteres).');
    redirigir('modules/despachos/index.php');
}

$cantidad = round((float) $cantidadRaw, 2);

try {
    $pdo->beginTransaction();

    // Bloquea el registro del material para evitar condiciones de carrera entre despachos simultaneos.
    $stmtMat = $pdo->prepare(
        'SELECT id_material, nombre, unidad_medida, stock_minimo
         FROM materiales
         WHERE id_material = :id_material
         FOR UPDATE'
    );
    $stmtMat->execute([':id_material' => $idMaterial]);
    $material = $stmtMat->fetch();

    if (!$material) {
        $pdo->rollBack();
        setFlash('error', 'El material seleccionado no existe.');
        redirigir('modules/despachos/index.php');
    }

    // Valida dentro de la transaccion que el saldo disponible 3FN cubra el despacho solicitado.
    $saldoActual = obtenerSaldoMaterial($pdo, $idMaterial);
    if ($cantidad > $saldoActual) {
        $pdo->rollBack();
        setFlash(
            'error',
            'Existencia insuficiente para el despacho. Saldo disponible actual: '
            . number_format($saldoActual, 2, ',', '.') . ' ' . $material['unidad_medida'] . '.'
        );
        redirigir('modules/despachos/index.php');
    }

    // En despachos al taller id_proveedor va NULL porque corresponde a consumo interno (DA-07).
    $stmtInsert = $pdo->prepare(
        "INSERT INTO movimientos_inventario (id_material, id_usuario, id_proveedor, tipo_movimiento, cantidad, motivo_observacion)
         VALUES (:id_material, :id_usuario, NULL, 'Despacho', :cantidad, :motivo_observacion)"
    );
    $stmtInsert->execute([
        ':id_material'        => $idMaterial,
        ':id_usuario'         => $idUsuario,
        ':cantidad'           => $cantidad,
        ':motivo_observacion' => $motivoObservacion,
    ]);

    $nuevoSaldo = obtenerSaldoMaterial($pdo, $idMaterial);
    $pdo->commit();

    $avisoMinimo = $nuevoSaldo <= (float) $material['stock_minimo']
        ? ' Alerta: el material quedó en o por debajo del stock mínimo.'
        : '';

    setFlash(
        'exito',
        'Despacho registrado para ' . $material['nombre']
        . '. Saldo restante: ' . number_format($nuevoSaldo, 2, ',', '.') . ' ' . $material['unidad_medida'] . '.' . $avisoMinimo
    );
    redirigir('modules/despachos/index.php');
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Error en despachos/procesar.php: ' . $e->getMessage());
    setFlash('error', 'No se pudo registrar el despacho de material al taller.');
    redirigir('modules/despachos/index.php');
}
