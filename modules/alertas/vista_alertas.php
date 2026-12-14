<?php
// Vista de alertas de stock minimo (CU-09).
// Muestra materiales criticos (Agotado vs Bajo Minimo), deficit de reposicion y enlace a CU-06.

declare(strict_types=1);

if (!defined('BASE_URL')) {
    header('Location: index.php');
    exit;
}

$alertas = isset($alertas) && is_array($alertas) ? $alertas : [];
$totalAgotados = $totalAgotados ?? 0;
$totalBajoMinimo = $totalBajoMinimo ?? 0;

require __DIR__ . '/../../includes/header.php';
?>
<section class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Alertas Activas</p>
            <p class="mt-2 text-3xl font-semibold tabular-nums <?php echo count($alertas) > 0 ? 'text-amber-700' : 'text-emerald-700'; ?>">
                <?php echo e((string) count($alertas)); ?>
            </p>
            <p class="mt-1 text-xs text-slate-500">Insumos en o por debajo del mínimo</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Crítico: Agotados</p>
            <p class="mt-2 text-3xl font-semibold text-rose-700 tabular-nums"><?php echo e((string) $totalAgotados); ?></p>
            <p class="mt-1 text-xs text-slate-500">Existencia igual a cero</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Preventivo: Bajo Mínimo</p>
            <p class="mt-2 text-3xl font-semibold text-amber-700 tabular-nums"><?php echo e((string) $totalBajoMinimo); ?></p>
            <p class="mt-1 text-xs text-slate-500">Requieren compra o reposición</p>
        </article>
    </div>

    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Listado de Materiales en Umbral Crítico (CU-09)</h2>
                <p class="text-xs text-slate-500">Calculado en tiempo real desde movimientos de inventario (3FN)</p>
            </div>
            <a
                href="<?php echo e(BASE_URL . '/modules/movimientos/index.php'); ?>"
                class="inline-flex items-center justify-center rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600 transition-colors"
            >
                Registrar Entrada (CU-06)
            </a>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3">Criticidad</th>
                        <th class="px-6 py-3">Material</th>
                        <th class="px-6 py-3">Estante Físico</th>
                        <th class="px-6 py-3 text-right">Saldo Actual</th>
                        <th class="px-6 py-3 text-right">Stock Mínimo</th>
                        <th class="px-6 py-3 text-right">Déficit</th>
                        <th class="px-6 py-3 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($alertas)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-emerald-700 font-medium">
                                Estado normal: todos los materiales se encuentran por encima de su stock mínimo.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($alertas as $alerta): ?>
                            <?php
                            $esAgotado = ($alerta['criticidad'] === 'Agotado');
                            $claseBadge = $esAgotado
                                ? 'bg-rose-50 text-rose-700 border-rose-200'
                                : 'bg-amber-50 text-amber-700 border-amber-200';
                            ?>
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium <?php echo e($claseBadge); ?>">
                                        <?php echo e((string) $alerta['criticidad']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3.5">
                                    <p class="font-medium text-slate-900"><?php echo e((string) $alerta['nombre']); ?></p>
                                    <p class="text-xs text-slate-500"><?php echo e((string) $alerta['codigo_material']); ?></p>
                                </td>
                                <td class="px-6 py-3.5 text-slate-600">
                                    <span class="font-medium text-indigo-700"><?php echo e((string) $alerta['codigo_ubicacion']); ?></span>
                                    <span class="block text-xs text-slate-500"><?php echo e((string) $alerta['ubicacion_descripcion']); ?></span>
                                </td>
                                <td class="px-6 py-3.5 text-right font-semibold tabular-nums whitespace-nowrap <?php echo $esAgotado ? 'text-rose-700' : 'text-amber-700'; ?>">
                                    <?php echo e(number_format((float) $alerta['saldo_disponible'], 2, ',', '.')); ?>
                                    <span class="text-xs font-normal text-slate-500"><?php echo e((string) $alerta['unidad_medida']); ?></span>
                                </td>
                                <td class="px-6 py-3.5 text-right text-slate-600 tabular-nums whitespace-nowrap">
                                    <?php echo e(number_format((float) $alerta['stock_minimo'], 2, ',', '.')); ?>
                                </td>
                                <td class="px-6 py-3.5 text-right font-semibold text-rose-700 tabular-nums whitespace-nowrap">
                                    <?php echo e(number_format((float) $alerta['deficit'], 2, ',', '.')); ?>
                                    <span class="text-xs font-normal text-slate-500"><?php echo e((string) $alerta['unidad_medida']); ?></span>
                                </td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                    <a
                                        href="<?php echo e(BASE_URL . '/modules/movimientos/index.php'); ?>"
                                        class="rounded-lg border border-indigo-700 px-3 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-50 transition-colors"
                                    >
                                        Reponer
                                    </a>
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
