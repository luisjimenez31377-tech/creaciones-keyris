<?php
// Punto de entrada raiz del sistema (Nivel 0.0 / 1.0 del Arbol de Navegacion).
// Redirige al panel principal si hay sesion activa o al acceso de credenciales en caso contrario.

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

iniciarSesionSegura();

if (!empty($_SESSION['id_usuario']) && !empty($_SESSION['rol'])) {
    redirigir('modules/dashboard/index.php');
}

redirigir('modules/auth/login.php');
