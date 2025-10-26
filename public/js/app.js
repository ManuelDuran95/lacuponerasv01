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
        document.addEventListener('DOMContentLoaded', function() {
            aplicarFiltro();
        });