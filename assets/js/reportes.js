// @ts-check
// Interactividad para reportes e historial de movimientos (CU-10).
// Gestiona validacion de rangos de fecha, limpieza de filtros e impresion limpia sin eventos inline.

document.addEventListener('DOMContentLoaded', () => {
    const formFiltros = document.getElementById('form-filtros-reporte');
    const inputDesde = document.getElementById('filtro_desde');
    const inputHasta = document.getElementById('filtro_hasta');
    const btnLimpiar = document.getElementById('btn-limpiar-filtros');
    const btnImprimir = document.getElementById('btn-imprimir-reporte');

    // Valida que la fecha inicial no sea posterior a la fecha final usando el modal global.
    if (
        formFiltros instanceof HTMLFormElement &&
        inputDesde instanceof HTMLInputElement &&
        inputHasta instanceof HTMLInputElement
    ) {
        formFiltros.addEventListener('submit', async (evento) => {
            const desde = inputDesde.value;
            const hasta = inputHasta.value;

            if (desde !== '' && hasta !== '' && desde > hasta) {
                evento.preventDefault();
                const alertaModal = /** @type {((msg: string, titulo?: string) => Promise<void>) | undefined} */ (
                    /** @type {any} */ (window).mostrarAlertaModal
                );
                if (typeof alertaModal === 'function') {
                    await alertaModal(
                        'La fecha "Desde" no puede ser posterior a la fecha "Hasta".',
                        'Rango de fechas inválido'
                    );
                }
                inputDesde.focus();
            }
        });
    }

    // Restablece los filtros recargando la ruta limpia del modulo de reportes.
    if (btnLimpiar instanceof HTMLButtonElement) {
        btnLimpiar.addEventListener('click', () => {
            const urlBase = btnLimpiar.getAttribute('data-url-base') || 'index.php';
            window.location.href = urlBase;
        });
    }

    // Dispara el dialogo de impresion limpia (@media print).
    if (btnImprimir instanceof HTMLButtonElement) {
        btnImprimir.addEventListener('click', () => {
            window.print();
        });
    }
});
