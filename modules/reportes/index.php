<?php
// Controlador de consulta para reportes de inventario y movimientos (CU-10).
// Accesible para Administrador y Almacenista; aplica filtros combinables sobre el Kardex 3FN.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador', 'Almacenista']);
require_once __DIR__ . '/../../config/conexion.php';

// Lee y valida los parametros de filtro GET.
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

$sqlKardex = "SELECT mv.id_movimiento,
                     mv.fecha_hora,
                     mv.tipo_movimiento,
                     mv.cantidad,
                     mv.motivo_observacion,
                     m.codigo_material,
                     m.nombre AS nombre_material,
                     m.unidad_medida,
                     ub.codigo_ubicacion,
                     p.razon_social AS nombre_proveedor,
                     u.nombre_completo AS nombre_usuario
              FROM movimientos_inventario mv
              INNER JOIN materiales m ON mv.id_material = m.id_material
              INNER JOIN ubicaciones ub ON m.id_ubicacion = ub.id_ubicacion
              INNER JOIN usuarios u ON mv.id_usuario = u.id_usuario
              LEFT JOIN proveedores p ON mv.id_proveedor = p.id_proveedor
              {$whereSql}
              ORDER BY mv.fecha_hora DESC, mv.id_movimiento DESC";

$stmtKardex = $pdo->prepare($sqlKardex);
$stmtKardex->execute($parametros);
$movimientos = $stmtKardex->fetchAll();

// Calcula totales acumulados de unidades segun el tipo de movimiento filtrado.
$totalEntradas = 0.0;
$totalDespachos = 0.0;
$totalMermas = 0.0;

foreach ($movimientos as $mov) {
    $cant = (float) $mov['cantidad'];
    if ($mov['tipo_movimiento'] === 'Entrada') {
        $totalEntradas += $cant;
    } elseif ($mov['tipo_movimiento'] === 'Despacho') {
        $totalDespachos += $cant;
    } else {
        $totalMermas += $cant;
    }
}

// Consulta estado general consolidado del inventario en 3FN para el bloque de resumen imprimible.
$sqlResumenInv = "SELECT m.codigo_material,
                         m.nombre,
                         m.unidad_medida,
                         m.stock_minimo,
                         ub.codigo_ubicacion,
                         COALESCE(SUM(
                             CASE
                                 WHEN mv.tipo_movimiento = 'Entrada' THEN mv.cantidad
                                 WHEN mv.tipo_movimiento IN ('Despacho', 'Merma') THEN -mv.cantidad
                                 ELSE 0
                             END
                         ), 0) AS saldo_disponible
                  FROM materiales m
                  INNER JOIN ubicaciones ub ON m.id_ubicacion = ub.id_ubicacion
                  LEFT JOIN movimientos_inventario mv ON m.id_material = mv.id_material
                  GROUP BY m.id_material, m.codigo_material, m.nombre, m.unidad_medida,
                           m.stock_minimo, ub.codigo_ubicacion
                  ORDER BY m.codigo_material ASC";
$stmtResumenInv = $pdo->prepare($sqlResumenInv);
$stmtResumenInv->execute();
$inventarioGeneral = $stmtResumenInv->fetchAll();

// Catalogos para los selectores de filtro.
$stmtListaMat = $pdo->prepare('SELECT id_material, codigo_material, nombre FROM materiales ORDER BY nombre ASC');
$stmtListaMat->execute();
$listaMateriales = $stmtListaMat->fetchAll();

$stmtListaUsr = $pdo->prepare('SELECT id_usuario, nombre_completo FROM usuarios ORDER BY nombre_completo ASC');
$stmtListaUsr->execute();
$listaUsuarios = $stmtListaUsr->fetchAll();

$queryCsv = http_build_query([
    'desde'       => $desde,
    'hasta'       => $hasta,
    'tipo'        => $tipo,
    'id_material' => $idMaterial > 0 ? $idMaterial : '',
    'id_usuario'  => $idUsuario > 0 ? $idUsuario : '',
]);

$filtros = [
    'desde'       => $desde,
    'hasta'       => $hasta,
    'tipo'        => $tipo,
    'id_material' => $idMaterial,
    'id_usuario'  => $idUsuario,
];

$tituloPagina = 'Reportes e Historial de Movimientos';
$moduloActivo = 'reportes';
$scriptsExtra = ['assets/js/reportes.js'];

require __DIR__ . '/vista_reportes.php';
