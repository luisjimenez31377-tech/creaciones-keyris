<?php
// Vista consolidada de existencias y ubicacion fisica en deposito (CU-05).
// Renderiza KPIs, filtros por ubicacion/estado y tabla 3FN sin consultas SQL ni logica POST.

declare(strict_types=1);

if (!defined('BASE_URL')) {
    header('Location: index.php');
    exit;
}

$existencias = isset($existencias) && is_array($existencias) ? $existencias : [];
$ubicaciones = isset($ubicaciones) && is_array($ubicaciones) ? $ubicaciones : [];
$totalOptimos = $totalOptimos ?? 0;
$totalBajoMinimo = $totalBajoMinimo ?? 0;
$totalAgotados = $totalAgotados ?? 0;

require __DIR__ . '/../../includes/header.php';
?>
<section class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Materiales</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900 tabular-nums"><?php echo e((string) count($existencias)); ?></p>
            <p class="mt-1 text-xs text-slate-500">Insumos registrados en almacén</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Stock Óptimo</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-700 tabular-nums"><?php echo e((string) $totalOptimos); ?></p>
            <p class="mt-1 text-xs text-slate-500">Por encima del umbral mínimo</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Bajo Mínimo</p>
            <p class="mt-2 text-3xl font-semibold text-amber-700 tabular-nums"><?php echo e((string) $totalBajoMinimo); ?></p>
            <p class="mt-1 text-xs text-slate-500">Requieren reposición próxima</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Agotados</p>
            <p class="mt-2 text-3xl font-semibold text-rose-700 tabular-nums"><?php echo e((string) $totalAgotados); ?></p>
            <p class="mt-1 text-xs text-slate-500">Sin existencia disponible</p>
        </article>
    </div>

    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Consulta de Existencias y Ubicación (CU-05)</h2>
                <p class="text-xs text-slate-500">Saldos calculados en tiempo real desde el historial inmutable de movimientos</p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <input
                    type="search"
                    placeholder="Buscar por código o nombre..."
                    data-filtro-texto="tbody-existencias"
                    class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/20"
                >
                <select
                    data-filtro-ubicacion="tbody-existencias"
                    aria-label="Filtrar por ubicación"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-indigo-700 focus:outline-none"
                >
                    <option value="">Todas las ubicaciones</option>
                    <?php foreach ($ubicaciones as $ubi): ?>
                        <option value="<?php echo e((string) $ubi['codigo_ubicacion']); ?>">
                            <?php echo e((string) $ubi['codigo_ubicacion']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <select
                    data-filtro-estado="tbody-existencias"
                    aria-label="Filtrar por estado"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-indigo-700 focus:outline-none"
                >
                    <option value="">Todos los estados</option>
                    <option value="Óptimo">Óptimo</option>
                    <option value="Bajo Mínimo">Bajo Mínimo</option>
                    <option value="Agotado">Agotado</option>
                </select>
            </div>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3">Código</th>
                        <th class="px-6 py-3">Material</th>
                        <th class="px-6 py-3">Ubicación Física</th>
                        <th class="px-6 py-3">Unidad</th>
                        <th class="px-6 py-3 text-right">Stock Mínimo</th>
                        <th class="px-6 py-3 text-right">Saldo Actual</th>
                        <th class="px-6 py-3">Estado</th>
                    </tr>
                </thead>
                <tbody id="tbody-existencias" class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($existencias)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                No hay materiales registrados en el depósito.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($existencias as $item): ?>
                            <?php
                            $estado = (string) $item['estado_stock'];
                            $claseBadge = match ($estado) {
                                'Óptimo'      => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Bajo Mínimo' => 'bg-amber-50 text-amber-700 border-amber-200',
                                default       => 'bg-rose-50 text-rose-700 border-rose-200',
                            };
                            ?>
                            <tr
                                data-fila-filtrable
                                data-ubicacion="<?php echo e((string) $item['codigo_ubicacion']); ?>"
                                data-estado="<?php echo e($estado); ?>"
                                class="hover:bg-slate-50/80 transition-colors"
                            >
                                <td class="px-6 py-3.5 font-medium text-indigo-700 whitespace-nowrap">
                                    <?php echo e((string) $item['codigo_material']); ?>
                                </td>
                                <td class="px-6 py-3.5 font-medium text-slate-900">
                                    <?php echo e((string) $item['nombre']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-slate-600">
                                    <span class="font-medium text-slate-800"><?php echo e((string) $item['codigo_ubicacion']); ?></span>
                                    <span class="block text-xs text-slate-500"><?php echo e((string) $item['ubicacion_descripcion']); ?></span>
                                </td>
                                <td class="px-6 py-3.5 text-slate-600 whitespace-nowrap">
                                    <?php echo e((string) $item['unidad_medida']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-right text-slate-600 tabular-nums whitespace-nowrap">
                                    <?php echo e(number_format((float) $item['stock_minimo'], 2, ',', '.')); ?>
                                </td>
                                <td class="px-6 py-3.5 text-right font-semibold text-slate-900 tabular-nums whitespace-nowrap">
                                    <?php echo e(number_format((float) $item['saldo_disponible'], 2, ',', '.')); ?>
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium <?php echo e($claseBadge); ?>">
                                        <?php echo e($estado); ?>
                                    </span>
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
