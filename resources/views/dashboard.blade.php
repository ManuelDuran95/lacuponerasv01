<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard Administrador') }}
            </h2>
            <a href="{{ route('admin.empresas.pendientes') }}" 
               class="bg-gray-300 hover:bg-gray-400 text-black px-4 py-2 rounded-md transition duration-200 flex items-center font-semibold">
                <span class="mr-2">⏳</span>
                Aprobar Empresas
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Filtros -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Filtros</h3>
                        <p class="text-sm text-gray-500">Filtra los reportes por empresa específica</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <select id="filtroEmpresa" class="block w-full md:w-64 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="todas">Todas las empresas</option>
                            <option value="1">Restaurante "El Torito"</option>
                            <option value="2">Spa & Bienestar</option>
                            <option value="3">Aventura Extrema</option>
                            <option value="4">Cine Tropical</option>
                            <option value="5">Tienda Moda</option>
                        </select>
                        <button onclick="aplicarFiltro()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition duration-200">
                            Aplicar Filtro
                        </button>
                        <button onclick="limpiarFiltro()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition duration-200">
                            Limpiar
                        </button>
                    </div>
                </div>
            </div>

            <!-- Estadísticas Rápidas -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <!-- Total Ganancias -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 text-2xl">
                            💰
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Ganancias Totales</p>
                            <p class="text-2xl font-semibold text-gray-900">$12,458.75</p>
                            <p class="text-xs text-gray-400 mt-1" id="filtroInfo">Todas las empresas</p>
                        </div>
                    </div>
                </div>

                <!-- Total Ventas -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 text-2xl">
                            📊
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Ventas Totales</p>
                            <p class="text-2xl font-semibold text-gray-900">$84,320.50</p>
                            <p class="text-xs text-gray-400 mt-1">Periodo actual</p>
                        </div>
                    </div>
                </div>

                <!-- Total Cupones -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-purple-500">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 text-2xl">
                            🎫
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Cupones Vendidos</p>
                            <p class="text-2xl font-semibold text-gray-900">1,247</p>
                            <p class="text-xs text-gray-400 mt-1">Total acumulado</p>
                        </div>
                    </div>
                </div>

                <!-- Total Empresas -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-orange-500">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 text-2xl">
                            🏢
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Empresas Activas</p>
                            <p class="text-2xl font-semibold text-gray-900">28</p>
                            <p class="text-xs text-gray-400 mt-1">24 aprobadas • 4 pendientes</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reporte por Empresas -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Reporte por Empresas</h3>
                        <p class="text-sm text-gray-500 mt-1" id="subtituloTabla">Mostrando todas las empresas</p>
                    </div>
                    <div class="text-sm text-gray-500">
                        <span id="contadorEmpresas">5 empresas</span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Empresa
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Cupones Vendidos
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Ventas Brutas
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Ganancia Plataforma
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Comisión
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="tablaEmpresas">
                            <!-- Empresa 1 -->
                            <tr class="hover:bg-gray-50" data-empresa-id="1">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">Restaurante "El Torito"</div>
                                        <div class="text-sm text-gray-500">Comida y Bebidas</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-semibold">324</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">$18,245.00</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-green-600">$2,735.25</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">15%</div>
                                </td>
                            </tr>

                            <!-- Empresa 2 -->
                            <tr class="hover:bg-gray-50" data-empresa-id="2">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">Spa & Bienestar</div>
                                        <div class="text-sm text-gray-500">Salud y Belleza</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-semibold">287</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">$22,150.00</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-green-600">$3,322.50</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">15%</div>
                                </td>
                            </tr>

                            <!-- Empresa 3 -->
                            <tr class="hover:bg-gray-50" data-empresa-id="3">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">Aventura Extrema</div>
                                        <div class="text-sm text-gray-500">Turismo y Aventura</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-semibold">156</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">$15,680.00</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-green-600">$2,352.00</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">15%</div>
                                </td>
                            </tr>

                            <!-- Empresa 4 -->
                            <tr class="hover:bg-gray-50" data-empresa-id="4">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">Cine Tropical</div>
                                        <div class="text-sm text-gray-500">Entretenimiento</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-semibold">198</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">$8,920.50</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-green-600">$1,338.08</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">15%</div>
                                </td>
                            </tr>

                            <!-- Empresa 5 -->
                            <tr class="hover:bg-gray-50" data-empresa-id="5">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">Tienda Moda</div>
                                        <div class="text-sm text-gray-500">Moda y Ropa</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-semibold">132</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">$12,450.00</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-green-600">$1,867.50</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">15%</div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Gráficos o Estadísticas Adicionales -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Top Empresas -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">🏆 Top 5 Empresas por Ganancia</h3>
                    <div class="space-y-4" id="topEmpresas">
                        <div class="flex justify-between items-center pb-3 border-b border-gray-100" data-empresa-id="2">
                            <div class="flex items-center">
                                <span class="text-lg">🥇</span>
                                <span class="ml-2 text-sm font-medium text-gray-700">Spa & Bienestar</span>
                            </div>
                            <span class="text-sm font-semibold text-green-600">$3,322.50</span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b border-gray-100" data-empresa-id="1">
                            <div class="flex items-center">
                                <span class="text-lg">🥈</span>
                                <span class="ml-2 text-sm font-medium text-gray-700">Restaurante "El Torito"</span>
                            </div>
                            <span class="text-sm font-semibold text-green-600">$2,735.25</span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b border-gray-100" data-empresa-id="3">
                            <div class="flex items-center">
                                <span class="text-lg">🥉</span>
                                <span class="ml-2 text-sm font-medium text-gray-700">Aventura Extrema</span>
                            </div>
                            <span class="text-sm font-semibold text-green-600">$2,352.00</span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b border-gray-100" data-empresa-id="5">
                            <div class="flex items-center">
                                <span class="text-lg">4</span>
                                <span class="ml-3 text-sm font-medium text-gray-700">Tienda Moda</span>
                            </div>
                            <span class="text-sm font-semibold text-green-600">$1,867.50</span>
                        </div>
                        <div class="flex justify-between items-center" data-empresa-id="4">
                            <div class="flex items-center">
                                <span class="text-lg">5</span>
                                <span class="ml-3 text-sm font-medium text-gray-700">Cine Tropical</span>
                            </div>
                            <span class="text-sm font-semibold text-green-600">$1,338.08</span>
                        </div>
                    </div>
                </div>

                <!-- Resumen General -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">📈 Resumen del Sistema</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                            <span class="text-sm text-gray-600">Empresas Aprobadas:</span>
                            <span class="text-sm font-medium text-green-600">24</span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                            <span class="text-sm text-gray-600">Empresas Pendientes:</span>
                            <span class="text-sm font-medium text-yellow-600">4</span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                            <span class="text-sm text-gray-600">Ofertas Activas:</span>
                            <span class="text-sm font-medium text-blue-600">35</span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                            <span class="text-sm text-gray-600">Total Transacciones:</span>
                            <span class="text-sm font-medium text-purple-600">892</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Usuarios Registrados:</span>
                            <span class="text-sm font-medium text-indigo-600">1,247</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src ="/js/app.js"></script>

    
</x-app-layout>