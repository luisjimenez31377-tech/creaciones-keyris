<?php
// Vista de reportes de inventario y movimientos del Kardex (CU-10).
// Incluye membrete imprimible (@media print), filtros combinables y enlace de exportacion CSV.

declare(strict_types=1);

if (!defined('BASE_URL')) {
    header('Location: index.php');
    exit;
}

$movimientos = isset($movimientos) && is_array($movimientos) ? $movimientos : [];
$inventarioGeneral = isset($inventarioGeneral) && is_array($inventarioGeneral) ? $inventarioGeneral : [];
$listaMateriales = isset($listaMateriales) && is_array($listaMateriales) ? $listaMateriales : [];
$listaUsuarios = isset($listaUsuarios) && is_array($listaUsuarios) ? $listaUsuarios : [];
$filtros = isset($filtros) && is_array($filtros) ? $filtros : ['desde' => '', 'hasta' => '', 'tipo' => '', 'id_material' => 0, 'id_usuario' => 0];
$totalEntradas = $totalEntradas ?? 0.0;
$totalDespachos = $totalDespachos ?? 0.0;
$totalMermas = $totalMermas ?? 0.0;
$queryCsv = $queryCsv ?? '';

require __DIR__ . '/../../includes/header.php';
?>
<section class="space-y-6">
    <!-- Membrete institucional visible al imprimir o guardar como PDF -->
    <div class="hidden print-only border-b border-slate-300 pb-4 mb-4">
        <h1 class="text-xl font-semibold text-slate-900">Creaciones Keyris C.A. — Reporte de Inventario y Movimientos</h1>
        <p class="text-xs text-slate-600">
            Morón, Estado Carabobo &middot; Emitido el <?php echo e(date('d/m/Y H:i')); ?> por <?php echo e((string) ($_SESSION['nombre_completo'] ?? '')); ?>
        </p>
    </div>

    <!-- Panel de filtros combinables (oculto al imprimir) -->
    <section class="no-print bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-6">
        <header class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Filtros de Consulta del Kardex (CU-10)</h2>
                <p class="text-xs text-slate-500">Combine rango de fechas, tipo de movimiento, material y responsable</p>
            </div>
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    id="btn-imprimir-reporte"
                    class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition-colors">
                    Imprimir / PDF
                </button>
                <a
                    href="<?php echo e(BASE_URL . '/modules/reportes/exportar_csv.php' . ($queryCsv !== '' ? '?' . $queryCsv : '')); ?>"
                    class="rounded-lg bg-indigo-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-600 transition-colors">
                    Exportar CSV
                </a>
            </div>
        </header>

        <form id="form-filtros-reporte" action="index.php" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label for="filtro_desde" class="block text-xs font-medium text-slate-700 mb-1">Desde</label>
                <input type="date" id="filtro_desde" name="desde" value="<?php echo e((string) $filtros['desde']); ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-700 focus:outline-none">
            </div>

            <div>
                <label for="filtro_hasta" class="block text-xs font-medium text-slate-700 mb-1">Hasta</label>
                <input type="date" id="filtro_hasta" name="hasta" value="<?php echo e((string) $filtros['hasta']); ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-700 focus:outline-none">
            </div>

            <div>
                <label for="filtro_tipo" class="block text-xs font-medium text-slate-700 mb-1">Tipo de movimiento</label>
                <select id="filtro_tipo" name="tipo" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                    <option value="">Todos los tipos</option>
                    <?php foreach (['Entrada', 'Despacho', 'Merma'] as $opTipo): ?>
                        <option value="<?php echo e($opTipo); ?>" <?php echo ($filtros['tipo'] === $opTipo) ? 'selected' : ''; ?>>
                            <?php echo e($opTipo); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="filtro_material" class="block text-xs font-medium text-slate-700 mb-1">Material</label>
                <select id="filtro_material" name="id_material" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                    <option value="">Todos los materiales</option>
                    <?php foreach ($listaMateriales as $mat): ?>
                        <?php $selMat = ((int) $mat['id_material'] === (int) $filtros['id_material']) ? 'selected' : ''; ?>
                        <option value="<?php echo e((string) $mat['id_material']); ?>" <?php echo $selMat; ?>>
                            <?php echo e((string) $mat['codigo_material'] . ' — ' . (string) $mat['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="filtro_usuario" class="block text-xs font-medium text-slate-700 mb-1">Responsable</label>
                <select id="filtro_usuario" name="id_usuario" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                    <option value="">Todos los usuarios</option>
                    <?php foreach ($listaUsuarios as $usr): ?>
                        <?php $selUsr = ((int) $usr['id_usuario'] === (int) $filtros['id_usuario']) ? 'selected' : ''; ?>
                        <option value="<?php echo e((string) $usr['id_usuario']); ?>" <?php echo $selUsr; ?>>
                            <?php echo e((string) $usr['nombre_completo']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600 transition-colors">
                    Aplicar Filtros
                </button>
                <button type="button" id="btn-limpiar-filtros" data-url-base="<?php echo e(BASE_URL . '/modules/reportes/index.php'); ?>" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 transition-colors">
                    Limpiar
                </button>
            </div>
        </form>
    </section>

    <!-- Totales acumulados del periodo -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Registros Encontrados</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900 tabular-nums"><?php echo e((string) count($movimientos)); ?></p>
            <p class="mt-1 text-xs text-slate-500">Movimientos según filtro aplicado</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Entradas (Unidades)</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-700 tabular-nums"><?php echo e(number_format((float) $totalEntradas, 2, ',', '.')); ?></p>
            <p class="mt-1 text-xs text-slate-500">Total acumulado de ingresos</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Despachos (Unidades)</p>
            <p class="mt-2 text-3xl font-semibold text-blue-700 tabular-nums"><?php echo e(number_format((float) $totalDespachos, 2, ',', '.')); ?></p>
            <p class="mt-1 text-xs text-slate-500">Total enviado al taller</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Mermas (Unidades)</p>
            <p class="mt-2 text-3xl font-semibold text-rose-700 tabular-nums"><?php echo e(number_format((float) $totalMermas, 2, ',', '.')); ?></p>
            <p class="mt-1 text-xs text-slate-500">Total de pérdidas registradas</p>
        </article>
    </div>

    <!-- Historial detallado de movimientos -->
    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Historial de Movimientos del Kardex</h2>
            <p class="text-xs text-slate-500">Detalle auditable de entradas, despachos y mermas</p>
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
                    <?php if (empty($movimientos)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                No se encontraron movimientos para los criterios seleccionados.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($movimientos as $mov): ?>
                            <?php
                            $claseBadge = match ($mov['tipo_movimiento']) {
                                'Entrada'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Despacho' => 'bg-blue-50 text-blue-700 border-blue-200',
                                default    => 'bg-rose-50 text-rose-700 border-rose-200',
                            };
                            ?>
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-3 text-xs text-slate-600 tabular-nums whitespace-nowrap">
                                    <?php echo e(date('d/m/Y H:i', strtotime((string) $mov['fecha_hora']))); ?>
                                </td>
                                <td class="px-6 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium <?php echo e($claseBadge); ?>">
                                        <?php echo e((string) $mov['tipo_movimiento']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3">
                                    <p class="font-medium text-slate-900"><?php echo e((string) $mov['nombre_material']); ?></p>
                                    <p class="text-xs text-slate-500"><?php echo e((string) $mov['codigo_material'] . ' · ' . (string) $mov['codigo_ubicacion']); ?></p>
                                </td>
                                <td class="px-6 py-3 text-xs text-slate-600">
                                    <?php echo e($mov['nombre_proveedor'] !== null ? (string) $mov['nombre_proveedor'] : 'N/A'); ?>
                                </td>
                                <td class="px-6 py-3 text-right font-medium text-slate-900 tabular-nums whitespace-nowrap">
                                    <?php echo e(number_format((float) $mov['cantidad'], 2, ',', '.')); ?>
                                    <span class="text-xs font-normal text-slate-500"><?php echo e((string) $mov['unidad_medida']); ?></span>
                                </td>
                                <td class="px-6 py-3 text-xs text-slate-600">
                                    <?php echo e((string) $mov['motivo_observacion']); ?>
                                </td>
                                <td class="px-6 py-3 text-xs text-slate-600 whitespace-nowrap">
                                    <?php echo e((string) $mov['nombre_usuario']); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Resumen de inventario general en 3FN -->
    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Resumen General de Inventario Actual </h2>
            <p class="text-xs text-slate-500">Saldos vigentes al cierre de la consulta</p>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3">Código</th>
                        <th class="px-6 py-3">Material</th>
                        <th class="px-6 py-3">Ubicación</th>
                        <th class="px-6 py-3 text-right">Stock Mínimo</th>
                        <th class="px-6 py-3 text-right">Saldo Disponible</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php foreach ($inventarioGeneral as $inv): ?>
                        <tr>
                            <td class="px-6 py-3 font-medium text-indigo-700 whitespace-nowrap"><?php echo e((string) $inv['codigo_material']); ?></td>
                            <td class="px-6 py-3 text-slate-900"><?php echo e((string) $inv['nombre']); ?></td>
                            <td class="px-6 py-3 text-xs text-slate-600 whitespace-nowrap"><?php echo e((string) $inv['codigo_ubicacion']); ?></td>
                            <td class="px-6 py-3 text-right text-slate-600 tabular-nums whitespace-nowrap">
                                <?php echo e(number_format((float) $inv['stock_minimo'], 2, ',', '.')); ?>
                            </td>
                            <td class="px-6 py-3 text-right font-semibold text-slate-900 tabular-nums whitespace-nowrap">
                                <?php echo e(number_format((float) $inv['saldo_disponible'], 2, ',', '.')); ?>
                                <span class="text-xs font-normal text-slate-500"><?php echo e((string) $inv['unidad_medida']); ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</section>
<?php
require __DIR__ . '/../../includes/footer.php';
