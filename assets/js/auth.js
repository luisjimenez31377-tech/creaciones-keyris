// @ts-check
// Comportamiento de interfaz del formulario de acceso (Nivel 0.0 del Arbol de Navegacion).
// Gestiona visibilidad de contrasena y validacion basica en cliente sin eventos inline.

document.addEventListener('DOMContentLoaded', () => {
    const formLogin = document.getElementById('form-login');
    const inputUsuario = document.getElementById('usuario_login');
    const inputContrasena = document.getElementById('contrasena');
    const btnToggle = document.getElementById('btn-toggle-password');
    const btnSubmit = document.getElementById('btn-submit-login');
    const alertaCliente = document.getElementById('alerta-cliente');

    // Alterna el tipo del campo de contrasena para permitir verificacion visual antes de enviar.
    if (btnToggle instanceof HTMLButtonElement && inputContrasena instanceof HTMLInputElement) {
        btnToggle.addEventListener('click', () => {
            const esOculta = inputContrasena.type === 'password';
            inputContrasena.type = esOculta ? 'text' : 'password';
            btnToggle.textContent = esOculta ? 'Ocultar' : 'Mostrar';
            btnToggle.setAttribute('aria-pressed', esOculta ? 'true' : 'false');
        });
    }

    // Valida campos obligatorios antes del envio POST y evita envios duplicados.
    if (
        formLogin instanceof HTMLFormElement &&
        inputUsuario instanceof HTMLInputElement &&
        inputContrasena instanceof HTMLInputElement
    ) {
        formLogin.addEventListener('submit', (evento) => {
            const usuario = inputUsuario.value.trim();
            const contrasena = inputContrasena.value;

            if (usuario === '' || contrasena === '') {
                evento.preventDefault();
                if (alertaCliente instanceof HTMLElement) {
                    alertaCliente.textContent = 'Complete su usuario y contrasena antes de continuar.';
                    alertaCliente.classList.remove('hidden');
                }
                if (usuario === '') {
                    inputUsuario.focus();
                } else {
                    inputContrasena.focus();
                }
                return;
            }

            if (alertaCliente instanceof HTMLElement) {
                alertaCliente.classList.add('hidden');
            }

            if (btnSubmit instanceof HTMLButtonElement) {
                btnSubmit.disabled = true;
                btnSubmit.textContent = 'Verificando credenciales...';
            }
        });
    }
});
