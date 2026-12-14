<?php
// Controlador del Panel Principal (Nivel 1.0 del Arbol de Navegacion).
// Consulta indicadores en tiempo real en MariaDB (3FN) y transfiere los datos a la vista.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
require_once __DIR__ . '/../../config/conexion.php';

// Consulta el total de materiales registrados en el catalogo.
$stmtTotalMateriales = $pdo->prepare('SELECT COUNT(*) FROM materiales');
$stmtTotalMateriales->execute();
$totalMateriales = (int) $stmtTotalMateriales->fetchColumn();

// Calcula en 3FN cuantos materiales se encuentran en o por debajo de su stock minimo.
$sqlAlertas = "SELECT COUNT(*) FROM (
                   SELECT m.id_material,
                          m.stock_minimo,
                          COALESCE(SUM(
                              CASE
                                  WHEN mv.tipo_movimiento = 'Entrada' THEN mv.cantidad
                                  WHEN mv.tipo_movimiento IN ('Despacho', 'Merma') THEN -mv.cantidad
                                  ELSE 0
                              END
                          ), 0) AS saldo_disponible
                   FROM materiales m
                   LEFT JOIN movimientos_inventario mv ON m.id_material = mv.id_material
                   GROUP BY m.id_material, m.stock_minimo
                   HAVING saldo_disponible <= m.stock_minimo
               ) AS subconsulta_alertas";
$stmtAlertas = $pdo->prepare($sqlAlertas);
$stmtAlertas->execute();
$totalAlertasStock = (int) $stmtAlertas->fetchColumn();

// Consulta la disponibilidad actual del catalogo de herramientas.
$sqlHerramientas = "SELECT
                        COUNT(*) AS total,
                        COALESCE(SUM(CASE WHEN disponibilidad = 'Disponible' THEN 1 ELSE 0 END), 0) AS disponibles,
                        COALESCE(SUM(CASE WHEN disponibilidad = 'Asignada' THEN 1 ELSE 0 END), 0) AS asignadas
                    FROM herramientas";
$stmtHerramientas = $pdo->prepare($sqlHerramientas);
$stmtHerramientas->execute();
$resumenHerramientas = $stmtHerramientas->fetch() ?: ['total' => 0, 'disponibles' => 0, 'asignadas' => 0];

// Obtiene los ultimos 5 movimientos registrados en el Kardex para trazabilidad inmediata.
$sqlMovimientos = 'SELECT mv.id_movimiento,
                          mv.tipo_movimiento,
                          mv.cantidad,
                          mv.fecha_hora,
                          mv.motivo_observacion,
                          m.codigo_material,
                          m.nombre AS nombre_material,
                          m.unidad_medida,
                          u.nombre_completo AS usuario_nombre
                   FROM movimientos_inventario mv
                   INNER JOIN materiales m ON mv.id_material = m.id_material
                   INNER JOIN usuarios u ON mv.id_usuario = u.id_usuario
                   ORDER BY mv.fecha_hora DESC, mv.id_movimiento DESC
                   LIMIT 5';
$stmtMovimientos = $pdo->prepare($sqlMovimientos);
$stmtMovimientos->execute();
$ultimosMovimientos = $stmtMovimientos->fetchAll();

// Prepara variables de presentacion para la vista sin exponer logica SQL.
$tituloPagina = 'Panel Principal';
$moduloActivo = 'dashboard';
$esAdmin = (($_SESSION['rol'] ?? '') === 'Administrador');

require __DIR__ . '/vista_dashboard.php';
