<?php
// Plantilla global de cierre estructural, modal de confirmacion/alerta y carga diferida de JS.
// Centraliza el pie de pagina institucional, <dialog id="modal-sistema"> y scripts con defer (DRY).

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

$scriptsExtra = $scriptsExtra ?? [];
?>
            </main>

            <footer class="border-t border-slate-200 bg-white px-4 sm:px-6 lg:px-8 py-4 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>Sistema Automatizado de Gestión de Inventario de Almacén &mdash; Creaciones Keyris C.A.</span>
                <span>Morón, Estado Carabobo</span>
            </footer>
        </div>
    </div>

    <!-- Modal global reutilizable para confirmaciones y alertas de validacion -->
    <dialog
        id="modal-sistema"
        aria-labelledby="modal-sistema-titulo"
        aria-describedby="modal-sistema-mensaje"
        class="m-auto w-full max-w-md rounded-xl bg-white p-0 border border-slate-200 border-t-2 border-t-yellow-600 shadow-lg backdrop:bg-slate-900/50 backdrop:backdrop-blur-xs"
    >
        <div class="p-6">
            <div class="flex items-start gap-4">
                <div
                    id="modal-sistema-icono"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-indigo-200 bg-indigo-50 text-indigo-700"
                >
                    <svg id="modal-sistema-icono-pregunta" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                    </svg>
                    <svg id="modal-sistema-icono-alerta" class="hidden w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold uppercase tracking-widest text-yellow-600">Creaciones Keyris C.A.</p>
                    <h3 id="modal-sistema-titulo" class="mt-0.5 text-base font-semibold text-slate-900">Confirmar operación</h3>
                    <p id="modal-sistema-mensaje" class="mt-2 text-sm text-slate-600 leading-relaxed"></p>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3 border-t border-slate-200 pt-4">
                <button
                    type="button"
                    id="modal-sistema-cancelar"
                    class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-700"
                >
                    Cancelar
                </button>
                <button
                    type="button"
                    id="modal-sistema-confirmar"
                    class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-700"
                >
                    Confirmar
                </button>
            </div>
        </div>
    </dialog>

    <?php
    $versionAppJs = @filemtime(__DIR__ . '/../assets/js/app.js') ?: 1;
    $versionModalesJs = @filemtime(__DIR__ . '/../assets/js/ui_modales.js') ?: 1;
    ?>
    <script src="<?php echo e(BASE_URL . '/assets/js/app.js?v=' . $versionAppJs); ?>" defer></script>
    <script src="<?php echo e(BASE_URL . '/assets/js/ui_modales.js?v=' . $versionModalesJs); ?>" defer></script>
    <?php foreach ($scriptsExtra as $rutaScript): ?>
        <?php
        $rutaLimpia = ltrim((string) $rutaScript, '/');
        $versionScript = @filemtime(__DIR__ . '/../' . $rutaLimpia) ?: 1;
        ?>
        <script src="<?php echo e(BASE_URL . '/' . $rutaLimpia . '?v=' . $versionScript); ?>" defer></script>
    <?php endforeach; ?>
</body>
</html>
