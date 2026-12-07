// Eventos de la interfaz: validar formularios, confirmar eliminaciones y calcular el plan.
document.addEventListener('DOMContentLoaded', function () {

    const formulariosValidar = document.querySelectorAll('form.needs-validation');
    formulariosValidar.forEach(function (formulario) {
        formulario.addEventListener('submit', function (evento) {
            if (!formulario.checkValidity()) {
                evento.preventDefault();
                evento.stopPropagation();
            }
            formulario.classList.add('was-validated');
        });
    });

    const formulariosEliminar = document.querySelectorAll('.form-eliminar');
    formulariosEliminar.forEach(function (formulario) {
        formulario.addEventListener('submit', function (evento) {
            let mensaje = formulario.getAttribute('data-mensaje');
            if (!mensaje) {
                mensaje = '¿Está seguro de eliminar este registro?';
            }
            if (!confirm(mensaje)) {
                evento.preventDefault();
            }
        });
    });

    const selectCliente = document.getElementById('cliente_id');
    if (selectCliente && selectCliente.getAttribute('data-recargar')) {
        selectCliente.addEventListener('change', function () {
            if (selectCliente.value) {
                window.location.href = selectCliente.getAttribute('data-recargar') + '?cliente_id=' + selectCliente.value;
            }
        });
    }

    const selectPlan = document.getElementById('tipo_id');

    function formatear(fecha) {
        let d = fecha.getDate();
        let m = fecha.getMonth() + 1;
        if (d < 10) { d = '0' + d; }
        if (m < 10) { m = '0' + m; }
        return d + '/' + m + '/' + fecha.getFullYear();
    }

    function actualizarPlan(cambiarMonto) {
        const opcion = selectPlan.options[selectPlan.selectedIndex];
        if (!opcion || !opcion.getAttribute('data-dias')) {
            return;
        }
        if (cambiarMonto) {
            document.getElementById('monto').value = opcion.getAttribute('data-precio');
        }
        const inicio = selectPlan.getAttribute('data-inicio');
        const textoFin = document.getElementById('fechaFin');
        if (inicio && textoFin) {
            const partes = inicio.split('-');
            const fecha = new Date(partes[0], partes[1] - 1, partes[2]);
            fecha.setDate(fecha.getDate() + parseInt(opcion.getAttribute('data-dias')) - 1);
            textoFin.textContent = formatear(fecha);
        }
    }

    if (selectPlan) {
        selectPlan.addEventListener('change', function () {
            actualizarPlan(true);
        });
        actualizarPlan(false);
    }
});
