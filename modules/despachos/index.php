<?php
// Controlador de consulta para despachos de materiales al taller (CU-07).
// Accesible para Administrador y Almacenista; prepara materiales con saldo 3FN y salidas recientes.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador', 'Almacenista']);
require_once __DIR__ . '/../../config/conexion.php';

// Consulta materiales con ubicacion y saldo disponible actual calculado en 3FN.
$sqlMateriales = "SELECT m.id_material,
                         m.codigo_material,
                         m.nombre,
                         m.unidad_medida,
                         m.stock_minimo,
                         u.codigo_ubicacion,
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
                           m.stock_minimo, u.codigo_ubicacion
                  ORDER BY m.nombre ASC";
$stmtMateriales = $pdo->prepare($sqlMateriales);
$stmtMateriales->execute();
$materiales = $stmtMateriales->fetchAll();

// Consulta los ultimos 20 despachos registrados hacia el taller de confeccion.
$sqlDespachos = "SELECT mv.id_movimiento,
                        mv.cantidad,
                        mv.fecha_hora,
                        mv.motivo_observacion,
                        m.codigo_material,
                        m.nombre AS nombre_material,
                        m.unidad_medida,
                        ub.codigo_ubicacion,
                        u.nombre_completo AS nombre_usuario
                 FROM movimientos_inventario mv
                 INNER JOIN materiales m ON mv.id_material = m.id_material
                 INNER JOIN ubicaciones ub ON m.id_ubicacion = ub.id_ubicacion
                 INNER JOIN usuarios u ON mv.id_usuario = u.id_usuario
                 WHERE mv.tipo_movimiento = 'Despacho'
                 ORDER BY mv.fecha_hora DESC, mv.id_movimiento DESC
                 LIMIT 20";
$stmtDespachos = $pdo->prepare($sqlDespachos);
$stmtDespachos->execute();
$despachosRecientes = $stmtDespachos->fetchAll();

$csrfToken = generarCsrf();
$tituloPagina = 'Despachos al Taller';
$moduloActivo = 'despachos';
$scriptsExtra = ['assets/js/operaciones.js'];

require __DIR__ . '/vista_despachos.php';
