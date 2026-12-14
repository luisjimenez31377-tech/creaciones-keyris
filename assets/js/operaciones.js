// @ts-check
// Interactividad modular para operaciones de almacen (CU-05 a CU-08).
// Gestiona filtros de existencias, proveedor dinamico en CU-06 y vista previa de saldo 3FN en CU-06/CU-07.

document.addEventListener('DOMContentLoaded', () => {
    const formatearNumero = (valor) => {
        return Number(valor).toLocaleString('es-VE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });
    };

    // 1. Filtros combinados en tiempo real para Existencias (CU-05).
    const inputTexto = document.querySelector('[data-filtro-texto]');
    const selectUbicacion = document.querySelector('[data-filtro-ubicacion]');
    const selectEstado = document.querySelector('[data-filtro-estado]');

    if (inputTexto instanceof HTMLInputElement) {
        const idTbody = inputTexto.getAttribute('data-filtro-texto');
        const tbody = idTbody ? document.getElementById(idTbody) : null;

        const aplicarFiltros = () => {
            if (!(tbody instanceof HTMLElement)) {
                return;
            }
            const texto = inputTexto.value.trim().toLowerCase();
            const ubicacion = selectUbicacion instanceof HTMLSelectElement ? selectUbicacion.value : '';
            const estado = selectEstado instanceof HTMLSelectElement ? selectEstado.value : '';

            tbody.querySelectorAll('[data-fila-filtrable]').forEach((fila) => {
                if (!(fila instanceof HTMLElement)) {
                    return;
                }
                const coincideTexto = texto === '' || (fila.textContent || '').toLowerCase().includes(texto);
                const coincideUbicacion = ubicacion === '' || fila.getAttribute('data-ubicacion') === ubicacion;
                const coincideEstado = estado === '' || fila.getAttribute('data-estado') === estado;
                fila.classList.toggle('hidden', !(coincideTexto && coincideUbicacion && coincideEstado));
            });
        };

        inputTexto.addEventListener('input', aplicarFiltros);
        if (selectUbicacion instanceof HTMLSelectElement) {
            selectUbicacion.addEventListener('change', aplicarFiltros);
        }
        if (selectEstado instanceof HTMLSelectElement) {
            selectEstado.addEventListener('change', aplicarFiltros);
        }
    }

    // 2. Dinamismo de Entradas y Mermas (CU-06): alterna proveedor y vista previa de saldo 3FN.
    const selectTipoMov = document.getElementById('tipo_movimiento');
    const grupoProveedor = document.getElementById('grupo-proveedor');
    const selectProveedor = document.getElementById('id_proveedor_movimiento');
    const selectMatMov = document.getElementById('id_material_movimiento');
    const inputCantMov = document.getElementById('cantidad_movimiento');
    const alertaSaldoMov = document.getElementById('alerta-saldo-movimiento');
    const btnMov = document.getElementById('btn-registrar-movimiento');
    const formMov = document.getElementById('form-movimiento');

    const actualizarVistaPreviaMovimiento = () => {
        const prevUbicacion = document.getElementById('preview-ubicacion');
        const prevSaldo = document.getElementById('preview-saldo');
        const prevMinimo = document.getElementById('preview-minimo');
        const prevProyectado = document.getElementById('preview-proyectado');

        if (!(selectMatMov instanceof HTMLSelectElement) || !(selectTipoMov instanceof HTMLSelectElement)) {
            return;
        }

        const esEntrada = selectTipoMov.value === 'Entrada';
        if (grupoProveedor instanceof HTMLElement) {
            grupoProveedor.classList.toggle('hidden', !esEntrada);
        }
        if (selectProveedor instanceof HTMLSelectElement) {
            selectProveedor.required = esEntrada;
            if (!esEntrada) {
                selectProveedor.value = '';
            }
        }

        const opcion = selectMatMov.selectedOptions[0];
        if (!opcion || opcion.value === '') {
            if (prevUbicacion) prevUbicacion.textContent = '—';
            if (prevSaldo) prevSaldo.textContent = '—';
            if (prevMinimo) prevMinimo.textContent = '—';
            if (prevProyectado) prevProyectado.textContent = '—';
            if (alertaSaldoMov) alertaSaldoMov.classList.add('hidden');
            if (btnMov instanceof HTMLButtonElement) btnMov.disabled = false;
            return;
        }

        const ubicacion = opcion.getAttribute('data-ubicacion') || '—';
        const unidad = opcion.getAttribute('data-unidad') || '';
        const saldo = parseFloat(opcion.getAttribute('data-saldo') || '0');
        const minimo = parseFloat(opcion.getAttribute('data-minimo') || '0');
        const cantidad = inputCantMov instanceof HTMLInputElement ? parseFloat(inputCantMov.value || '0') : 0;
        const cantValida = Number.isFinite(cantidad) && cantidad > 0 ? cantidad : 0;
        const proyectado = esEntrada ? saldo + cantValida : saldo - cantValida;

        if (prevUbicacion) prevUbicacion.textContent = ubicacion;
        if (prevSaldo) prevSaldo.textContent = `${formatearNumero(saldo)} ${unidad}`;
        if (prevMinimo) prevMinimo.textContent = `${formatearNumero(minimo)} ${unidad}`;
        if (prevProyectado) prevProyectado.textContent = `${formatearNumero(proyectado)} ${unidad}`;

        const mermaInvalida = !esEntrada && cantValida > saldo;
        if (alertaSaldoMov) alertaSaldoMov.classList.toggle('hidden', !mermaInvalida);
        if (btnMov instanceof HTMLButtonElement) btnMov.disabled = mermaInvalida;
    };

    if (selectTipoMov instanceof HTMLSelectElement) {
        selectTipoMov.addEventListener('change', actualizarVistaPreviaMovimiento);
    }
    if (selectMatMov instanceof HTMLSelectElement) {
        selectMatMov.addEventListener('change', actualizarVistaPreviaMovimiento);
    }
    if (inputCantMov instanceof HTMLInputElement) {
        inputCantMov.addEventListener('input', actualizarVistaPreviaMovimiento);
    }
    if (formMov instanceof HTMLFormElement && selectTipoMov instanceof HTMLSelectElement) {
        formMov.addEventListener('submit', (evento) => {
            if (selectTipoMov.value === 'Merma' && !window.confirm('¿Confirma el registro de esta merma en el inventario?')) {
                evento.preventDefault();
            }
        });
    }

    // 3. Vista previa de saldo 3FN y validacion previa en Despachos al Taller (CU-07).
    const selectMatDesp = document.getElementById('id_material_despacho');
    const inputCantDesp = document.getElementById('cantidad_despacho');
    const alertaSaldoDesp = document.getElementById('alerta-saldo-despacho');
    const btnDesp = document.getElementById('btn-registrar-despacho');
    const formDesp = document.getElementById('form-despacho');

    const actualizarVistaPreviaDespacho = () => {
        const despUbicacion = document.getElementById('despacho-ubicacion');
        const despSaldo = document.getElementById('despacho-saldo');
        const despMinimo = document.getElementById('despacho-minimo');
        const despProyectado = document.getElementById('despacho-proyectado');

        if (!(selectMatDesp instanceof HTMLSelectElement)) {
            return;
        }

        const opcion = selectMatDesp.selectedOptions[0];
        if (!opcion || opcion.value === '') {
            if (despUbicacion) despUbicacion.textContent = '—';
            if (despSaldo) despSaldo.textContent = '—';
            if (despMinimo) despMinimo.textContent = '—';
            if (despProyectado) despProyectado.textContent = '—';
            if (alertaSaldoDesp) alertaSaldoDesp.classList.add('hidden');
            if (btnDesp instanceof HTMLButtonElement) btnDesp.disabled = false;
            return;
        }

        const ubicacion = opcion.getAttribute('data-ubicacion') || '—';
        const unidad = opcion.getAttribute('data-unidad') || '';
        const saldo = parseFloat(opcion.getAttribute('data-saldo') || '0');
        const minimo = parseFloat(opcion.getAttribute('data-minimo') || '0');
        const cantidad = inputCantDesp instanceof HTMLInputElement ? parseFloat(inputCantDesp.value || '0') : 0;
        const cantValida = Number.isFinite(cantidad) && cantidad > 0 ? cantidad : 0;
        const proyectado = saldo - cantValida;

        if (despUbicacion) despUbicacion.textContent = ubicacion;
        if (despSaldo) despSaldo.textContent = `${formatearNumero(saldo)} ${unidad}`;
        if (despMinimo) despMinimo.textContent = `${formatearNumero(minimo)} ${unidad}`;
        if (despProyectado) despProyectado.textContent = `${formatearNumero(proyectado)} ${unidad}`;

        const insuficiente = cantValida > saldo;
        if (alertaSaldoDesp) alertaSaldoDesp.classList.toggle('hidden', !insuficiente);
        if (btnDesp instanceof HTMLButtonElement) btnDesp.disabled = insuficiente;
    };

    if (selectMatDesp instanceof HTMLSelectElement) {
        selectMatDesp.addEventListener('change', actualizarVistaPreviaDespacho);
    }
    if (inputCantDesp instanceof HTMLInputElement) {
        inputCantDesp.addEventListener('input', actualizarVistaPreviaDespacho);
    }
    if (formDesp instanceof HTMLFormElement) {
        formDesp.addEventListener('submit', (evento) => {
            if (!window.confirm('¿Confirma el despacho de este material al taller de confección?')) {
                evento.preventDefault();
            }
        });
    }

    // 4. Confirmacion generica en formularios de devolucion (CU-08).
    document.querySelectorAll('form[data-confirmar]').forEach((form) => {
        if (!(form instanceof HTMLFormElement)) {
            return;
        }
        form.addEventListener('submit', (evento) => {
            const mensaje = form.getAttribute('data-confirmar') || '¿Confirma esta operación?';
            if (!window.confirm(mensaje)) {
                evento.preventDefault();
            }
        });
    });

    actualizarVistaPreviaMovimiento();
    actualizarVistaPreviaDespacho();
});
