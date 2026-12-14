<?php
// Vista de acceso y validacion de credenciales (Nivel 0.0 del Arbol de Navegacion).
// Renderiza el formulario HTML5 + Tailwind CSS sin consultas SQL ni logica de envio POST.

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
<body class="min-h-screen bg-stone-50 text-stone-900 flex flex-col justify-center items-center px-4 py-8">
    <main class="w-full max-w-md">
        <section class="bg-white border border-stone-200 rounded-lg shadow-sm overflow-hidden">
            <header class="bg-zinc-900 text-zinc-100 px-8 py-7 border-b-2 border-amber-700">
                <p class="text-xs uppercase tracking-widest text-amber-500 font-semibold">Alta Costura &middot; Control de Almacen</p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-white">Creaciones Keyris C.A.</h1>
                <p class="mt-1 text-sm text-zinc-400">Moron, Estado Carabobo &mdash; Acceso restringido por perfil</p>
            </header>

            <div class="px-8 py-7">
                <?php if ($sesionCerrada && $flash === null): ?>
                    <div role="status" class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        Sesion cerrada correctamente.
                    </div>
                <?php endif; ?>

                <?php if ($flash !== null): ?>
                    <?php
                    $clasesFlash = match ($flash['tipo']) {
                        'exito'  => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                        'alerta' => 'border-amber-200 bg-amber-50 text-amber-800',
                        default  => 'border-red-200 bg-red-50 text-red-700',
                    };
                    ?>
                    <div role="alert" class="mb-5 rounded-md border px-4 py-3 text-sm <?php echo e($clasesFlash); ?>">
                        <?php echo e($flash['mensaje']); ?>
                    </div>
                <?php endif; ?>

                <div id="alerta-cliente" role="alert" class="hidden mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"></div>

                <form id="form-login" action="procesar_login.php" method="POST" novalidate class="space-y-5">
                    <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">

                    <div>
                        <label for="usuario_login" class="block text-sm font-medium text-stone-800 mb-1.5">
                            Usuario
                        </label>
                        <input
                            type="text"
                            id="usuario_login"
                            name="usuario_login"
                            value="<?php echo e($usuarioAnterior); ?>"
                            autocomplete="username"
                            maxlength="40"
                            required
                            placeholder="Ingrese su usuario"
                            class="w-full rounded-md border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 placeholder-stone-400 focus:border-rose-900 focus:outline-none focus:ring-2 focus:ring-rose-900/20"
                        >
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="contrasena" class="block text-sm font-medium text-stone-800">
                                Contrasena
                            </label>
                            <button
                                type="button"
                                id="btn-toggle-password"
                                aria-pressed="false"
                                class="text-xs font-medium text-amber-700 hover:text-amber-800 focus:outline-none"
                            >
                                Mostrar
                            </button>
                        </div>
                        <input
                            type="password"
                            id="contrasena"
                            name="contrasena"
                            autocomplete="current-password"
                            required
                            placeholder="Ingrese su contrasena"
                            class="w-full rounded-md border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 placeholder-stone-400 focus:border-rose-900 focus:outline-none focus:ring-2 focus:ring-rose-900/20"
                        >
                    </div>

                    <button
                        type="submit"
                        id="btn-submit-login"
                        class="w-full rounded-md bg-rose-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-rose-800 focus:outline-none focus:ring-2 focus:ring-rose-900 focus:ring-offset-2 transition-colors"
                    >
                        Iniciar sesion
                    </button>
                </form>
            </div>
        </section>

        <footer class="mt-6 text-center text-xs text-stone-500">
            Sistema Automatizado de Gestion de Inventario de Almacen &mdash; Creaciones Keyris C.A.
        </footer>
    </main>
</body>
</html>
