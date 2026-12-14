<?php
// Guardia de autenticacion y autorizacion por rol (Nivel 0.0 del Arbol de Navegacion).
// Protege las rutas privadas y restringe el acceso entre Administrador y Almacenista.

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

iniciarSesionSegura();

// Si no existe una sesion valida, redirige al formulario de acceso.
if (
    empty($_SESSION['id_usuario']) ||
    empty($_SESSION['usuario_login']) ||
    empty($_SESSION['rol'])
) {
    setFlash('alerta', 'Debe iniciar sesion para acceder al sistema.');
    redirigir('modules/auth/login.php');
}

// Restringe el acceso de una vista o controlador a los roles explicitamente autorizados.
function requerirRol(array $rolesPermitidos): void
{
    $rolActual = $_SESSION['rol'] ?? '';

    if (!in_array($rolActual, $rolesPermitidos, true)) {
        http_response_code(403);
        setFlash('error', 'No posee permisos para acceder a esta seccion.');
        redirigir('modules/dashboard/index.php');
    }
}
