<?php
// Controlador de cierre de sesion (Nivel 0.0 del Arbol de Navegacion).
// Limpia variables de sesion, invalida la cookie activa y redirige al acceso.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';

iniciarSesionSegura();

// Vacia el arreglo de sesion en memoria antes de destruir el archivo de sesion.
$_SESSION = [];

// Expira la cookie de sesion en el navegador respetando sus parametros originales.
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        [
            'expires'  => time() - 42000,
            'path'     => $params['path'],
            'domain'   => $params['domain'],
            'secure'   => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]
    );
}

session_destroy();

redirigir('modules/auth/login.php?sesion=cerrada');
