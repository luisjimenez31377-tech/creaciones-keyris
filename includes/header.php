<?php
// Plantilla global de encabezado HTML5 y barra superior (Nivel 1.0 y modulos privados).
// No contiene consultas SQL; recibe variables de vista preparadas y escapa salidas con e().

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

$tituloPagina = $tituloPagina ?? 'Panel Principal';
$moduloActivo = $moduloActivo ?? 'dashboard';
$nombreUsuario = (string) ($_SESSION['nombre_completo'] ?? 'Usuario');
$rolUsuario = (string) ($_SESSION['rol'] ?? 'Almacenista');
$flash = $flash ?? getFlash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($tituloPagina); ?> — Creaciones Keyris C.A.</title>
    <?php $versionCss = @filemtime(__DIR__ . '/../assets/css/app.css') ?: 1; ?>
    <link rel="stylesheet" href="<?php echo e(BASE_URL . '/assets/css/app.css?v=' . $versionCss); ?>">
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="min-h-screen flex">
        <?php require __DIR__ . '/sidebar.php'; ?>

        <div id="backdrop-sidebar" class="hidden fixed inset-0 z-20 bg-slate-950/60 lg:hidden"></div>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-10 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        id="btn-menu-movil"
                        aria-label="Abrir menú lateral"
                        aria-expanded="false"
                        class="lg:hidden inline-flex items-center justify-center rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-700"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-yellow-600 font-semibold">Creaciones Keyris C.A.</p>
                        <h1 class="text-base sm:text-lg font-semibold text-slate-900 leading-tight"><?php echo e($tituloPagina); ?></h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="hidden sm:flex flex-col items-end">
                        <span class="text-sm font-medium text-slate-800"><?php echo e($nombreUsuario); ?></span>
                        <span class="inline-flex items-center rounded-full border border-indigo-200 bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700">
                            <?php echo e($rolUsuario); ?>
                        </span>
                    </div>

                    <a
                        href="<?php echo e(BASE_URL . '/modules/auth/logout.php'); ?>"
                        data-confirm="¿Desea cerrar su sesión actual en el sistema?"
                        data-confirm-titulo="Cerrar sesión"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-slate-700 hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-700"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        <span>Cerrar sesión</span>
                    </a>
                </div>
            </header>

            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6">
                <?php if ($flash !== null): ?>
                    <?php
                    $clasesFlash = match ($flash['tipo']) {
                        'exito'  => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                        'alerta' => 'border-amber-200 bg-amber-50 text-amber-700',
                        default  => 'border-rose-200 bg-rose-50 text-rose-700',
                    };
                    ?>
                    <div id="alerta-flash" role="alert" class="mb-6 flex items-center justify-between gap-4 rounded-xl border px-4 py-3 text-sm <?php echo e($clasesFlash); ?>">
                        <span><?php echo e($flash['mensaje']); ?></span>
                        <button
                            type="button"
                            id="btn-cerrar-flash"
                            aria-label="Cerrar notificación"
                            class="rounded-md p-1 opacity-75 hover:opacity-100 focus:outline-none"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                <?php endif; ?>
