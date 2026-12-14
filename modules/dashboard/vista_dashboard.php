<?php
// Vista del Panel Principal (Nivel 1.0 del Arbol de Navegacion).
// Renderiza tarjetas KPI, ultimos movimientos del Kardex y accesos directos segun el rol.

declare(strict_types=1);

// Redirige al controlador si se intenta abrir la vista directamente sin pasar por index.php.
if (!defined('BASE_URL')) {
    header('Location: index.php');
    exit;
}

$totalMateriales = $totalMateriales ?? 0;
$totalAlertasStock = $totalAlertasStock ?? 0;
$resumenHerramientas = $resumenHerramientas ?? ['total' => 0, 'disponibles' => 0, 'asignadas' => 0];
$ultimosMovimientos = isset($ultimosMovimientos) && is_array($ultimosMovimientos) ? $ultimosMovimientos : [];

require __DIR__ . '/../../includes/header.php';
?>
<section class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Materiales</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900 tabular-nums"><?php echo e((string) $totalMateriales); ?></p>
            <p class="mt-1 text-xs text-slate-500">Insumos activos en catálogo</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Alertas Stock Mínimo</p>
            <p class="mt-2 text-3xl font-semibold tabular-nums <?php echo $totalAlertasStock > 0 ? 'text-amber-700' : 'text-emerald-700'; ?>">
                <?php echo e((string) $totalAlertasStock); ?>
            </p>
            <p class="mt-1 text-xs text-slate-500">Insumos por debajo del mínimo establecido</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Herramientas Disponibles</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-700 tabular-nums">
                <?php echo e((string) ($resumenHerramientas['disponibles'] ?? 0)); ?>
                <span class="text-sm font-normal text-slate-400">/ <?php echo e((string) ($resumenHerramientas['total'] ?? 0)); ?></span>
            </p>
            <p class="mt-1 text-xs text-slate-500">
                Asignadas al taller: <span class="font-medium text-blue-700 tabular-nums"><?php echo e((string) ($resumenHerramientas['asignadas'] ?? 0)); ?></span>
            </p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Movimientos Recientes</p>
            <p class="mt-2 text-3xl font-semibold text-indigo-700 tabular-nums"><?php echo e((string) count($ultimosMovimientos)); ?></p>
            <p class="mt-1 text-xs text-slate-500">Últimos registros en Kardex</p>
        </article>
    </div>

    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Últimos Movimientos de Inventario</h2>
                <p class="text-xs text-slate-500">Trazabilidad reciente de entradas, despachos y mermas</p>
            </div>
            <a
                href="<?php echo e(BASE_URL . '/modules/reportes/index.php'); ?>"
                class="text-xs font-semibold text-indigo-700 hover:text-indigo-600">
                Ver historial completo
            </a>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3">Fecha</th>
                        <th class="px-6 py-3">Material</th>
                        <th class="px-6 py-3">Tipo</th>
                        <th class="px-6 py-3 text-right">Cantidad</th>
                        <th class="px-6 py-3">Responsable</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($ultimosMovimientos)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                No existen movimientos registrados en el inventario.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ultimosMovimientos as $mov): ?>
                            <?php
                            $claseBadge = match ($mov['tipo_movimiento']) {
                                'Entrada'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Despacho' => 'bg-blue-50 text-blue-700 border-blue-200',
                                default    => 'bg-rose-50 text-rose-700 border-rose-200',
                            };
                            ?>
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-3.5 text-xs text-slate-600 whitespace-nowrap tabular-nums">
                                    <?php echo e(date('d/m/Y H:i', strtotime((string) $mov['fecha_hora']))); ?>
                                </td>
                                <td class="px-6 py-3.5">
                                    <p class="font-medium text-slate-900"><?php echo e((string) $mov['nombre_material']); ?></p>
                                    <p class="text-xs text-slate-500"><?php echo e((string) $mov['codigo_material']); ?></p>
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium <?php echo e($claseBadge); ?>">
                                        <?php echo e((string) $mov['tipo_movimiento']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right font-medium text-slate-900 whitespace-nowrap tabular-nums">
                                    <?php echo e(number_format((float) $mov['cantidad'], 2, ',', '.')); ?>
                                    <span class="text-xs font-normal text-slate-500"><?php echo e((string) $mov['unidad_medida']); ?></span>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                                    <?php echo e((string) $mov['usuario_nombre']); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</section>
<?php
require __DIR__ . '/../../includes/footer.php';
