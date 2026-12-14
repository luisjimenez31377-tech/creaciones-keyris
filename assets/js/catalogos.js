// @ts-check
// Interactividad modular para catalogos maestros (CU-01 a CU-04).
// Gestiona apertura/cierre de modales, buscador instantaneo en tablas y validacion en cliente.

document.addEventListener('DOMContentLoaded', () => {
    const abrirModal = (idModal) => {
        const modal = document.getElementById(idModal);
        if (modal instanceof HTMLElement) {
            modal.classList.remove('hidden');
        }
    };

    const cerrarModal = (idModal) => {
        const modal = document.getElementById(idModal);
        if (modal instanceof HTMLElement) {
            modal.classList.add('hidden');
        }
    };

    // Enlaza botones de apertura de modales sin atributos inline.
    document.querySelectorAll('[data-modal-abrir]').forEach((boton) => {
        boton.addEventListener('click', () => {
            const idModal = boton.getAttribute('data-modal-abrir');
            if (idModal) {
                abrirModal(idModal);
            }
        });
    });

    // Enlaza botones de cierre de modales.
    document.querySelectorAll('[data-modal-cerrar]').forEach((boton) => {
        boton.addEventListener('click', () => {
            const idModal = boton.getAttribute('data-modal-cerrar');
            if (idModal) {
                cerrarModal(idModal);
            }
        });
    });

    // Permite cerrar modales de creacion con Escape o clic fuera del cuadro principal.
    document.addEventListener('keydown', (evento) => {
        if (evento.key !== 'Escape') {
            return;
        }
        document.querySelectorAll('[id^="modal-crear-"]').forEach((modal) => {
            if (!modal.classList.contains('hidden')) {
                modal.classList.add('hidden');
            }
        });
    });

    // Filtrado instantaneo en cliente sobre las filas de la tabla vinculada.
    document.querySelectorAll('[data-buscador-tabla]').forEach((input) => {
        if (!(input instanceof HTMLInputElement)) {
            return;
        }
        const idTbody = input.getAttribute('data-buscador-tabla');
        if (!idTbody) {
            return;
        }
        const tbody = document.getElementById(idTbody);
        if (!(tbody instanceof HTMLElement)) {
            return;
        }

        input.addEventListener('input', () => {
            const termino = input.value.trim().toLowerCase();
            tbody.querySelectorAll('[data-fila-buscable]').forEach((fila) => {
                if (!(fila instanceof HTMLElement)) {
                    return;
                }
                const texto = (fila.textContent || '').toLowerCase();
                fila.classList.toggle('hidden', termino !== '' && !texto.includes(termino));
            });
        });
    });

    // Validacion previa en cliente para formatos venezolanos de cedula y RIF usando modal del sistema.
    document.querySelectorAll('form[data-validar-catalogo]').forEach((form) => {
        if (!(form instanceof HTMLFormElement)) {
            return;
        }
        form.addEventListener('submit', async (evento) => {
            const alertaModal = /** @type {((msg: string, titulo?: string) => Promise<void>) | undefined} */ (
                /** @type {any} */ (window).mostrarAlertaModal
            );

            const campoCedula = form.querySelector('input[data-formato="cedula"]');
            if (campoCedula instanceof HTMLInputElement) {
                const valor = campoCedula.value.trim().toUpperCase();
                campoCedula.value = valor;
                if (!/^[VEJPG]-\d{6,9}$/.test(valor)) {
                    evento.preventDefault();
                    if (typeof alertaModal === 'function') {
                        await alertaModal(
                            'La cédula debe cumplir el formato venezolano (ejemplo: V-28456123).',
                            'Validación de cédula'
                        );
                    }
                    campoCedula.focus();
                    return;
                }
            }

            const campoRif = form.querySelector('input[data-formato="rif"]');
            if (campoRif instanceof HTMLInputElement) {
                const valor = campoRif.value.trim().toUpperCase();
                campoRif.value = valor;
                if (!/^[JVGE]-\d{7,9}-\d$/.test(valor)) {
                    evento.preventDefault();
                    if (typeof alertaModal === 'function') {
                        await alertaModal(
                            'El RIF debe iniciar con J-, V-, G- o E- seguido de 7 a 9 dígitos y dígito verificador (ejemplo: J-40512890-1).',
                            'Validación de RIF'
                        );
                    }
                    campoRif.focus();
                }
            }
        });
    });
});
