<?php
// Controlador de consulta para entradas y mermas de materiales (CU-06).
// Accesible para Administrador y Almacenista; prepara catalogos con saldo 3FN y ultimos registros.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador', 'Almacenista']);
require_once __DIR__ . '/../../config/conexion.php';

// Obtiene materiales con su ubicacion y saldo disponible actual (3FN) para vista previa en vivo.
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

// Obtiene proveedores disponibles para movimientos de tipo Entrada.
$stmtProveedores = $pdo->prepare(
    'SELECT id_proveedor, rif, razon_social FROM proveedores ORDER BY razon_social ASC'
);
$stmtProveedores->execute();
$proveedores = $stmtProveedores->fetchAll();

// Consulta los ultimos 20 movimientos de Entrada y Merma registrados en el Kardex.
$sqlHistorial = "SELECT mv.id_movimiento,
                        mv.tipo_movimiento,
                        mv.cantidad,
                        mv.fecha_hora,
                        mv.motivo_observacion,
                        m.codigo_material,
                        m.nombre AS nombre_material,
                        m.unidad_medida,
                        p.razon_social AS nombre_proveedor,
                        u.nombre_completo AS nombre_usuario
                 FROM movimientos_inventario mv
                 INNER JOIN materiales m ON mv.id_material = m.id_material
                 INNER JOIN usuarios u ON mv.id_usuario = u.id_usuario
                 LEFT JOIN proveedores p ON mv.id_proveedor = p.id_proveedor
                 WHERE mv.tipo_movimiento IN ('Entrada', 'Merma')
                 ORDER BY mv.fecha_hora DESC, mv.id_movimiento DESC
                 LIMIT 20";
$stmtHistorial = $pdo->prepare($sqlHistorial);
$stmtHistorial->execute();
$movimientosRecientes = $stmtHistorial->fetchAll();

$csrfToken = generarCsrf();
$tituloPagina = 'Entradas y Mermas de Materiales';
$moduloActivo = 'movimientos';
$scriptsExtra = ['assets/js/operaciones.js'];

require __DIR__ . '/vista_movimientos.php';
