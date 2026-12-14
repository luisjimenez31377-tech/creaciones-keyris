<?php
// Vista de gestion del catalogo de herramientas (CU-03).
// Renderiza estado fisico, disponibilidad y modales de alta/edicion sin SQL ni POST.

declare(strict_types=1);

if (!defined('BASE_URL')) {
    header('Location: index.php');
    exit;
}

$herramientas = isset($herramientas) && is_array($herramientas) ? $herramientas : [];
$ubicaciones = isset($ubicaciones) && is_array($ubicaciones) ? $ubicaciones : [];
$herramientaEditar = isset($herramientaEditar) && is_array($herramientaEditar) ? $herramientaEditar : null;
$totalOperativas = $totalOperativas ?? 0;
$totalDisponibles = $totalDisponibles ?? 0;
$csrfToken = $csrfToken ?? '';

require __DIR__ . '/../../includes/header.php';
?>
<section class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Herramientas</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900 tabular-nums"><?php echo e((string) count($herramientas)); ?></p>
            <p class="mt-1 text-xs text-slate-500">Equipos de corte, medición y confección</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Estado Operativo</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-700 tabular-nums"><?php echo e((string) $totalOperativas); ?></p>
            <p class="mt-1 text-xs text-slate-500">Herramientas en condición óptima</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Disponibles en Depósito</p>
            <p class="mt-2 text-3xl font-semibold text-indigo-700 tabular-nums"><?php echo e((string) $totalDisponibles); ?></p>
            <p class="mt-1 text-xs text-slate-500">Listas para asignación (CU-08)</p>
        </article>
    </div>

    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Catálogo de Herramientas (CU-03)</h2>
                <p class="text-xs text-slate-500">La disponibilidad cambia automáticamente mediante préstamos y devoluciones (CU-08)</p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <input
                    type="search"
                    placeholder="Buscar por código, nombre o estado..."
                    data-buscador-tabla="tbody-herramientas"
                    class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/20"
                >
                <button
                    type="button"
                    data-modal-abrir="modal-crear-herramienta"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600 transition-colors"
                >
                    Nueva Herramienta
                </button>
            </div>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3">Código</th>
                        <th class="px-6 py-3">Herramienta</th>
                        <th class="px-6 py-3">Ubicación Física</th>
                        <th class="px-6 py-3">Estado Físico</th>
                        <th class="px-6 py-3">Disponibilidad</th>
                        <th class="px-6 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbody-herramientas" class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($herramientas)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                No existen herramientas registradas.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($herramientas as $her): ?>
                            <?php
                            $claseFisico = match ($her['estado_fisico']) {
                                'Operativa'        => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'En mantenimiento' => 'bg-amber-50 text-amber-700 border-amber-200',
                                default            => 'bg-rose-50 text-rose-700 border-rose-200',
                            };
                            $claseDisp = ($her['disponibilidad'] === 'Disponible')
                                ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                : 'bg-blue-50 text-blue-700 border-blue-200';
                            ?>
                            <tr data-fila-buscable class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-3.5 font-medium text-indigo-700 whitespace-nowrap">
                                    <?php echo e((string) $her['codigo_herramienta']); ?>
                                </td>
                                <td class="px-6 py-3.5 font-medium text-slate-900">
                                    <?php echo e((string) $her['nombre']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-slate-600">
                                    <span class="font-medium text-slate-800"><?php echo e((string) $her['codigo_ubicacion']); ?></span>
                                    <span class="block text-xs text-slate-500"><?php echo e((string) $her['ubicacion_descripcion']); ?></span>
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium <?php echo e($claseFisico); ?>">
                                        <?php echo e((string) $her['estado_fisico']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium <?php echo e($claseDisp); ?>">
                                        <?php echo e((string) $her['disponibilidad']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                    <a
                                        href="<?php echo e(BASE_URL . '/modules/herramientas/index.php?editar=' . (int) $her['id_herramienta']); ?>"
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

<!-- Modal creacion de herramienta -->
<div id="modal-crear-herramienta" class="hidden fixed inset-0 z-40 flex items-center justify-center bg-slate-950/60 p-4">
    <div class="w-full max-w-lg bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm overflow-hidden max-h-screen overflow-y-auto">
        <header class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-base font-semibold text-slate-900">Registrar Nueva Herramienta</h3>
            <button type="button" data-modal-cerrar="modal-crear-herramienta" class="rounded-md p-1 text-slate-500 hover:text-slate-900">
                Cerrar
            </button>
        </header>

        <form action="procesar.php" method="POST" class="p-6 space-y-4" data-validar-catalogo>
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="accion" value="crear">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="her_codigo" class="block text-sm font-medium text-slate-800 mb-1">Código de herramienta</label>
                    <input type="text" id="her_codigo" name="codigo_herramienta" maxlength="25" required placeholder="HER-004" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>
                <div>
                    <label for="her_estado" class="block text-sm font-medium text-slate-800 mb-1">Estado físico</label>
                    <select id="her_estado" name="estado_fisico" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                        <option value="Operativa">Operativa</option>
                        <option value="En mantenimiento">En mantenimiento</option>
                        <option value="Dañada">Dañada</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="her_nombre" class="block text-sm font-medium text-slate-800 mb-1">Nombre de la herramienta</label>
                <input type="text" id="her_nombre" name="nombre" maxlength="80" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
            </div>

            <div>
                <label for="her_ubicacion" class="block text-sm font-medium text-slate-800 mb-1">Ubicación física</label>
                <select id="her_ubicacion" name="id_ubicacion" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                    <option value="">Seleccione estante...</option>
                    <?php foreach ($ubicaciones as $ubi): ?>
                        <option value="<?php echo e((string) $ubi['id_ubicacion']); ?>">
                            <?php echo e((string) $ubi['codigo_ubicacion'] . ' — ' . (string) $ubi['descripcion']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" data-modal-cerrar="modal-crear-herramienta" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    Cancelar
                </button>
                <button type="submit" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600">
                    Guardar Herramienta
                </button>
            </div>
        </form>
    </div>
</div>

<?php if ($herramientaEditar !== null): ?>
    <!-- Modal edicion de herramienta -->
    <div id="modal-editar-herramienta" data-modal-autoabrir="true" class="fixed inset-0 z-40 flex items-center justify-center bg-slate-950/60 p-4">
        <div class="w-full max-w-lg bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm overflow-hidden max-h-screen overflow-y-auto">
            <header class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-base font-semibold text-slate-900">Editar Herramienta</h3>
                <a href="<?php echo e(BASE_URL . '/modules/herramientas/index.php'); ?>" class="rounded-md p-1 text-slate-500 hover:text-slate-900">
                    Cerrar
                </a>
            </header>

            <form action="procesar.php" method="POST" class="p-6 space-y-4" data-validar-catalogo>
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id_herramienta" value="<?php echo e((string) $herramientaEditar['id_herramienta']); ?>">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit_her_codigo" class="block text-sm font-medium text-slate-800 mb-1">Código de herramienta</label>
                        <input type="text" id="edit_her_codigo" name="codigo_herramienta" maxlength="25" required value="<?php echo e((string) $herramientaEditar['codigo_herramienta']); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                    </div>
                    <div>
                        <label for="edit_her_estado" class="block text-sm font-medium text-slate-800 mb-1">Estado físico</label>
                        <select id="edit_her_estado" name="estado_fisico" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                            <?php foreach (['Operativa', 'En mantenimiento', 'Dañada'] as $est): ?>
                                <option value="<?php echo e($est); ?>" <?php echo ($herramientaEditar['estado_fisico'] === $est) ? 'selected' : ''; ?>>
                                    <?php echo e($est); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="edit_her_nombre" class="block text-sm font-medium text-slate-800 mb-1">Nombre de la herramienta</label>
                    <input type="text" id="edit_her_nombre" name="nombre" maxlength="80" required value="<?php echo e((string) $herramientaEditar['nombre']); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>

                <div>
                    <label for="edit_her_ubicacion" class="block text-sm font-medium text-slate-800 mb-1">Ubicación física</label>
                    <select id="edit_her_ubicacion" name="id_ubicacion" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                        <?php foreach ($ubicaciones as $ubi): ?>
                            <?php $sel = ((int) $ubi['id_ubicacion'] === (int) $herramientaEditar['id_ubicacion']) ? 'selected' : ''; ?>
                            <option value="<?php echo e((string) $ubi['id_ubicacion']); ?>" <?php echo $sel; ?>>
                                <?php echo e((string) $ubi['codigo_ubicacion'] . ' — ' . (string) $ubi['descripcion']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-600">
                    Disponibilidad actual: <span class="font-semibold text-slate-900"><?php echo e((string) $herramientaEditar['disponibilidad']); ?></span>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="<?php echo e(BASE_URL . '/modules/herramientas/index.php'); ?>" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        Cancelar
                    </a>
                    <button type="submit" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600">
                        Actualizar Herramienta
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>
<?php
require __DIR__ . '/../../includes/footer.php';
