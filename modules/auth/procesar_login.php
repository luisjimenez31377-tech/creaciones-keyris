<?php
// Controlador de autenticacion de usuarios (Nivel 0.0 del Arbol de Navegacion).
// Valida metodo POST, token CSRF, estado activo y hash bcrypt mediante patron PRG.

declare(strict_types=1);

require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../../includes/helpers.php';

iniciarSesionSegura();

// Rechaza peticiones que no lleguen por el metodo POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('modules/auth/login.php');
}

// Verifica el token CSRF para prevenir envios falsificados entre sitios.
$tokenCsrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
if (!validarCsrf($tokenCsrf)) {
    setFlash('error', 'La solicitud de acceso ha expirado. Intente nuevamente.');
    redirigir('modules/auth/login.php');
}

$usuarioLogin = trim((string) ($_POST['usuario_login'] ?? ''));
$contrasena = (string) ($_POST['contrasena'] ?? '');

$_SESSION['old_usuario_login'] = $usuarioLogin;

if ($usuarioLogin === '' || $contrasena === '') {
    setFlash('error', 'Debe ingresar su usuario y contrasena.');
    redirigir('modules/auth/login.php');
}

// Consulta el usuario junto con su rol asignado mediante sentencia preparada.
$sql = 'SELECT u.id_usuario, u.nombre_completo, u.usuario_login, u.contrasena_hash, u.estado,
               r.id_rol, r.nombre_rol
        FROM usuarios u
        INNER JOIN roles r ON u.id_rol = r.id_rol
        WHERE u.usuario_login = :usuario_login
        LIMIT 1';

$stmt = $pdo->prepare($sql);
$stmt->execute([':usuario_login' => $usuarioLogin]);
$usuario = $stmt->fetch();

// Valida la existencia del usuario y su hash bcrypt antes de verificar el estado de la cuenta.
if (!$usuario || !password_verify($contrasena, (string) $usuario['contrasena_hash'])) {
    setFlash('error', 'Usuario o contrasena incorrectos.');
    redirigir('modules/auth/login.php');
}

if ($usuario['estado'] !== 'Activo') {
    setFlash('error', 'Su cuenta se encuentra inactiva. Contacte al Administrador.');
    redirigir('modules/auth/login.php');
}

// Regenera el identificador de sesion para prevenir fijacion de sesion tras el acceso.
session_regenerate_id(true);
unset($_SESSION['old_usuario_login'], $_SESSION['csrf_token']);

$_SESSION['id_usuario']      = (int) $usuario['id_usuario'];
$_SESSION['nombre_completo'] = (string) $usuario['nombre_completo'];
$_SESSION['usuario_login']   = (string) $usuario['usuario_login'];
$_SESSION['id_rol']          = (int) $usuario['id_rol'];
$_SESSION['rol']             = (string) $usuario['nombre_rol'];

generarCsrf();
setFlash('exito', 'Bienvenido, ' . $usuario['nombre_completo'] . '.');
redirigir('modules/dashboard/index.php');
