<?php
// Controlador de consulta para asignacion y devolucion de herramientas (CU-08).
// Accesible para Administrador y Almacenista; lista herramientas disponibles, prestamos activos e historial.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador', 'Almacenista']);
require_once __DIR__ . '/../../config/conexion.php';

// Solo se pueden prestar herramientas que esten disponibles y en condicion operativa.
$stmtDisponibles = $pdo->prepare(
    "SELECT h.id_herramienta, h.codigo_herramienta, h.nombre, u.codigo_ubicacion
     FROM herramientas h
     INNER JOIN ubicaciones u ON h.id_ubicacion = u.id_ubicacion
     WHERE h.disponibilidad = 'Disponible' AND h.estado_fisico = 'Operativa'
     ORDER BY h.codigo_herramienta ASC"
);
$stmtDisponibles->execute();
$herramientasDisponibles = $stmtDisponibles->fetchAll();

// Consulta los prestamos actualmente activos (sin fecha de devolucion).
$stmtActivas = $pdo->prepare(
    'SELECT a.id_asignacion, a.nombre_receptor, a.fecha_asignacion,
            h.codigo_herramienta, h.nombre AS nombre_herramienta,
            u.nombre_completo AS nombre_usuario
     FROM asignaciones_herramientas a
     INNER JOIN herramientas h ON a.id_herramienta = h.id_herramienta
     INNER JOIN usuarios u ON a.id_usuario = u.id_usuario
     WHERE a.fecha_devolucion IS NULL
     ORDER BY a.fecha_asignacion ASC'
);
$stmtActivas->execute();
$asignacionesActivas = $stmtActivas->fetchAll();

// Consulta las ultimas 15 devoluciones completadas para auditoria.
$stmtHistorial = $pdo->prepare(
    'SELECT a.id_asignacion, a.nombre_receptor, a.fecha_asignacion, a.fecha_devolucion, a.estado_devolucion,
            h.codigo_herramienta, h.nombre AS nombre_herramienta,
            u.nombre_completo AS nombre_usuario
     FROM asignaciones_herramientas a
     INNER JOIN herramientas h ON a.id_herramienta = h.id_herramienta
     INNER JOIN usuarios u ON a.id_usuario = u.id_usuario
     WHERE a.fecha_devolucion IS NOT NULL
     ORDER BY a.fecha_devolucion DESC
     LIMIT 15'
);
$stmtHistorial->execute();
$historialDevoluciones = $stmtHistorial->fetchAll();

$csrfToken = generarCsrf();
$tituloPagina = 'Asignación y Devolución de Herramientas';
$moduloActivo = 'asignaciones';
$scriptsExtra = ['assets/js/operaciones.js'];

require __DIR__ . '/vista_asignaciones.php';
