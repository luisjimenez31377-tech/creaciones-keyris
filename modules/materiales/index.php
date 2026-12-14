<?php
// Controlador de consulta para materiales y ubicaciones fisicas (CU-02).
// Acceso exclusivo para Administrador; calcula saldo disponible 3FN con obtenerSaldoMaterial().

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador']);
require_once __DIR__ . '/../../config/conexion.php';

// Consulta estantes o ubicaciones del deposito ordenados por codigo.
$stmtUbicaciones = $pdo->prepare(
    'SELECT u.id_ubicacion, u.codigo_ubicacion, u.descripcion,
            (SELECT COUNT(*) FROM materiales m WHERE m.id_ubicacion = u.id_ubicacion) AS total_materiales
     FROM ubicaciones u
     ORDER BY u.codigo_ubicacion ASC'
);
$stmtUbicaciones->execute();
$ubicaciones = $stmtUbicaciones->fetchAll();

// Consulta materiales vinculados a su ubicacion fisica en deposito.
$stmtMateriales = $pdo->prepare(
    'SELECT m.id_material, m.id_ubicacion, m.codigo_material, m.nombre, m.unidad_medida, m.stock_minimo,
            u.codigo_ubicacion, u.descripcion AS ubicacion_descripcion
     FROM materiales m
     INNER JOIN ubicaciones u ON m.id_ubicacion = u.id_ubicacion
     ORDER BY m.codigo_material ASC'
);
$stmtMateriales->execute();
$filasMateriales = $stmtMateriales->fetchAll();

// Calcula el saldo disponible dinamico (3FN) para cada material y contabiliza alertas criticas.
$materiales = [];
$totalStockBajo = 0;
foreach ($filasMateriales as $mat) {
    $saldoDisponible = obtenerSaldoMaterial($pdo, (int) $mat['id_material']);
    $mat['saldo_disponible'] = $saldoDisponible;
    if ($saldoDisponible <= (float) $mat['stock_minimo']) {
        $totalStockBajo++;
    }
    $materiales[] = $mat;
}

// Carga material en edicion si se solicita por GET.
$materialEditar = null;
$idEditarMaterial = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);
if ($idEditarMaterial !== false && $idEditarMaterial !== null && $idEditarMaterial > 0) {
    $stmtEditarMat = $pdo->prepare(
        'SELECT id_material, id_ubicacion, codigo_material, nombre, unidad_medida, stock_minimo
         FROM materiales
         WHERE id_material = :id_material
         LIMIT 1'
    );
    $stmtEditarMat->execute([':id_material' => $idEditarMaterial]);
    $materialEditar = $stmtEditarMat->fetch() ?: null;

    if ($materialEditar === null) {
        setFlash('alerta', 'El material solicitado no existe.');
        redirigir('modules/materiales/index.php');
    }
}

// Carga ubicacion en edicion si se solicita por GET.
$ubicacionEditar = null;
$idEditarUbicacion = filter_input(INPUT_GET, 'editar_ubicacion', FILTER_VALIDATE_INT);
if ($idEditarUbicacion !== false && $idEditarUbicacion !== null && $idEditarUbicacion > 0) {
    $stmtEditarUbi = $pdo->prepare(
        'SELECT id_ubicacion, codigo_ubicacion, descripcion
         FROM ubicaciones
         WHERE id_ubicacion = :id_ubicacion
         LIMIT 1'
    );
    $stmtEditarUbi->execute([':id_ubicacion' => $idEditarUbicacion]);
    $ubicacionEditar = $stmtEditarUbi->fetch() ?: null;

    if ($ubicacionEditar === null) {
        setFlash('alerta', 'La ubicación solicitada no existe.');
        redirigir('modules/materiales/index.php');
    }
}

$csrfToken = generarCsrf();
$tituloPagina = 'Materiales y Ubicaciones';
$moduloActivo = 'materiales';
$scriptsExtra = ['assets/js/catalogos.js'];

require __DIR__ . '/vista_materiales.php';
