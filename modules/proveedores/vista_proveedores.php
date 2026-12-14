<?php
// Vista de gestion de proveedores (CU-04).
// Renderiza directorio, buscador instantaneo y modales de registro/edicion sin SQL ni POST.

declare(strict_types=1);

if (!defined('BASE_URL')) {
    header('Location: index.php');
    exit;
}

$proveedores = isset($proveedores) && is_array($proveedores) ? $proveedores : [];
$proveedorEditar = isset($proveedorEditar) && is_array($proveedorEditar) ? $proveedorEditar : null;
$csrfToken = $csrfToken ?? '';

require __DIR__ . '/../../includes/header.php';
?>
<section class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Proveedores Registrados</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900 tabular-nums"><?php echo e((string) count($proveedores)); ?></p>
            <p class="mt-1 text-xs text-slate-500">Directorio activo para entradas de inventario</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Validación Fiscal</p>
            <p class="mt-2 text-lg font-semibold text-indigo-700">RIF Venezolano (J-, V-, G-, E-)</p>
            <p class="mt-1 text-xs text-slate-500">Unicidad garantizada por RIF y correo</p>
        </article>
    </div>

    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Directorio de Proveedores (CU-04)</h2>
                <p class="text-xs text-slate-500">Suplidores textiles y de mercería vinculados a entradas de almacén</p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <input
                    type="search"
                    placeholder="Buscar por RIF o razón social..."
                    data-buscador-tabla="tbody-proveedores"
                    class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/20"
                >
                <button
                    type="button"
                    data-modal-abrir="modal-crear-proveedor"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-700"
                >
                    Nuevo Proveedor
                </button>
            </div>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3">RIF</th>
                        <th class="px-6 py-3">Razón Social</th>
                        <th class="px-6 py-3">Teléfono</th>
                        <th class="px-6 py-3">Correo</th>
                        <th class="px-6 py-3">Dirección</th>
                        <th class="px-6 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbody-proveedores" class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($proveedores)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                No existen proveedores registrados.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($proveedores as $prov): ?>
                            <tr data-fila-buscable class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-3.5 font-medium text-indigo-700 tabular-nums whitespace-nowrap">
                                    <?php echo e((string) $prov['rif']); ?>
                                </td>
                                <td class="px-6 py-3.5 font-medium text-slate-900">
                                    <?php echo e((string) $prov['razon_social']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-slate-600 tabular-nums whitespace-nowrap">
                                    <?php echo e((string) $prov['telefono']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-slate-600">
                                    <?php echo e((string) ($prov['correo'] ?? 'No registrado')); ?>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-600">
                                    <?php echo e((string) $prov['direccion']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                    <a
                                        href="<?php echo e(BASE_URL . '/modules/proveedores/index.php?editar=' . (int) $prov['id_proveedor']); ?>"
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

<!-- Modal de creacion de proveedor -->
<div id="modal-crear-proveedor" class="hidden fixed inset-0 z-40 flex items-center justify-center bg-slate-950/60 p-4">
    <div class="w-full max-w-lg bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm overflow-hidden max-h-screen overflow-y-auto">
        <header class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-base font-semibold text-slate-900">Registrar Nuevo Proveedor</h3>
            <button type="button" data-modal-cerrar="modal-crear-proveedor" class="rounded-md p-1 text-slate-500 hover:text-slate-900">
                Cerrar
            </button>
        </header>

        <form action="procesar.php" method="POST" class="p-6 space-y-4" data-validar-catalogo>
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="accion" value="crear">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="crear_rif" class="block text-sm font-medium text-slate-800 mb-1">RIF</label>
                    <input type="text" id="crear_rif" name="rif" maxlength="20" required placeholder="J-40512890-1" data-formato="rif" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>
                <div>
                    <label for="crear_telefono" class="block text-sm font-medium text-slate-800 mb-1">Teléfono</label>
                    <input type="text" id="crear_telefono" name="telefono" maxlength="20" required placeholder="0241-8574120" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="crear_razon" class="block text-sm font-medium text-slate-800 mb-1">Razón social</label>
                <input type="text" id="crear_razon" name="razon_social" maxlength="100" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
            </div>

            <div>
                <label for="crear_correo" class="block text-sm font-medium text-slate-800 mb-1">Correo electrónico (opcional)</label>
                <input type="email" id="crear_correo" name="correo" maxlength="80" placeholder="ventas@proveedor.com.ve" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
            </div>

            <div>
                <label for="crear_direccion" class="block text-sm font-medium text-slate-800 mb-1">Dirección fiscal</label>
                <input type="text" id="crear_direccion" name="direccion" maxlength="150" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" data-modal-cerrar="modal-crear-proveedor" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    Cancelar
                </button>
                <button type="submit" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600">
                    Guardar Proveedor
                </button>
            </div>
        </form>
    </div>
</div>

<?php if ($proveedorEditar !== null): ?>
    <!-- Modal de edicion de proveedor -->
    <div id="modal-editar-proveedor" data-modal-autoabrir="true" class="fixed inset-0 z-40 flex items-center justify-center bg-slate-950/60 p-4">
        <div class="w-full max-w-lg bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm overflow-hidden max-h-screen overflow-y-auto">
            <header class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-base font-semibold text-slate-900">Editar Proveedor</h3>
                <a href="<?php echo e(BASE_URL . '/modules/proveedores/index.php'); ?>" class="rounded-md p-1 text-slate-500 hover:text-slate-900">
                    Cerrar
                </a>
            </header>

            <form action="procesar.php" method="POST" class="p-6 space-y-4" data-validar-catalogo>
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id_proveedor" value="<?php echo e((string) $proveedorEditar['id_proveedor']); ?>">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="editar_rif" class="block text-sm font-medium text-slate-800 mb-1">RIF</label>
                        <input type="text" id="editar_rif" name="rif" maxlength="20" required value="<?php echo e((string) $proveedorEditar['rif']); ?>" data-formato="rif" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                    </div>
                    <div>
                        <label for="editar_telefono" class="block text-sm font-medium text-slate-800 mb-1">Teléfono</label>
                        <input type="text" id="editar_telefono" name="telefono" maxlength="20" required value="<?php echo e((string) $proveedorEditar['telefono']); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="editar_razon" class="block text-sm font-medium text-slate-800 mb-1">Razón social</label>
                    <input type="text" id="editar_razon" name="razon_social" maxlength="100" required value="<?php echo e((string) $proveedorEditar['razon_social']); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>

                <div>
                    <label for="editar_correo" class="block text-sm font-medium text-slate-800 mb-1">Correo electrónico (opcional)</label>
                    <input type="email" id="editar_correo" name="correo" maxlength="80" value="<?php echo e((string) ($proveedorEditar['correo'] ?? '')); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>

                <div>
                    <label for="editar_direccion" class="block text-sm font-medium text-slate-800 mb-1">Dirección fiscal</label>
                    <input type="text" id="editar_direccion" name="direccion" maxlength="150" required value="<?php echo e((string) $proveedorEditar['direccion']); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="<?php echo e(BASE_URL . '/modules/proveedores/index.php'); ?>" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        Cancelar
                    </a>
                    <button type="submit" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600">
                        Actualizar Proveedor
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>
<?php
require __DIR__ . '/../../includes/footer.php';
