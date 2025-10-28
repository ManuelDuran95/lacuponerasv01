function aplicarFiltro() {
    const select = document.getElementById('filtroEmpresa');
    const empresaId = select.value;
    const empresas = document.querySelectorAll('[data-empresa-id]');
    const filtroInfo = document.getElementById('filtroInfo');
    const subtituloTabla = document.getElementById('subtituloTabla');
    const contadorEmpresas = document.getElementById('contadorEmpresas');

    let empresasVisibles = 0;
    let empresaNombre = 'Todas las empresas';

    empresas.forEach(empresa => {
        if (empresaId === 'todas' || empresa.getAttribute('data-empresa-id') === empresaId) {
            empresa.style.display = '';
            empresasVisibles++;

            if (empresaId !== 'todas' && empresa.getAttribute('data-empresa-id') === empresaId) {
                // Obtener el nombre de la empresa filtrada
                const nombreEmpresa = empresa.querySelector('.text-sm.font-medium').textContent;
                empresaNombre = nombreEmpresa;
            }
        } else {
            empresa.style.display = 'none';
        }
    });

    // Actualizar textos informativos
    filtroInfo.textContent = empresaNombre;
    subtituloTabla.textContent = empresaId === 'todas'
        ? 'Mostrando todas las empresas'
        : `Mostrando: ${empresaNombre}`;
    contadorEmpresas.textContent = empresasVisibles + ' empresa' + (empresasVisibles !== 1 ? 's' : '');
}

function limpiarFiltro() {
    document.getElementById('filtroEmpresa').value = 'todas';
    aplicarFiltro();
}

// Inicializar el filtro al cargar la página
document.addEventListener('DOMContentLoaded', function () {
    aplicarFiltro();
});



////Aprobación y Rechazo de Empresas////
let empresaSeleccionadaId = null;

function mostrarModalAprobar(empresaId, empresaNombre) {
    empresaSeleccionadaId = empresaId;
    document.getElementById('textoAprobar').textContent =
        `¿Estás seguro de que deseas aprobar "${empresaNombre}"?`;
    document.getElementById('modalAprobar').classList.remove('hidden');
}

function mostrarModalRechazar(empresaId, empresaNombre) {
    empresaSeleccionadaId = empresaId;
    document.getElementById('textoRechazar').textContent =
        `¿Estás seguro de que deseas rechazar "${empresaNombre}"?`;
    document.getElementById('modalRechazar').classList.remove('hidden');
}

function cerrarModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
    empresaSeleccionadaId = null;
}

function aprobarEmpresa() {
    const comision = document.getElementById('comision').value;

    if (!comision || comision < 0 || comision > 100) {
        alert('Por favor ingresa un porcentaje de comisión válido (0-100%).');
        return;
    }

    // Enviar solicitud de aprobación
    fetch(`/admin/empresas/${empresaSeleccionadaId}/aprobar`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            porcentaje_comision: comision
        })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error al aprobar la empresa: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al procesar la solicitud');
        });
}

function rechazarEmpresa() {
    const razonRechazo = document.getElementById('razonRechazo').value;

    // Enviar solicitud de rechazo
    fetch(`/admin/empresas/${empresaSeleccionadaId}/rechazar`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            razon_rechazo: razonRechazo
        })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error al rechazar la empresa: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al procesar la solicitud');
        });
}


// Cerrar modal al hacer clic fuera
window.onclick = function (event) {
    const modalAprobar = document.getElementById('modalAprobar');
    const modalRechazar = document.getElementById('modalRechazar');

    if (event.target === modalAprobar) {
        cerrarModal('modalAprobar');
    }
    if (event.target === modalRechazar) {
        cerrarModal('modalRechazar');
    }
}
