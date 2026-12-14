<?php
// Controlador de exportacion CSV del Kardex de movimientos (CU-10).
// PHP 8 puro; genera archivo UTF-8 con BOM y separador ';' compatible con Excel y OnlyOffice.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador', 'Almacenista']);
require_once __DIR__ . '/../../config/conexion.php';

$desde = trim((string) ($_GET['desde'] ?? ''));
$hasta = trim((string) ($_GET['hasta'] ?? ''));
$tipo = trim((string) ($_GET['tipo'] ?? ''));
$idMaterial = filter_input(INPUT_GET, 'id_material', FILTER_VALIDATE_INT) ?: 0;
$idUsuario = filter_input(INPUT_GET, 'id_usuario', FILTER_VALIDATE_INT) ?: 0;

if ($desde !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $desde)) {
    $desde = '';
}
if ($hasta !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $hasta)) {
    $hasta = '';
}
if (!in_array($tipo, ['Entrada', 'Despacho', 'Merma'], true)) {
    $tipo = '';
}

$condiciones = [];
$parametros = [];

if ($desde !== '') {
    $condiciones[] = 'mv.fecha_hora >= :desde';
    $parametros[':desde'] = $desde . ' 00:00:00';
}
if ($hasta !== '') {
    $condiciones[] = 'mv.fecha_hora <= :hasta';
    $parametros[':hasta'] = $hasta . ' 23:59:59';
}
if ($tipo !== '') {
    $condiciones[] = 'mv.tipo_movimiento = :tipo';
    $parametros[':tipo'] = $tipo;
}
if ($idMaterial > 0) {
    $condiciones[] = 'mv.id_material = :id_material';
    $parametros[':id_material'] = $idMaterial;
}
if ($idUsuario > 0) {
    $condiciones[] = 'mv.id_usuario = :id_usuario';
    $parametros[':id_usuario'] = $idUsuario;
}

$whereSql = !empty($condiciones) ? ('WHERE ' . implode(' AND ', $condiciones)) : '';

$sql = "SELECT mv.id_movimiento,
               mv.fecha_hora,
               mv.tipo_movimiento,
               m.codigo_material,
               m.nombre AS nombre_material,
               ub.codigo_ubicacion,
               mv.cantidad,
               m.unidad_medida,
               COALESCE(p.razon_social, 'N/A') AS proveedor,
               u.nombre_completo AS responsable,
               mv.motivo_observacion
        FROM movimientos_inventario mv
        INNER JOIN materiales m ON mv.id_material = m.id_material
        INNER JOIN ubicaciones ub ON m.id_ubicacion = ub.id_ubicacion
        INNER JOIN usuarios u ON mv.id_usuario = u.id_usuario
        LEFT JOIN proveedores p ON mv.id_proveedor = p.id_proveedor
        {$whereSql}
        ORDER BY mv.fecha_hora DESC, mv.id_movimiento DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($parametros);
$filas = $stmt->fetchAll();

$nombreArchivo = 'reporte_kardex_creaciones_keyris_' . date('Ymd_His') . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
header('Pragma: no-cache');
header('Expires: 0');

$salida = fopen('php://output', 'wb');
if ($salida === false) {
    http_response_code(500);
    exit('No se pudo generar el archivo CSV.');
}

// Escribe BOM UTF-8 para preservar acentos y eñes al abrir en Excel u OnlyOffice.
fwrite($salida, "\xEF\xBB\xBF");

fputcsv($salida, [
    'ID Movimiento',
    'Fecha y Hora',
    'Tipo',
    'Código Material',
    'Material',
    'Ubicación',
    'Cantidad',
    'Unidad',
    'Proveedor',
    'Responsable',
    'Motivo / Observación',
], ';');

foreach ($filas as $fila) {
    fputcsv($salida, [
        $fila['id_movimiento'],
        $fila['fecha_hora'],
        $fila['tipo_movimiento'],
        $fila['codigo_material'],
        $fila['nombre_material'],
        $fila['codigo_ubicacion'],
        number_format((float) $fila['cantidad'], 2, ',', ''),
        $fila['unidad_medida'],
        $fila['proveedor'],
        $fila['responsable'],
        $fila['motivo_observacion'],
    ], ';');
}

fclose($salida);
exit;
