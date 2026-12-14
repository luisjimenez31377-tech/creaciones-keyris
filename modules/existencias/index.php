<?php
// Controlador de consulta de existencias y ubicacion en deposito (CU-05).
// Accesible para Administrador y Almacenista; calcula saldos en 3FN desde movimientos_inventario.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador', 'Almacenista']);
require_once __DIR__ . '/../../config/conexion.php';

// Consulta materiales con su ubicacion fisica y saldo calculado dinamicamente en 3FN.
$sqlExistencias = "SELECT m.id_material,
                          m.codigo_material,
                          m.nombre,
                          m.unidad_medida,
                          m.stock_minimo,
                          u.id_ubicacion,
                          u.codigo_ubicacion,
                          u.descripcion AS ubicacion_descripcion,
                          COALESCE(SUM(
                              CASE
                                  WHEN mv.tipo_movimiento = 'Entrada' THEN mv.cantidad
                                  WHEN mv.tipo_movimiento IN ('Despacho', 'Merma') THEN -mv.cantidad
                                  ELSE 0
                              END
                          ), 0) AS saldo_disponible
                   FROM materiales m
                   INNER JOIN ubicaciones u ON m.id_ubicacion = u.id_ubicacion
                   LEFT JOIN movimientos_inventario mv ON m.id_material = mv.id_material
                   GROUP BY m.id_material, m.codigo_material, m.nombre, m.unidad_medida,
                            m.stock_minimo, u.id_ubicacion, u.codigo_ubicacion, u.descripcion
                   ORDER BY m.codigo_material ASC";

$stmtExistencias = $pdo->prepare($sqlExistencias);
$stmtExistencias->execute();
$filas = $stmtExistencias->fetchAll();

// Clasifica cada material segun su saldo 3FN frente al stock minimo definido.
$existencias = [];
$totalOptimos = 0;
$totalBajoMinimo = 0;
$totalAgotados = 0;

foreach ($filas as $fila) {
    $saldo = (float) $fila['saldo_disponible'];
    $minimo = (float) $fila['stock_minimo'];

    if ($saldo <= 0) {
        $estadoStock = 'Agotado';
        $totalAgotados++;
    } elseif ($saldo <= $minimo) {
        $estadoStock = 'Bajo Mínimo';
        $totalBajoMinimo++;
    } else {
        $estadoStock = 'Óptimo';
        $totalOptimos++;
    }

    $fila['saldo_disponible'] = $saldo;
    $fila['estado_stock'] = $estadoStock;
    $existencias[] = $fila;
}

// Consulta ubicaciones para el filtro por estante.
$stmtUbicaciones = $pdo->prepare(
    'SELECT id_ubicacion, codigo_ubicacion, descripcion FROM ubicaciones ORDER BY codigo_ubicacion ASC'
);
$stmtUbicaciones->execute();
$ubicaciones = $stmtUbicaciones->fetchAll();

$tituloPagina = 'Existencias en Depósito';
$moduloActivo = 'existencias';
$scriptsExtra = ['assets/js/operaciones.js'];

require __DIR__ . '/vista_existencias.php';
