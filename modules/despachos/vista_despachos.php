<?php
// Vista de registro de despachos de materiales al taller (CU-07).
// Composicion Split-View con validacion visual de saldo 3FN y listado reciente sin SQL ni POST.

declare(strict_types=1);

if (!defined('BASE_URL')) {
    header('Location: index.php');
    exit;
}

$materiales = isset($materiales) && is_array($materiales) ? $materiales : [];
$despachosRecientes = isset($despachosRecientes) && is_array($despachosRecientes) ? $despachosRecientes : [];
$csrfToken = $csrfToken ?? '';

require __DIR__ . '/../../includes/header.php';
?>
<section class="space-y-6">
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <section class="xl:col-span-2 bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-6">
            <header class="mb-5">
                <h2 class="text-base font-semibold text-slate-900">Registrar Despacho al Taller (CU-07)</h2>
                <p class="mt-1 text-xs text-slate-500">Valida en tiempo real la disponibilidad en 3FN para impedir saldos negativos</p>
            </header>

            <form action="procesar.php" method="POST" id="form-despacho" class="space-y-4" data-confirm="¿Confirma el despacho de este material al taller de confección?" data-confirm-titulo="Confirmar despacho">
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">

                <div>
                    <label for="id_material_despacho" class="block text-sm font-medium text-slate-800 mb-1">Material a despachar</label>
                    <select id="id_material_despacho" name="id_material" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-700 focus:outline-none">
                        <option value="">Seleccione un material...</option>
                        <?php foreach ($materiales as $mat): ?>
                            <option
                                value="<?php echo e((string) $mat['id_material']); ?>"
                                data-ubicacion="<?php echo e((string) $mat['codigo_ubicacion']); ?>"
                                data-unidad="<?php echo e((string) $mat['unidad_medida']); ?>"
                                data-saldo="<?php echo e(number_format((float) $mat['saldo_disponible'], 2, '.', '')); ?>"
                                data-minimo="<?php echo e(number_format((float) $mat['stock_minimo'], 2, '.', '')); ?>"
                            >
                                <?php echo e((string) $mat['codigo_material'] . ' — ' . (string) $mat['nombre'] . ' (Saldo: ' . number_format((float) $mat['saldo_disponible'], 2, ',', '.') . ' ' . (string) $mat['unidad_medida'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="cantidad_despacho" class="block text-sm font-medium text-slate-800 mb-1">Cantidad a despachar</label>
                        <input
                            type="number"
                            id="cantidad_despacho"
                            name="cantidad"
                            min="0.01"
                            step="0.01"
                            required
                            placeholder="0.00"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm tabular-nums focus:border-indigo-700 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="motivo_despacho" class="block text-sm font-medium text-slate-800 mb-1">Orden de confección / Destino</label>
                        <input
                            type="text"
                            id="motivo_despacho"
                            name="motivo_observacion"
                            maxlength="200"
                            required
                            placeholder="Ej. Orden #042 - Vestido de gala (Mesa Corte 1)"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-700 focus:outline-none"
                        >
                    </div>
                </div>

                <div id="alerta-saldo-despacho" role="alert" class="hidden rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    La cantidad solicitada supera el saldo disponible en depósito.
                </div>

                <div class="flex items-center justify-end pt-2">
                    <button
                        type="submit"
                        id="btn-registrar-despacho"
                        class="rounded-lg bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-600 transition-colors"
                    >
                        Confirmar Despacho
                    </button>
                </div>
            </form>
        </section>

        <aside class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 flex flex-col justify-between">
            <div class="space-y-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-yellow-600">Control de Salida</p>
                    <h3 class="mt-1 text-base font-semibold text-slate-900">Disponibilidad del Material</h3>
                    <p class="text-xs text-slate-500">Verifique estante y saldo antes de despachar</p>
                </div>

                <div class="space-y-3 pt-2">
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Estante / Ubicación</p>
                        <p id="despacho-ubicacion" class="mt-1 text-lg font-semibold text-slate-900">&mdash;</p>
                    </div>

                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Saldo Disponible Actual</p>
                        <p id="despacho-saldo" class="mt-1 text-2xl font-semibold text-indigo-700 tabular-nums">&mdash;</p>
                        <p class="mt-1 text-xs text-slate-500">Stock mínimo: <span id="despacho-minimo" class="font-medium tabular-nums">&mdash;</span></p>
                    </div>

                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                        <p class="text-xs uppercase tracking-wider text-blue-700 font-semibold">Saldo Tras Despacho</p>
                        <p id="despacho-proyectado" class="mt-1 text-xl font-semibold text-slate-900 tabular-nums">&mdash;</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Últimos Despachos al Taller</h2>
            <p class="text-xs text-slate-500">Últimas 20 salidas registradas en el Kardex</p>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3">Fecha</th>
                        <th class="px-6 py-3">Material</th>
                        <th class="px-6 py-3">Estante</th>
                        <th class="px-6 py-3 text-right">Cantidad</th>
                        <th class="px-6 py-3">Orden / Destino</th>
                        <th class="px-6 py-3">Despachado Por</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($despachosRecientes)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                No existen despachos registrados todavía.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($despachosRecientes as $desp): ?>
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-3.5 text-xs text-slate-600 tabular-nums whitespace-nowrap">
                                    <?php echo e(date('d/m/Y H:i', strtotime((string) $desp['fecha_hora']))); ?>
                                </td>
                                <td class="px-6 py-3.5">
                                    <p class="font-medium text-slate-900"><?php echo e((string) $desp['nombre_material']); ?></p>
                                    <p class="text-xs text-slate-500"><?php echo e((string) $desp['codigo_material']); ?></p>
                                </td>
                                <td class="px-6 py-3.5 text-xs font-medium text-indigo-700 whitespace-nowrap">
                                    <?php echo e((string) $desp['codigo_ubicacion']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-right font-semibold text-blue-700 tabular-nums whitespace-nowrap">
                                    <?php echo e(number_format((float) $desp['cantidad'], 2, ',', '.')); ?>
                                    <span class="text-xs font-normal text-slate-500"><?php echo e((string) $desp['unidad_medida']); ?></span>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-600">
                                    <?php echo e((string) $desp['motivo_observacion']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                                    <?php echo e((string) $desp['nombre_usuario']); ?>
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
