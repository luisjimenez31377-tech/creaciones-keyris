<?php
// Controlador de consulta para gestion de proveedores (CU-04).
// Acceso exclusivo para Administrador; prepara directorio de proveedores y registro en edicion.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador']);
require_once __DIR__ . '/../../config/conexion.php';

// Consulta los proveedores ordenados alfabeticamente por razon social.
$stmtProveedores = $pdo->prepare(
    'SELECT id_proveedor, rif, razon_social, telefono, correo, direccion
     FROM proveedores
     ORDER BY razon_social ASC'
);
$stmtProveedores->execute();
$proveedores = $stmtProveedores->fetchAll();

// Si se solicita edicion por GET, recupera el proveedor seleccionado.
$proveedorEditar = null;
$idEditar = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);
if ($idEditar !== false && $idEditar !== null && $idEditar > 0) {
    $stmtEditar = $pdo->prepare(
        'SELECT id_proveedor, rif, razon_social, telefono, correo, direccion
         FROM proveedores
         WHERE id_proveedor = :id_proveedor
         LIMIT 1'
    );
    $stmtEditar->execute([':id_proveedor' => $idEditar]);
    $proveedorEditar = $stmtEditar->fetch() ?: null;

    if ($proveedorEditar === null) {
        setFlash('alerta', 'El proveedor solicitado no existe.');
        redirigir('modules/proveedores/index.php');
    }
}

$csrfToken = generarCsrf();
$tituloPagina = 'Proveedores';
$moduloActivo = 'proveedores';
$scriptsExtra = ['assets/js/catalogos.js'];

require __DIR__ . '/vista_proveedores.php';
