<?php
// Controlador de consulta para el catalogo de herramientas (CU-03).
// Acceso exclusivo para Administrador; prepara herramientas, ubicaciones y registro en edicion.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador']);
require_once __DIR__ . '/../../config/conexion.php';

$stmtHerramientas = $pdo->prepare(
    'SELECT h.id_herramienta, h.id_ubicacion, h.codigo_herramienta, h.nombre, h.estado_fisico, h.disponibilidad,
            u.codigo_ubicacion, u.descripcion AS ubicacion_descripcion
     FROM herramientas h
     INNER JOIN ubicaciones u ON h.id_ubicacion = u.id_ubicacion
     ORDER BY h.codigo_herramienta ASC'
);
$stmtHerramientas->execute();
$herramientas = $stmtHerramientas->fetchAll();

$stmtUbicaciones = $pdo->prepare(
    'SELECT id_ubicacion, codigo_ubicacion, descripcion FROM ubicaciones ORDER BY codigo_ubicacion ASC'
);
$stmtUbicaciones->execute();
$ubicaciones = $stmtUbicaciones->fetchAll();

$herramientaEditar = null;
$idEditar = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);
if ($idEditar !== false && $idEditar !== null && $idEditar > 0) {
    $stmtEditar = $pdo->prepare(
        'SELECT id_herramienta, id_ubicacion, codigo_herramienta, nombre, estado_fisico, disponibilidad
         FROM herramientas
         WHERE id_herramienta = :id_herramienta
         LIMIT 1'
    );
    $stmtEditar->execute([':id_herramienta' => $idEditar]);
    $herramientaEditar = $stmtEditar->fetch() ?: null;

    if ($herramientaEditar === null) {
        setFlash('alerta', 'La herramienta solicitada no existe.');
        redirigir('modules/herramientas/index.php');
    }
}

$totalOperativas = 0;
$totalDisponibles = 0;
foreach ($herramientas as $her) {
    if (($her['estado_fisico'] ?? '') === 'Operativa') {
        $totalOperativas++;
    }
    if (($her['disponibilidad'] ?? '') === 'Disponible') {
        $totalDisponibles++;
    }
}

$csrfToken = generarCsrf();
$tituloPagina = 'Catálogo de Herramientas';
$moduloActivo = 'herramientas';
$scriptsExtra = ['assets/js/catalogos.js'];

require __DIR__ . '/vista_herramientas.php';
