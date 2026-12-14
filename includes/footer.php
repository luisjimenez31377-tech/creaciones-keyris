<?php
// Plantilla global de cierre estructural y carga diferida de JavaScript Vanilla.
// Centraliza el pie de pagina institucional y la inclusion de scripts con defer (DRY).

declare(strict_types=1);

$scriptsExtra = $scriptsExtra ?? [];
?>
            </main>

            <footer class="border-t border-slate-200 bg-white px-4 sm:px-6 lg:px-8 py-4 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>Sistema Automatizado de Gestión de Inventario de Almacén &mdash; Creaciones Keyris C.A.</span>
                <span>Morón, Estado Carabobo</span>
            </footer>
        </div>
    </div>

    <?php $versionAppJs = @filemtime(__DIR__ . '/../assets/js/app.js') ?: 1; ?>
    <script src="<?php echo e(BASE_URL . '/assets/js/app.js?v=' . $versionAppJs); ?>" defer></script>
    <?php foreach ($scriptsExtra as $rutaScript): ?>
        <?php
        $rutaLimpia = ltrim((string) $rutaScript, '/');
        $versionScript = @filemtime(__DIR__ . '/../' . $rutaLimpia) ?: 1;
        ?>
        <script src="<?php echo e(BASE_URL . '/' . $rutaLimpia . '?v=' . $versionScript); ?>" defer></script>
    <?php endforeach; ?>
</body>
</html>
