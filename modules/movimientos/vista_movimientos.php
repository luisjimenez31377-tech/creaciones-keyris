<?php
// Vista de registro de entradas y mermas de materiales (CU-06).
// Composicion Split-View con vista previa de saldo 3FN y listado reciente sin SQL ni POST.

declare(strict_types=1);

if (!defined('BASE_URL')) {
    header('Location: index.php');
    exit;
}

$materiales = isset($materiales) && is_array($materiales) ? $materiales : [];
$proveedores = isset($proveedores) && is_array($proveedores) ? $proveedores : [];
$movimientosRecientes = isset($movimientosRecientes) && is_array($movimientosRecientes) ? $movimientosRecientes : [];
$csrfToken = $csrfToken ?? '';

require __DIR__ . '/../../includes/header.php';
?>
<section class="space-y-6">
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <section class="xl:col-span-2 bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-6">
            <header class="mb-5">
                <h2 class="text-base font-semibold text-slate-900">Registrar Entrada o Merma (CU-06)</h2>
                <p class="mt-1 text-xs text-slate-500">El Kardex es inmutable: cada operación se audita en movimientos de inventario sin alterar registros previos</p>
            </header>

            <form action="procesar.php" method="POST" id="form-movimiento" class="space-y-4" data-confirmar-merma="true">
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tipo_movimiento" class="block text-sm font-medium text-slate-800 mb-1">Tipo de movimiento</label>
                        <select id="tipo_movimiento" name="tipo_movimiento" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-700 focus:outline-none">
                            <option value="Entrada">Entrada (Compra / Reposición)</option>
                            <option value="Merma">Merma (Pérdida / Deterioro)</option>
                        </select>
                    </div>

                    <div>
                        <label for="cantidad_movimiento" class="block text-sm font-medium text-slate-800 mb-1">Cantidad</label>
                        <input
                            type="number"
                            id="cantidad_movimiento"
                            name="cantidad"
                            min="0.01"
                            step="0.01"
                            required
                            placeholder="0.00"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm tabular-nums focus:border-indigo-700 focus:outline-none"
                        >
                    </div>
                </div>

                <div>
                    <label for="id_material_movimiento" class="block text-sm font-medium text-slate-800 mb-1">Material</label>
                    <select id="id_material_movimiento" name="id_material" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-700 focus:outline-none">
                        <option value="">Seleccione un material...</option>
                        <?php foreach ($materiales as $mat): ?>
                            <option
                                value="<?php echo e((string) $mat['id_material']); ?>"
                                data-ubicacion="<?php echo e((string) $mat['codigo_ubicacion']); ?>"
                                data-unidad="<?php echo e((string) $mat['unidad_medida']); ?>"
                                data-saldo="<?php echo e(number_format((float) $mat['saldo_disponible'], 2, '.', '')); ?>"
                                data-minimo="<?php echo e(number_format((float) $mat['stock_minimo'], 2, '.', '')); ?>"
                            >
                                <?php echo e((string) $mat['codigo_material'] . ' — ' . (string) $mat['nombre'] . ' (' . (string) $mat['unidad_medida'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="grupo-proveedor">
                    <label for="id_proveedor_movimiento" class="block text-sm font-medium text-slate-800 mb-1">Proveedor (obligatorio en Entradas)</label>
                    <select id="id_proveedor_movimiento" name="id_proveedor" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-700 focus:outline-none">
                        <option value="">Seleccione un proveedor...</option>
                        <?php foreach ($proveedores as $prov): ?>
                            <option value="<?php echo e((string) $prov['id_proveedor']); ?>">
                                <?php echo e((string) $prov['rif'] . ' — ' . (string) $prov['razon_social']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="motivo_observacion" class="block text-sm font-medium text-slate-800 mb-1">Motivo / Referencia de factura</label>
                    <input
                        type="text"
                        id="motivo_observacion"
                        name="motivo_observacion"
                        maxlength="200"
                        required
                        placeholder="Ej. Reposición Factura F-00320 o Corte dañado por humedad"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-700 focus:outline-none"
                    >
                </div>

                <div id="alerta-saldo-movimiento" role="alert" class="hidden rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    La merma ingresada supera el saldo disponible actual del material.
                </div>

                <div class="flex items-center justify-end pt-2">
                    <button
                        type="submit"
                        id="btn-registrar-movimiento"
                        class="rounded-lg bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-600 transition-colors"
                    >
                        Registrar Movimiento
                    </button>
                </div>
            </form>
        </section>

        <aside class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 flex flex-col justify-between">
            <div class="space-y-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-yellow-600">Vista Previa 3FN</p>
                    <h3 class="mt-1 text-base font-semibold text-slate-900">Estado del Material</h3>
                    <p class="text-xs text-slate-500">Se actualiza en vivo al seleccionar el insumo</p>
                </div>

                <div class="space-y-3 pt-2">
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Ubicación en Depósito</p>
                        <p id="preview-ubicacion" class="mt-1 text-lg font-semibold text-slate-900">&mdash;</p>
                    </div>

                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Saldo Disponible Actual</p>
                        <p id="preview-saldo" class="mt-1 text-2xl font-semibold text-indigo-700 tabular-nums">&mdash;</p>
                        <p class="mt-1 text-xs text-slate-500">Stock mínimo: <span id="preview-minimo" class="font-medium tabular-nums">&mdash;</span></p>
                    </div>

                    <div class="rounded-lg border border-indigo-200 bg-indigo-50 p-4">
                        <p class="text-xs uppercase tracking-wider text-indigo-700 font-semibold">Saldo Proyectado</p>
                        <p id="preview-proyectado" class="mt-1 text-xl font-semibold text-slate-900 tabular-nums">&mdash;</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Últimas Entradas y Mermas Registradas</h2>
            <p class="text-xs text-slate-500">Últimos 20 movimientos auditados en el Kardex</p>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3">Fecha</th>
                        <th class="px-6 py-3">Tipo</th>
                        <th class="px-6 py-3">Material</th>
                        <th class="px-6 py-3">Proveedor</th>
                        <th class="px-6 py-3 text-right">Cantidad</th>
                        <th class="px-6 py-3">Motivo / Observación</th>
                        <th class="px-6 py-3">Responsable</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($movimientosRecientes)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                No existen entradas o mermas registradas.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($movimientosRecientes as $mov): ?>
                            <?php
                            $esEntrada = ($mov['tipo_movimiento'] === 'Entrada');
                            $claseBadge = $esEntrada
                                ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                : 'bg-rose-50 text-rose-700 border-rose-200';
                            ?>
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-3.5 text-xs text-slate-600 tabular-nums whitespace-nowrap">
                                    <?php echo e(date('d/m/Y H:i', strtotime((string) $mov['fecha_hora']))); ?>
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium <?php echo e($claseBadge); ?>">
                                        <?php echo e((string) $mov['tipo_movimiento']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3.5">
                                    <p class="font-medium text-slate-900"><?php echo e((string) $mov['nombre_material']); ?></p>
                                    <p class="text-xs text-slate-500"><?php echo e((string) $mov['codigo_material']); ?></p>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-600">
                                    <?php echo e($mov['nombre_proveedor'] !== null ? (string) $mov['nombre_proveedor'] : 'N/A (Merma)'); ?>
                                </td>
                                <td class="px-6 py-3.5 text-right font-medium text-slate-900 tabular-nums whitespace-nowrap">
                                    <?php echo e(number_format((float) $mov['cantidad'], 2, ',', '.')); ?>
                                    <span class="text-xs font-normal text-slate-500"><?php echo e((string) $mov['unidad_medida']); ?></span>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-600">
                                    <?php echo e((string) $mov['motivo_observacion']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                                    <?php echo e((string) $mov['nombre_usuario']); ?>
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
