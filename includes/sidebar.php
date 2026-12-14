<?php
// Plantilla de barra lateral de navegacion dinamica segun el rol activo (Arbol de Navegacion).
// Renderiza unicamente las opciones autorizadas para Administrador o Almacenista sin consultas SQL.

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

$rolActual = (string) ($_SESSION['rol'] ?? '');
$esAdmin = ($rolActual === 'Administrador');
$moduloActivo = $moduloActivo ?? 'dashboard';

// Define las secciones y enlaces oficiales alineados con ARQUITECTURA_Y_REGLAS.md.
$seccionesMenu = [
    [
        'titulo' => 'General',
        'items'  => [
            ['clave' => 'dashboard', 'texto' => 'Panel Principal', 'ruta' => '/modules/dashboard/index.php', 'soloAdmin' => false],
        ],
    ],
    [
        'titulo' => 'Seguridad y Maestros',
        'items'  => [
            ['clave' => 'usuarios',     'texto' => 'Usuarios y Roles',        'ruta' => '/modules/usuarios/index.php',     'soloAdmin' => true],
            ['clave' => 'materiales',   'texto' => 'Materiales y Estantes',   'ruta' => '/modules/materiales/index.php',   'soloAdmin' => true],
            ['clave' => 'herramientas', 'texto' => 'Catálogo de Herramientas', 'ruta' => '/modules/herramientas/index.php', 'soloAdmin' => true],
            ['clave' => 'proveedores',  'texto' => 'Proveedores',             'ruta' => '/modules/proveedores/index.php',  'soloAdmin' => true],
        ],
    ],
    [
        'titulo' => 'Control de Inventario',
        'items'  => [
            ['clave' => 'existencias',  'texto' => 'Existencias en Depósito', 'ruta' => '/modules/existencias/index.php',  'soloAdmin' => false],
            ['clave' => 'movimientos',  'texto' => 'Entradas y Mermas',       'ruta' => '/modules/movimientos/index.php',  'soloAdmin' => false],
            ['clave' => 'despachos',    'texto' => 'Despachos al Taller',     'ruta' => '/modules/despachos/index.php',    'soloAdmin' => false],
            ['clave' => 'asignaciones', 'texto' => 'Préstamo Herramientas',   'ruta' => '/modules/asignaciones/index.php', 'soloAdmin' => false],
        ],
    ],
    [
        'titulo' => 'Alertas y Mantenimiento',
        'items'  => [
            ['clave' => 'alertas',   'texto' => 'Alertas Stock Mínimo', 'ruta' => '/modules/alertas/index.php',   'soloAdmin' => false],
            ['clave' => 'reportes',  'texto' => 'Reportes e Historial', 'ruta' => '/modules/reportes/index.php',  'soloAdmin' => false],
            ['clave' => 'respaldos', 'texto' => 'Respaldos de BD',      'ruta' => '/modules/respaldos/index.php', 'soloAdmin' => true],
        ],
    ],
];
?>
<aside
    id="sidebar-principal"
    class="fixed inset-y-0 left-0 z-30 w-64 -translate-x-full lg:translate-x-0 lg:static lg:inset-auto bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 text-slate-100 flex flex-col border-r border-slate-800 transition-transform duration-200"
>
    <div class="h-16 px-6 flex items-center justify-between border-b border-slate-800">
        <a href="<?php echo e(BASE_URL . '/modules/dashboard/index.php'); ?>" class="flex items-center gap-2.5 focus:outline-none">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-700 border border-yellow-600 text-xs font-semibold tracking-wider text-white">
                CK
            </span>
            <span class="flex flex-col">
                <span class="text-sm font-semibold tracking-tight text-white">Creaciones Keyris</span>
                <span class="text-xs text-yellow-400">Atelier &middot; Almacén</span>
            </span>
        </a>
    </div>

    <nav aria-label="Menú principal" class="flex-1 overflow-y-auto px-3 py-5 space-y-6">
        <?php foreach ($seccionesMenu as $seccion): ?>
            <?php
            $itemsVisibles = array_filter(
                $seccion['items'],
                static fn(array $item): bool => !$item['soloAdmin'] || $esAdmin
            );
            if (empty($itemsVisibles)) {
                continue;
            }
            ?>
            <div>
                <p class="px-3 mb-2 text-xs font-semibold uppercase tracking-widest text-slate-400">
                    <?php echo e($seccion['titulo']); ?>
                </p>
                <ul class="space-y-1">
                    <?php foreach ($itemsVisibles as $item): ?>
                        <?php
                        $esActivo = ($moduloActivo === $item['clave']);
                        $clasesEnlace = $esActivo
                            ? 'bg-indigo-700 text-white border-l-2 border-yellow-400 shadow-sm'
                            : 'text-slate-300 hover:bg-slate-800/80 hover:text-white';
                        ?>
                        <li>
                            <a
                                href="<?php echo e(BASE_URL . $item['ruta']); ?>"
                                class="flex items-center rounded-lg px-3 py-2 text-sm font-medium transition-colors <?php echo e($clasesEnlace); ?>"
                            >
                                <?php echo e($item['texto']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </nav>

    <div class="px-5 py-4 border-t border-slate-800 text-xs text-slate-400">
        <p class="font-medium text-slate-300">Morón, Edo. Carabobo</p>
        <p class="mt-0.5">Inventario 3FN &middot; PHP 8</p>
    </div>
</aside>
