<?php
// Controlador de consulta para gestion de usuarios y roles (CU-01).
// Acceso exclusivo para Administrador; prepara listado de usuarios, roles y registro en edicion.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador']);
require_once __DIR__ . '/../../config/conexion.php';

// Consulta usuarios junto con la descripcion de su rol asignado.
$sqlUsuarios = 'SELECT u.id_usuario, u.id_rol, u.nombre_completo, u.cedula, u.usuario_login, u.estado,
                       r.nombre_rol
                FROM usuarios u
                INNER JOIN roles r ON u.id_rol = r.id_rol
                ORDER BY u.id_usuario ASC';
$stmtUsuarios = $pdo->prepare($sqlUsuarios);
$stmtUsuarios->execute();
$usuarios = $stmtUsuarios->fetchAll();

// Consulta el catalogo de roles disponibles para los formularios de creacion y edicion.
$stmtRoles = $pdo->prepare('SELECT id_rol, nombre_rol, descripcion FROM roles ORDER BY id_rol ASC');
$stmtRoles->execute();
$roles = $stmtRoles->fetchAll();

// Si se solicita edicion por GET, carga el usuario seleccionado de forma segura.
$usuarioEditar = null;
$idEditar = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);
if ($idEditar !== false && $idEditar !== null && $idEditar > 0) {
    $stmtEditar = $pdo->prepare(
        'SELECT id_usuario, id_rol, nombre_completo, cedula, usuario_login, estado
         FROM usuarios
         WHERE id_usuario = :id_usuario
         LIMIT 1'
    );
    $stmtEditar->execute([':id_usuario' => $idEditar]);
    $usuarioEditar = $stmtEditar->fetch() ?: null;

    if ($usuarioEditar === null) {
        setFlash('alerta', 'El usuario solicitado no existe.');
        redirigir('modules/usuarios/index.php');
    }
}

$totalActivos = 0;
foreach ($usuarios as $fila) {
    if (($fila['estado'] ?? '') === 'Activo') {
        $totalActivos++;
    }
}

$csrfToken = generarCsrf();
$idUsuarioSesion = (int) ($_SESSION['id_usuario'] ?? 0);
$tituloPagina = 'Usuarios y Roles';
$moduloActivo = 'usuarios';
$scriptsExtra = ['assets/js/catalogos.js'];

require __DIR__ . '/vista_usuarios.php';
