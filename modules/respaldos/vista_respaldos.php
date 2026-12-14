<?php
// Vista de supervision y ejecucion de respaldos de base de datos (CU-11 y CU-12).
// Exclusiva para Administrador; usa modal global data-confirm sin SQL ni logica POST.

declare(strict_types=1);

if (!defined('BASE_URL')) {
    header('Location: index.php');
    exit;
}

$respaldos = is_array($respaldos ?? null) ? $respaldos : [];
$totalExitosos = $totalExitosos ?? 0;
$backupsEscribible = (bool) ($backupsEscribible ?? false);
$respaldoHoyExiste = (bool) ($respaldoHoyExiste ?? false);
$csrfToken = $csrfToken ?? '';

require __DIR__ . '/../../includes/header.php';
?>
<section class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Respaldos Exitosos</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-700 tabular-nums"><?php echo e((string) $totalExitosos); ?></p>
            <p class="mt-1 text-xs text-slate-500">De <?php echo e((string) count($respaldos)); ?> ejecuciones auditadas</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Respaldo Diario (CU-12)</p>
            <p class="mt-2 text-lg font-semibold <?php echo $respaldoHoyExiste ? 'text-emerald-700' : 'text-amber-700'; ?>">
                <?php echo $respaldoHoyExiste ? 'Cubierto hoy' : 'Pendiente hoy'; ?>
            </p>
            <p class="mt-1 text-xs text-slate-500">Verificación diaria de integridad (.sql &gt; 0 bytes)</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Carpeta backups/</p>
            <p class="mt-2 text-lg font-semibold <?php echo $backupsEscribible ? 'text-indigo-700' : 'text-rose-700'; ?>">
                <?php echo $backupsEscribible ? 'Protegida y escribible' : 'Sin permisos de escritura'; ?>
            </p>
            <p class="mt-1 text-xs text-slate-500">Acceso web directo bloqueado (.htaccess 403)</p>
        </article>
    </div>

    <section class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Ejecución y Supervisión de Respaldos (CU-11 / CU-12)</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Volcado lógico seguro de <span class="font-medium text-slate-800">creaciones_keyris_db</span> mediante <span class="font-medium text-slate-800">mariadb-dump</span>.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <form
                    action="procesar.php"
                    method="POST"
                    data-confirm="¿Desea verificar y ejecutar el respaldo automático diario (CU-12) si aún no existe copia de hoy?"
                    data-confirm-titulo="Verificación de respaldo diario"
                >
                    <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                    <input type="hidden" name="accion" value="verificar_automatico">
                    <button
                        type="submit"
                        <?php echo !$backupsEscribible ? 'disabled' : ''; ?>
                        class="w-full rounded-lg border border-indigo-700 px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-50 transition-colors"
                    >
                        Verificar Diario (CU-12)
                    </button>
                </form>

                <form
                    action="procesar.php"
                    method="POST"
                    data-confirm="¿Desea generar un respaldo manual completo de la base de datos en este momento?"
                    data-confirm-titulo="Generar respaldo manual"
                >
                    <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                    <input type="hidden" name="accion" value="respaldo_manual">
                    <button
                        type="submit"
                        <?php echo !$backupsEscribible ? 'disabled' : ''; ?>
                        class="w-full rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600 transition-colors"
                    >
                        Generar Respaldo Manual
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Historial de Auditoría de Respaldos</h2>
            <p class="text-xs text-slate-500">Descarga controlada exclusivamente por sesión de Administrador</p>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3">Fecha y Hora</th>
                        <th class="px-6 py-3">Tipo</th>
                        <th class="px-6 py-3">Archivo .SQL</th>
                        <th class="px-6 py-3 text-right">Tamaño</th>
                        <th class="px-6 py-3">Responsable</th>
                        <th class="px-6 py-3">Estado</th>
                        <th class="px-6 py-3 text-right">Descarga</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($respaldos)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                Aún no se han generado respaldos de la base de datos.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($respaldos as $resp): ?>
                            <?php
                            $esExitoso = ($resp['estado'] === 'Exitoso');
                            $claseEstado = $esExitoso
                                ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                : 'bg-rose-50 text-rose-700 border-rose-200';
                            $claseTipo = ($resp['tipo_ejecucion'] === 'Manual')
                                ? 'bg-indigo-50 text-indigo-700 border-indigo-200'
                                : 'bg-slate-100 text-slate-700 border-slate-200';
                            ?>
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-3.5 text-xs text-slate-600 tabular-nums whitespace-nowrap">
                                    <?php echo e(date('d/m/Y H:i:s', strtotime((string) $resp['fecha_hora']))); ?>
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium <?php echo e($claseTipo); ?>">
                                        <?php echo e((string) $resp['tipo_ejecucion']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 font-medium text-slate-900 whitespace-nowrap">
                                    <?php echo e((string) $resp['nombre_archivo']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-right text-xs text-slate-600 tabular-nums whitespace-nowrap">
                                    <?php echo e((string) $resp['tamano_texto']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                                    <?php echo e($resp['nombre_usuario'] !== null ? (string) $resp['nombre_usuario'] : 'Sistema / Temporizador'); ?>
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium <?php echo e($claseEstado); ?>">
                                        <?php echo e((string) $resp['estado']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                    <?php if ($esExitoso && !empty($resp['existe_archivo'])): ?>
                                        <a
                                            href="<?php echo e(BASE_URL . '/modules/respaldos/descargar.php?id=' . (int) $resp['id_respaldo']); ?>"
                                            class="rounded-lg border border-slate-200 px-3 py-1 text-xs font-medium text-indigo-700 hover:border-indigo-700 hover:bg-indigo-50 transition-colors"
                                        >
                                            Descargar .SQL
                                        </a>
                                    <?php else: ?>
                                        <span class="text-xs text-slate-400">No disponible</span>
                                    <?php endif; ?>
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
