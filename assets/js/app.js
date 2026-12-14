// @ts-check
// Comportamiento global de interfaz para las plantillas privadas (menu movil y alertas flash).
// Enlaza todos los eventos mediante addEventListener sin atributos inline en el HTML.

document.addEventListener('DOMContentLoaded', () => {
    const btnMenuMovil = document.getElementById('btn-menu-movil');
    const sidebar = document.getElementById('sidebar-principal');
    const backdrop = document.getElementById('backdrop-sidebar');
    const btnCerrarFlash = document.getElementById('btn-cerrar-flash');
    const alertaFlash = document.getElementById('alerta-flash');

    // Alterna la visibilidad del menu lateral en pantallas menores a lg.
    const alternarSidebar = (abrir) => {
        if (!(sidebar instanceof HTMLElement) || !(backdrop instanceof HTMLElement)) {
            return;
        }
        sidebar.classList.toggle('-translate-x-full', !abrir);
        backdrop.classList.toggle('hidden', !abrir);
        if (btnMenuMovil instanceof HTMLButtonElement) {
            btnMenuMovil.setAttribute('aria-expanded', abrir ? 'true' : 'false');
        }
    };

    if (btnMenuMovil instanceof HTMLButtonElement && sidebar instanceof HTMLElement) {
        btnMenuMovil.addEventListener('click', () => {
            const estaCerrado = sidebar.classList.contains('-translate-x-full');
            alternarSidebar(estaCerrado);
        });
    }

    if (backdrop instanceof HTMLElement) {
        backdrop.addEventListener('click', () => {
            alternarSidebar(false);
        });
    }

    // Permite cerrar manualmente las notificaciones flash generadas por el patron PRG.
    if (btnCerrarFlash instanceof HTMLButtonElement && alertaFlash instanceof HTMLElement) {
        btnCerrarFlash.addEventListener('click', () => {
            alertaFlash.classList.add('hidden');
        });
    }
});
