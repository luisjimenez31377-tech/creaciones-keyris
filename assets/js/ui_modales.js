// @ts-check
// Controlador global de modales estilizados del sistema (confirmaciones y alertas).
// Reemplaza window.confirm() y window.alert() usando <dialog id="modal-sistema"> con Promise y addEventListener.

(() => {
    /**
     * @typedef {Object} OpcionesModal
     * @property {string=} titulo
     * @property {string} mensaje
     * @property {string=} textoConfirmar
     * @property {string=} textoCancelar
     * @property {'confirmacion' | 'alerta' | 'peligro'=} variante
     */

    const obtenerElementos = () => {
        const dialog = document.getElementById('modal-sistema');
        const titulo = document.getElementById('modal-sistema-titulo');
        const mensaje = document.getElementById('modal-sistema-mensaje');
        const btnCancelar = document.getElementById('modal-sistema-cancelar');
        const btnConfirmar = document.getElementById('modal-sistema-confirmar');
        const iconoContenedor = document.getElementById('modal-sistema-icono');
        const iconoAlerta = document.getElementById('modal-sistema-icono-alerta');
        const iconoPregunta = document.getElementById('modal-sistema-icono-pregunta');

        if (
            !(dialog instanceof HTMLDialogElement) ||
            !(titulo instanceof HTMLElement) ||
            !(mensaje instanceof HTMLElement) ||
            !(btnCancelar instanceof HTMLButtonElement) ||
            !(btnConfirmar instanceof HTMLButtonElement)
        ) {
            return null;
        }

        return {
            dialog,
            titulo,
            mensaje,
            btnCancelar,
            btnConfirmar,
            iconoContenedor,
            iconoAlerta,
            iconoPregunta,
        };
    };

    /**
     * Muestra el modal global en modo confirmacion o alerta y resuelve una Promesa booleana.
     * @param {OpcionesModal | string} config
     * @param {boolean} soloAlerta
     * @returns {Promise<boolean>}
     */
    const abrirModalSistema = (config, soloAlerta) => {
        const opciones = typeof config === 'string' ? { mensaje: config } : config;
        const els = obtenerElementos();

        if (!els || typeof els.dialog.showModal !== 'function') {
            return Promise.resolve(!soloAlerta);
        }

        const variante = soloAlerta ? 'alerta' : (opciones.variante || 'confirmacion');
        els.titulo.textContent = opciones.titulo || (soloAlerta ? 'Validación del sistema' : 'Confirmar operación');
        els.mensaje.textContent = opciones.mensaje || '';
        els.btnConfirmar.textContent = opciones.textoConfirmar || (soloAlerta ? 'Entendido' : 'Confirmar');
        els.btnCancelar.textContent = opciones.textoCancelar || 'Cancelar';
        els.btnCancelar.classList.toggle('hidden', soloAlerta);

        if (els.iconoContenedor instanceof HTMLElement) {
            els.iconoContenedor.className = 'inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border '
                + (variante === 'alerta'
                    ? 'border-amber-200 bg-amber-50 text-amber-700'
                    : (variante === 'peligro'
                        ? 'border-rose-200 bg-rose-50 text-rose-700'
                        : 'border-indigo-200 bg-indigo-50 text-indigo-700'));
        }

        if (els.iconoAlerta instanceof SVGElement && els.iconoPregunta instanceof SVGElement) {
            els.iconoAlerta.classList.toggle('hidden', variante !== 'alerta');
            els.iconoPregunta.classList.toggle('hidden', variante === 'alerta');
        }

        return new Promise((resolve) => {
            let resuelto = false;

            const finalizar = (resultado) => {
                if (resuelto) {
                    return;
                }
                resuelto = true;
                els.btnConfirmar.removeEventListener('click', alConfirmar);
                els.btnCancelar.removeEventListener('click', alCancelar);
                els.dialog.removeEventListener('cancel', alCancelar);
                els.dialog.removeEventListener('click', alClicBackdrop);
                if (els.dialog.open) {
                    els.dialog.close();
                }
                resolve(resultado);
            };

            const alConfirmar = () => finalizar(true);
            const alCancelar = (evento) => {
                if (evento && evento.type === 'cancel') {
                    evento.preventDefault();
                }
                finalizar(false);
            };
            const alClicBackdrop = (evento) => {
                if (evento.target === els.dialog) {
                    finalizar(false);
                }
            };

            els.btnConfirmar.addEventListener('click', alConfirmar);
            els.btnCancelar.addEventListener('click', alCancelar);
            els.dialog.addEventListener('cancel', alCancelar);
            els.dialog.addEventListener('click', alClicBackdrop);

            els.dialog.showModal();
            els.btnConfirmar.focus();
        });
    };

    /**
     * Solicita confirmacion al usuario mediante modal estilizado.
     * @param {OpcionesModal | string} opciones
     * @returns {Promise<boolean>}
     */
    const confirmarAccionModal = (opciones) => abrirModalSistema(opciones, false);

    /**
     * Muestra una alerta informativa o de validacion en el modal estilizado.
     * @param {string} mensaje
     * @param {string=} titulo
     * @returns {Promise<void>}
     */
    const mostrarAlertaModal = async (mensaje, titulo = 'Aviso del sistema') => {
        await abrirModalSistema({ titulo, mensaje, textoConfirmar: 'Entendido', variante: 'alerta' }, true);
    };

    // Expone las utilidades en el ambito global para catalogos.js y operaciones.js.
    Object.assign(window, {
        confirmarAccionModal,
        mostrarAlertaModal,
    });

    document.addEventListener('DOMContentLoaded', () => {
        // Intercepta automaticamente cualquier formulario con data-confirm="mensaje".
        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            if (!(form instanceof HTMLFormElement)) {
                return;
            }
            form.addEventListener('submit', async (evento) => {
                if (form.dataset.confirmado === 'true') {
                    return;
                }
                evento.preventDefault();
                const mensaje = form.getAttribute('data-confirm') || '¿Confirma esta operación?';
                const titulo = form.getAttribute('data-confirm-titulo') || 'Confirmar operación';
                const aceptado = await confirmarAccionModal({ titulo, mensaje });
                if (aceptado) {
                    form.dataset.confirmado = 'true';
                    form.submit();
                }
            });
        });

        // Intercepta enlaces o botones independientes con data-confirm="mensaje".
        document.querySelectorAll('a[data-confirm], button[data-confirm]:not([type="submit"])').forEach((elemento) => {
            elemento.addEventListener('click', async (evento) => {
                evento.preventDefault();
                const mensaje = elemento.getAttribute('data-confirm') || '¿Confirma esta acción?';
                const titulo = elemento.getAttribute('data-confirm-titulo') || 'Confirmar acción';
                const aceptado = await confirmarAccionModal({ titulo, mensaje });
                if (!aceptado) {
                    return;
                }
                if (elemento instanceof HTMLAnchorElement && elemento.href) {
                    window.location.href = elemento.href;
                }
            });
        });
    });
})();
