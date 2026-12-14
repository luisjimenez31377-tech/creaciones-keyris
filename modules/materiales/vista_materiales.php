<?php
// Vista de gestion de materiales y ubicaciones fisicas (CU-02).
// Renderiza catalogo 3FN con saldo calculado en vivo y tabla de estantes sin SQL ni POST.

declare(strict_types=1);

if (!defined('BASE_URL')) {
    header('Location: index.php');
    exit;
}

$materiales = isset($materiales) && is_array($materiales) ? $materiales : [];
$ubicaciones = isset($ubicaciones) && is_array($ubicaciones) ? $ubicaciones : [];
$materialEditar = isset($materialEditar) && is_array($materialEditar) ? $materialEditar : null;
$ubicacionEditar = isset($ubicacionEditar) && is_array($ubicacionEditar) ? $ubicacionEditar : null;
$totalStockBajo = $totalStockBajo ?? 0;
$csrfToken = $csrfToken ?? '';

require __DIR__ . '/../../includes/header.php';
?>
<section class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Materiales en Catálogo</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900 tabular-nums"><?php echo e((string) count($materiales)); ?></p>
            <p class="mt-1 text-xs text-slate-500">Insumos textiles y de confección</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Estantes / Ubicaciones</p>
            <p class="mt-2 text-3xl font-semibold text-indigo-700 tabular-nums"><?php echo e((string) count($ubicaciones)); ?></p>
            <p class="mt-1 text-xs text-slate-500">Posiciones físicas en depósito</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Stock en Alerta (3FN)</p>
            <p class="mt-2 text-3xl font-semibold tabular-nums <?php echo $totalStockBajo > 0 ? 'text-amber-700' : 'text-emerald-700'; ?>">
                <?php echo e((string) $totalStockBajo); ?>
            </p>
            <p class="mt-1 text-xs text-slate-500">Saldo calculado en o bajo mínimo</p>
        </article>
    </div>

    <!-- Tabla principal de materiales (CU-02) -->
    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Catálogo de Materiales (CU-02)</h2>
                <p class="text-xs text-slate-500">Existencias calculadas dinámicamente en 3FN desde movimientos de inventario</p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <input
                    type="search"
                    placeholder="Buscar material o código..."
                    data-buscador-tabla="tbody-materiales"
                    class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/20"
                >
                <button
                    type="button"
                    data-modal-abrir="modal-crear-material"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600 transition-colors"
                >
                    Nuevo Material
                </button>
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
                        <th class="px-6 py-3 text-right">Saldo Disponible</th>
                        <th class="px-6 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbody-materiales" class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($materiales)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                No hay materiales registrados en el catálogo.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($materiales as $mat): ?>
                            <?php
                            $saldo = (float) $mat['saldo_disponible'];
                            $minimo = (float) $mat['stock_minimo'];
                            $claseSaldo = $saldo <= 0
                                ? 'bg-rose-50 text-rose-700 border-rose-200'
                                : ($saldo <= $minimo
                                    ? 'bg-amber-50 text-amber-700 border-amber-200'
                                    : 'bg-emerald-50 text-emerald-700 border-emerald-200');
                            ?>
                            <tr data-fila-buscable class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-3.5 font-medium text-indigo-700 whitespace-nowrap">
                                    <?php echo e((string) $mat['codigo_material']); ?>
                                </td>
                                <td class="px-6 py-3.5 font-medium text-slate-900">
                                    <?php echo e((string) $mat['nombre']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-slate-600">
                                    <span class="font-medium text-slate-800"><?php echo e((string) $mat['codigo_ubicacion']); ?></span>
                                    <span class="block text-xs text-slate-500"><?php echo e((string) $mat['ubicacion_descripcion']); ?></span>
                                </td>
                                <td class="px-6 py-3.5 text-slate-600 whitespace-nowrap">
                                    <?php echo e((string) $mat['unidad_medida']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-right text-slate-600 tabular-nums whitespace-nowrap">
                                    <?php echo e(number_format($minimo, 2, ',', '.')); ?>
                                </td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold tabular-nums <?php echo e($claseSaldo); ?>">
                                        <?php echo e(number_format($saldo, 2, ',', '.')); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                    <a
                                        href="<?php echo e(BASE_URL . '/modules/materiales/index.php?editar=' . (int) $mat['id_material']); ?>"
                                        class="rounded-lg border border-slate-200 px-3 py-1 text-xs font-medium text-slate-700 hover:border-indigo-700 hover:text-indigo-700 transition-colors"
                                    >
                                        Editar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tabla de ubicaciones fisicas del deposito -->
    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Ubicaciones Físicas del Depósito</h2>
                <p class="text-xs text-slate-500">Estantes disponibles para clasificar materiales y herramientas</p>
            </div>

            <button
                type="button"
                data-modal-abrir="modal-crear-ubicacion"
                class="inline-flex items-center justify-center rounded-lg border border-indigo-700 px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-50 transition-colors"
            >
                Nueva Ubicación
            </button>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3">Código</th>
                        <th class="px-6 py-3">Descripción</th>
                        <th class="px-6 py-3 text-right">Materiales Asignados</th>
                        <th class="px-6 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($ubicaciones)): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                                No existen ubicaciones registradas.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ubicaciones as $ubi): ?>
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-3.5 font-medium text-indigo-700 whitespace-nowrap">
                                    <?php echo e((string) $ubi['codigo_ubicacion']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-slate-800">
                                    <?php echo e((string) $ubi['descripcion']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-right text-slate-600 tabular-nums whitespace-nowrap">
                                    <?php echo e((string) $ubi['total_materiales']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                    <a
                                        href="<?php echo e(BASE_URL . '/modules/materiales/index.php?editar_ubicacion=' . (int) $ubi['id_ubicacion']); ?>"
                                        class="rounded-lg border border-slate-200 px-3 py-1 text-xs font-medium text-slate-700 hover:border-indigo-700 hover:text-indigo-700 transition-colors"
                                    >
                                        Editar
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

<!-- Modal creacion de material -->
<div id="modal-crear-material" class="hidden fixed inset-0 z-40 flex items-center justify-center bg-slate-950/60 p-4">
    <div class="w-full max-w-lg bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm overflow-hidden max-h-screen overflow-y-auto">
        <header class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-base font-semibold text-slate-900">Registrar Nuevo Material</h3>
            <button type="button" data-modal-cerrar="modal-crear-material" class="rounded-md p-1 text-slate-500 hover:text-slate-900">
                Cerrar
            </button>
        </header>

        <form action="procesar.php" method="POST" class="p-6 space-y-4" data-validar-catalogo>
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="accion" value="crear_material">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="mat_codigo" class="block text-sm font-medium text-slate-800 mb-1">Código de material</label>
                    <input type="text" id="mat_codigo" name="codigo_material" maxlength="25" required placeholder="TEL-004" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>
                <div>
                    <label for="mat_ubicacion" class="block text-sm font-medium text-slate-800 mb-1">Ubicación física</label>
                    <select id="mat_ubicacion" name="id_ubicacion" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                        <option value="">Seleccione estante...</option>
                        <?php foreach ($ubicaciones as $ubi): ?>
                            <option value="<?php echo e((string) $ubi['id_ubicacion']); ?>">
                                <?php echo e((string) $ubi['codigo_ubicacion'] . ' — ' . (string) $ubi['descripcion']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label for="mat_nombre" class="block text-sm font-medium text-slate-800 mb-1">Nombre del material</label>
                <input type="text" id="mat_nombre" name="nombre" maxlength="80" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="mat_unidad" class="block text-sm font-medium text-slate-800 mb-1">Unidad de medida</label>
                    <input type="text" id="mat_unidad" name="unidad_medida" maxlength="20" required placeholder="Metro / Cono / Unidad" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>
                <div>
                    <label for="mat_stock" class="block text-sm font-medium text-slate-800 mb-1">Stock mínimo</label>
                    <input type="number" id="mat_stock" name="stock_minimo" min="0" step="0.01" required value="10.00" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm tabular-nums focus:border-indigo-700 focus:outline-none">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" data-modal-cerrar="modal-crear-material" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    Cancelar
                </button>
                <button type="submit" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600">
                    Guardar Material
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal creacion de ubicacion -->
<div id="modal-crear-ubicacion" class="hidden fixed inset-0 z-40 flex items-center justify-center bg-slate-950/60 p-4">
    <div class="w-full max-w-md bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-base font-semibold text-slate-900">Registrar Nueva Ubicación</h3>
            <button type="button" data-modal-cerrar="modal-crear-ubicacion" class="rounded-md p-1 text-slate-500 hover:text-slate-900">
                Cerrar
            </button>
        </header>

        <form action="procesar.php" method="POST" class="p-6 space-y-4" data-validar-catalogo>
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="accion" value="crear_ubicacion">

            <div>
                <label for="ubi_codigo" class="block text-sm font-medium text-slate-800 mb-1">Código de ubicación</label>
                <input type="text" id="ubi_codigo" name="codigo_ubicacion" maxlength="20" required placeholder="EST-D1" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
            </div>

            <div>
                <label for="ubi_desc" class="block text-sm font-medium text-slate-800 mb-1">Descripción</label>
                <input type="text" id="ubi_desc" name="descripcion" maxlength="120" required placeholder="Estante D1 - Encajes y Pedrería" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" data-modal-cerrar="modal-crear-ubicacion" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    Cancelar
                </button>
                <button type="submit" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600">
                    Guardar Ubicación
                </button>
            </div>
        </form>
    </div>
</div>

<?php if ($materialEditar !== null): ?>
    <!-- Modal edicion de material -->
    <div id="modal-editar-material" data-modal-autoabrir="true" class="fixed inset-0 z-40 flex items-center justify-center bg-slate-950/60 p-4">
        <div class="w-full max-w-lg bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm overflow-hidden max-h-screen overflow-y-auto">
            <header class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-base font-semibold text-slate-900">Editar Material</h3>
                <a href="<?php echo e(BASE_URL . '/modules/materiales/index.php'); ?>" class="rounded-md p-1 text-slate-500 hover:text-slate-900">
                    Cerrar
                </a>
            </header>

            <form action="procesar.php" method="POST" class="p-6 space-y-4" data-validar-catalogo>
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                <input type="hidden" name="accion" value="editar_material">
                <input type="hidden" name="id_material" value="<?php echo e((string) $materialEditar['id_material']); ?>">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit_mat_codigo" class="block text-sm font-medium text-slate-800 mb-1">Código de material</label>
                        <input type="text" id="edit_mat_codigo" name="codigo_material" maxlength="25" required value="<?php echo e((string) $materialEditar['codigo_material']); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                    </div>
                    <div>
                        <label for="edit_mat_ubicacion" class="block text-sm font-medium text-slate-800 mb-1">Ubicación física</label>
                        <select id="edit_mat_ubicacion" name="id_ubicacion" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                            <?php foreach ($ubicaciones as $ubi): ?>
                                <?php $sel = ((int) $ubi['id_ubicacion'] === (int) $materialEditar['id_ubicacion']) ? 'selected' : ''; ?>
                                <option value="<?php echo e((string) $ubi['id_ubicacion']); ?>" <?php echo $sel; ?>>
                                    <?php echo e((string) $ubi['codigo_ubicacion'] . ' — ' . (string) $ubi['descripcion']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="edit_mat_nombre" class="block text-sm font-medium text-slate-800 mb-1">Nombre del material</label>
                    <input type="text" id="edit_mat_nombre" name="nombre" maxlength="80" required value="<?php echo e((string) $materialEditar['nombre']); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit_mat_unidad" class="block text-sm font-medium text-slate-800 mb-1">Unidad de medida</label>
                        <input type="text" id="edit_mat_unidad" name="unidad_medida" maxlength="20" required value="<?php echo e((string) $materialEditar['unidad_medida']); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                    </div>
                    <div>
                        <label for="edit_mat_stock" class="block text-sm font-medium text-slate-800 mb-1">Stock mínimo</label>
                        <input type="number" id="edit_mat_stock" name="stock_minimo" min="0" step="0.01" required value="<?php echo e((string) $materialEditar['stock_minimo']); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm tabular-nums focus:border-indigo-700 focus:outline-none">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="<?php echo e(BASE_URL . '/modules/materiales/index.php'); ?>" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        Cancelar
                    </a>
                    <button type="submit" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600">
                        Actualizar Material
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php if ($ubicacionEditar !== null): ?>
    <!-- Modal edicion de ubicacion -->
    <div id="modal-editar-ubicacion" data-modal-autoabrir="true" class="fixed inset-0 z-40 flex items-center justify-center bg-slate-950/60 p-4">
        <div class="w-full max-w-md bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm overflow-hidden">
            <header class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-base font-semibold text-slate-900">Editar Ubicación</h3>
                <a href="<?php echo e(BASE_URL . '/modules/materiales/index.php'); ?>" class="rounded-md p-1 text-slate-500 hover:text-slate-900">
                    Cerrar
                </a>
            </header>

            <form action="procesar.php" method="POST" class="p-6 space-y-4" data-validar-catalogo>
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                <input type="hidden" name="accion" value="editar_ubicacion">
                <input type="hidden" name="id_ubicacion" value="<?php echo e((string) $ubicacionEditar['id_ubicacion']); ?>">

                <div>
                    <label for="edit_ubi_codigo" class="block text-sm font-medium text-slate-800 mb-1">Código de ubicación</label>
                    <input type="text" id="edit_ubi_codigo" name="codigo_ubicacion" maxlength="20" required value="<?php echo e((string) $ubicacionEditar['codigo_ubicacion']); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>

                <div>
                    <label for="edit_ubi_desc" class="block text-sm font-medium text-slate-800 mb-1">Descripción</label>
                    <input type="text" id="edit_ubi_desc" name="descripcion" maxlength="120" required value="<?php echo e((string) $ubicacionEditar['descripcion']); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="<?php echo e(BASE_URL . '/modules/materiales/index.php'); ?>" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        Cancelar
                    </a>
                    <button type="submit" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600">
                        Actualizar Ubicación
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>
<?php
require __DIR__ . '/../../includes/footer.php';
