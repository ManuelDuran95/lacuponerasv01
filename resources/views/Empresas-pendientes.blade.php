<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Aprobación de Empresas') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Estadísticas -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 text-2xl">
                            ⏳
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Solicitudes Pendientes</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $empresasPendientes->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 text-2xl">
                            ✅
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Empresas Aprobadas</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $empresasAprobadas }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 text-2xl">
                            ❌
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Empresas Rechazadas</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $empresasRechazadas }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de Empresas Pendientes -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Solicitudes Pendientes de Revisión</h3>
                    <p class="text-sm text-gray-500 mt-1">Revisa y aprueba o rechaza las solicitudes de nuevas empresas</p>
                </div>

                @if($empresasPendientes->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Empresa
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Información de Contacto
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Fecha de Solicitud
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($empresasPendientes as $empresa)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $empresa->nombre }}</div>
                                            <div class="text-sm text-gray-500">NIT: {{ $empresa->nit }}</div>
                                            <div class="text-xs text-gray-400 mt-1">Dirección: {{ $empresa->direccion }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            <div class="flex items-center mb-1">
                                                <span class="text-gray-400 mr-2">📧</span>
                                                {{ $empresa->correo }}
                                            </div>
                                            <div class="flex items-center">
                                                <span class="text-gray-400 mr-2">📞</span>
                                                {{ $empresa->telefono }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ $empresa->creado_en->format('d/m/Y') }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $empresa->creado_en->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <!-- Botón Aprobar -->
                                            <button onclick="mostrarModalAprobar({{ $empresa->id }}, '{{ $empresa->nombre }}')" 
                                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-xs transition duration-200">
                                                Aprobar
                                            </button>
                                            
                                            <!-- Botón Rechazar -->
                                            <button onclick="mostrarModalRechazar({{ $empresa->id }}, '{{ $empresa->nombre }}')" 
                                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-xs transition duration-200">
                                                Rechazar
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-8 text-center">
                        <div class="text-gray-400 text-6xl mb-4">📋</div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No hay solicitudes pendientes</h3>
                        <p class="text-gray-500">Todas las solicitudes han sido revisadas.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <!-- Modal para Aprobar Empresa -->
    <div id="modalAprobar" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                    <span class="text-green-600 text-xl">✅</span>
                </div>
                <div class="mt-3 text-center">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Aprobar Empresa</h3>
                    <div class="mt-2">
                        <p class="text-sm text-gray-500" id="textoAprobar">
                            ¿Estás seguro de que deseas aprobar esta empresa?
                        </p>
                        <div class="mt-4">
                            <label for="comision" class="block text-sm font-medium text-gray-700 text-left">
                                Porcentaje de Comisión:
                            </label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <input type="number" 
                                       id="comision" 
                                       name="comision"
                                       min="0" 
                                       max="100" 
                                       step="0.01"
                                       class="focus:ring-blue-500 focus:border-blue-500 block w-full pr-12 sm:text-sm border-gray-300 rounded-md"
                                       placeholder="15.00">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">%</span>
                                </div>
                            </div>
                            <p class="mt-1 text-xs text-gray-500 text-left">
                                Este porcentaje se aplicará a cada cupón vendido por la empresa.
                            </p>
                        </div>
                    </div>
                    <div class="flex justify-between mt-4">
                        <button onclick="cerrarModal('modalAprobar')" 
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md text-sm">
                            Cancelar
                        </button>
                        <button onclick="aprobarEmpresa()" 
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm">
                            Confirmar Aprobación
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Rechazar Empresa -->
    <div id="modalRechazar" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <span class="text-red-600 text-xl">❌</span>
                </div>
                <div class="mt-3 text-center">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Rechazar Empresa</h3>
                    <div class="mt-2">
                        <p class="text-sm text-gray-500" id="textoRechazar">
                            ¿Estás seguro de que deseas rechazar esta empresa?
                        </p>
                        <div class="mt-4">
                            <label for="razonRechazo" class="block text-sm font-medium text-gray-700 text-left">
                                Razón del rechazo (opcional):
                            </label>
                            <textarea id="razonRechazo" 
                                      name="razonRechazo"
                                      rows="3"
                                      class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                                      placeholder="Motivo del rechazo..."></textarea>
                        </div>
                    </div>
                    <div class="flex justify-between mt-4">
                        <button onclick="cerrarModal('modalRechazar')" 
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md text-sm">
                            Cancelar
                        </button>
                        <button onclick="rechazarEmpresa()" 
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm">
                            Confirmar Rechazo
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <script src ="/js/app.js"></script>

</x-app-layout>