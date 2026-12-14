<?php
// Vista de asignacion y devolucion de herramientas al taller (CU-08).
// Renderiza formulario de prestamo, prestamos activos con devolucion e historial sin SQL ni POST.

declare(strict_types=1);

if (!defined('BASE_URL')) {
    header('Location: index.php');
    exit;
}

$herramientasDisponibles = isset($herramientasDisponibles) && is_array($herramientasDisponibles) ? $herramientasDisponibles : [];
$asignacionesActivas = isset($asignacionesActivas) && is_array($asignacionesActivas) ? $asignacionesActivas : [];
$historialDevoluciones = isset($historialDevoluciones) && is_array($historialDevoluciones) ? $historialDevoluciones : [];
$csrfToken = $csrfToken ?? '';

require __DIR__ . '/../../includes/header.php';
?>
<section class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Listas para Préstamo</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-700 tabular-nums"><?php echo e((string) count($herramientasDisponibles)); ?></p>
            <p class="mt-1 text-xs text-slate-500">Disponibles y en estado Operativa</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Préstamos Activos</p>
            <p class="mt-2 text-3xl font-semibold text-blue-700 tabular-nums"><?php echo e((string) count($asignacionesActivas)); ?></p>
            <p class="mt-1 text-xs text-slate-500">Actualmente en uso en el taller</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Devoluciones Recientes</p>
            <p class="mt-2 text-3xl font-semibold text-indigo-700 tabular-nums"><?php echo e((string) count($historialDevoluciones)); ?></p>
            <p class="mt-1 text-xs text-slate-500">Últimos retornos auditados</p>
        </article>
    </div>

    <!-- Formulario de asignacion (CU-08) -->
    <section class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-6">
        <header class="mb-5">
            <h2 class="text-base font-semibold text-slate-900">Registrar Préstamo de Herramienta (CU-08)</h2>
            <p class="mt-1 text-xs text-slate-500">Solo aparecen herramientas disponibles y operativas en depósito</p>
        </header>

        <form action="procesar.php" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-end">
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="accion" value="asignar">

            <div>
                <label for="id_herramienta_asignar" class="block text-sm font-medium text-slate-800 mb-1">Herramienta disponible</label>
                <select id="id_herramienta_asignar" name="id_herramienta" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-700 focus:outline-none">
                    <option value="">Seleccione herramienta...</option>
                    <?php foreach ($herramientasDisponibles as $her): ?>
                        <option value="<?php echo e((string) $her['id_herramienta']); ?>">
                            <?php echo e((string) $her['codigo_herramienta'] . ' — ' . (string) $her['nombre'] . ' (' . (string) $her['codigo_ubicacion'] . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="nombre_receptor" class="block text-sm font-medium text-slate-800 mb-1">Receptor / Costurera del taller</label>
                <input
                    type="text"
                    id="nombre_receptor"
                    name="nombre_receptor"
                    maxlength="100"
                    required
                    placeholder="Ej. María Pérez (Mesa de Corte)"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-700 focus:outline-none"
                >
            </div>

            <div>
                <button
                    type="submit"
                    <?php echo empty($herramientasDisponibles) ? 'disabled' : ''; ?>
                    class="w-full rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-600 transition-colors"
                >
                    Registrar Asignación
                </button>
            </div>
        </form>
    </section>

    <!-- Tabla de prestamos activos con accion de devolucion -->
    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Préstamos Activos en Taller</h2>
            <p class="text-xs text-slate-500">Registre la devolución indicando la condición física en la que retorna la herramienta</p>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3">Herramienta</th>
                        <th class="px-6 py-3">Receptor en Taller</th>
                        <th class="px-6 py-3">Fecha Préstamo</th>
                        <th class="px-6 py-3">Entregada Por</th>
                        <th class="px-6 py-3 text-right">Registrar Devolución</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($asignacionesActivas)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                No hay herramientas prestadas en este momento.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($asignacionesActivas as $asig): ?>
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-3.5">
                                    <p class="font-medium text-slate-900"><?php echo e((string) $asig['nombre_herramienta']); ?></p>
                                    <p class="text-xs text-indigo-700"><?php echo e((string) $asig['codigo_herramienta']); ?></p>
                                </td>
                                <td class="px-6 py-3.5 font-medium text-slate-800">
                                    <?php echo e((string) $asig['nombre_receptor']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-600 tabular-nums whitespace-nowrap">
                                    <?php echo e(date('d/m/Y H:i', strtotime((string) $asig['fecha_asignacion']))); ?>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                                    <?php echo e((string) $asig['nombre_usuario']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                    <form action="procesar.php" method="POST" class="inline-flex items-center gap-2" data-confirm="¿Confirmar la devolución de esta herramienta?" data-confirm-titulo="Devolución de herramienta">
                                        <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                        <input type="hidden" name="accion" value="devolver">
                                        <input type="hidden" name="id_asignacion" value="<?php echo e((string) $asig['id_asignacion']); ?>">
                                        <select name="estado_devolucion" aria-label="Estado físico al devolver" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-800 focus:border-indigo-700 focus:outline-none">
                                            <option value="Operativa">Operativa</option>
                                            <option value="En mantenimiento">En mantenimiento</option>
                                            <option value="Dañada">Dañada</option>
                                        </select>
                                        <button type="submit" class="rounded-lg bg-indigo-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-600 transition-colors">
                                            Devolver
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Historial de devoluciones recientes -->
    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Historial de Devoluciones Recientes</h2>
            <p class="text-xs text-slate-500">Últimos 15 préstamos cerrados</p>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3">Herramienta</th>
                        <th class="px-6 py-3">Receptor</th>
                        <th class="px-6 py-3">Asignación</th>
                        <th class="px-6 py-3">Devolución</th>
                        <th class="px-6 py-3">Estado al Devolver</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($historialDevoluciones)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                Aún no se han registrado devoluciones de herramientas.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($historialDevoluciones as $hist): ?>
                            <?php
                            $claseEstado = match ($hist['estado_devolucion']) {
                                'Operativa'        => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'En mantenimiento' => 'bg-amber-50 text-amber-700 border-amber-200',
                                default            => 'bg-rose-50 text-rose-700 border-rose-200',
                            };
                            ?>
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-3.5">
                                    <p class="font-medium text-slate-900"><?php echo e((string) $hist['nombre_herramienta']); ?></p>
                                    <p class="text-xs text-slate-500"><?php echo e((string) $hist['codigo_herramienta']); ?></p>
                                </td>
                                <td class="px-6 py-3.5 text-slate-700"><?php echo e((string) $hist['nombre_receptor']); ?></td>
                                <td class="px-6 py-3.5 text-xs text-slate-600 tabular-nums whitespace-nowrap">
                                    <?php echo e(date('d/m/Y H:i', strtotime((string) $hist['fecha_asignacion']))); ?>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-600 tabular-nums whitespace-nowrap">
                                    <?php echo e(date('d/m/Y H:i', strtotime((string) $hist['fecha_devolucion']))); ?>
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium <?php echo e($claseEstado); ?>">
                                        <?php echo e((string) $hist['estado_devolucion']); ?>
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
