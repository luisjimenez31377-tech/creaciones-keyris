<?php
// Vista de acceso y validacion de credenciales (Nivel 0.0 del Arbol de Navegacion).
// Composicion Split-Screen editorial en HTML5 + Tailwind CSS sin consultas SQL ni logica POST.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';

iniciarSesionSegura();

if (!empty($_SESSION['id_usuario']) && !empty($_SESSION['rol'])) {
    redirigir('modules/dashboard/index.php');
}

$csrfToken = generarCsrf();
$flash = getFlash();
$usuarioAnterior = isset($_SESSION['old_usuario_login']) && is_string($_SESSION['old_usuario_login'])
    ? $_SESSION['old_usuario_login']
    : '';
unset($_SESSION['old_usuario_login']);

$sesionCerrada = (($_GET['sesion'] ?? '') === 'cerrada');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema — Creaciones Keyris C.A.</title>
    <link rel="stylesheet" href="../../assets/css/app.css">
    <script src="../../assets/js/auth.js" defer></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased flex">
    <div class="w-full min-h-screen grid grid-cols-1 lg:grid-cols-2">
        <section class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 text-slate-100 p-12 border-r border-slate-800">
            <div>
                <div class="inline-flex items-center gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-700 border border-yellow-600 text-sm font-semibold tracking-wider text-white">
                        CK
                    </span>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-yellow-400 font-semibold">Atelier de Alta Costura</p>
                        <p class="text-sm font-medium text-slate-300">Morón, Estado Carabobo</p>
                    </div>
                </div>
            </div>

            <div class="max-w-md space-y-6">
                <div class="w-14 h-0.5 bg-yellow-600"></div>
                <h1 class="text-4xl font-semibold tracking-tight text-white leading-tight">
                    Creaciones Keyris C.A.
                </h1>
                <p class="text-base text-slate-300 leading-relaxed">
                    Sistema Automatizado de Gestión de Inventario de Almacén. Trazabilidad precisa de telas, avíos, herramientas y despachos al taller de confección.
                </p>
                <div class="grid grid-cols-2 gap-4 pt-4">
                    <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-4">
                        <p class="text-xs uppercase tracking-wider text-yellow-400 font-semibold">Integridad 3FN</p>
                        <p class="mt-1 text-sm text-slate-300">Existencias calculadas en tiempo real desde Kardex.</p>
                    </div>
                    <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-4">
                        <p class="text-xs uppercase tracking-wider text-yellow-400 font-semibold">Control por Rol</p>
                        <p class="mt-1 text-sm text-slate-300">Acceso auditado para Administrador y Almacenista.</p>
                    </div>
                </div>
            </div>

            <p class="text-xs text-slate-400">
                Creaciones Keyris C.A. &mdash; Gestión Interna de Almacén
            </p>
        </section>

        <main class="flex flex-col justify-center items-center px-6 py-12 sm:px-10 bg-slate-50">
            <div class="w-full max-w-md">
                <div class="lg:hidden mb-8 text-center">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-700 border border-yellow-600 text-sm font-semibold tracking-wider text-white mb-3">
                        CK
                    </span>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Creaciones Keyris C.A.</h1>
                    <p class="mt-1 text-sm text-slate-500">Morón, Estado Carabobo &mdash; Control de Almacén</p>
                </div>

                <section class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-8">
                    <header class="mb-6">
                        <p class="text-xs uppercase tracking-widest text-indigo-700 font-semibold">Validación de Credenciales</p>
                        <h2 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Iniciar sesión</h2>
                        <p class="mt-1 text-sm text-slate-500">Ingrese sus credenciales asignadas para acceder al sistema.</p>
                    </header>

                    <?php if ($sesionCerrada && $flash === null): ?>
                        <div role="status" class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                            Sesión cerrada correctamente.
                        </div>
                    <?php endif; ?>

                    <?php if ($flash !== null): ?>
                        <?php
                        $clasesFlash = match ($flash['tipo']) {
                            'exito'  => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                            'alerta' => 'border-amber-200 bg-amber-50 text-amber-700',
                            default  => 'border-rose-200 bg-rose-50 text-rose-700',
                        };
                        ?>
                        <div role="alert" class="mb-5 rounded-lg border px-4 py-3 text-sm <?php echo e($clasesFlash); ?>">
                            <?php echo e($flash['mensaje']); ?>
                        </div>
                    <?php endif; ?>

                    <div id="alerta-cliente" role="alert" class="hidden mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"></div>

                    <form id="form-login" action="procesar_login.php" method="POST" novalidate class="space-y-5">
                        <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">

                        <div>
                            <label for="usuario_login" class="block text-sm font-medium text-slate-800 mb-1.5">
                                Usuario
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                </span>
                                <input
                                    type="text"
                                    id="usuario_login"
                                    name="usuario_login"
                                    value="<?php echo e($usuarioAnterior); ?>"
                                    autocomplete="username"
                                    maxlength="40"
                                    required
                                    placeholder="Ingrese su usuario"
                                    class="w-full rounded-lg border border-slate-300 bg-white pl-10 pr-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/20"
                                >
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="contrasena" class="block text-sm font-medium text-slate-800">
                                    Contraseña
                                </label>
                                <button
                                    type="button"
                                    id="btn-toggle-password"
                                    aria-pressed="false"
                                    class="text-xs font-medium text-indigo-700 hover:text-indigo-600 focus:outline-none"
                                >
                                    Mostrar
                                </button>
                            </div>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </span>
                                <input
                                    type="password"
                                    id="contrasena"
                                    name="contrasena"
                                    autocomplete="current-password"
                                    required
                                    placeholder="Ingrese su contraseña"
                                    class="w-full rounded-lg border border-slate-300 bg-white pl-10 pr-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/20"
                                >
                            </div>
                        </div>

                        <button
                            type="submit"
                            id="btn-submit-login"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-700 focus:ring-offset-2 transition-colors"
                        >
                            <span>Iniciar sesión</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </form>
                </section>

                <p class="mt-6 text-center text-xs text-slate-500">
                    Acceso exclusivo para personal autorizado. Las cuentas son gestionadas por el Administrador.
                </p>
            </div>
        </main>
    </div>
</body>
</html>
