@extends('layouts.app-gray')

@section('header', 'Depósitos y Efectivo por Recibir')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Resumen Ejecutivo -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6 border-l-4 border-green-500 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-green-700 uppercase">Total Pendiente</p>
                    <p class="text-3xl font-bold text-green-900 mt-2">${{ number_format($totalPendiente, 2) }}</p>
                    <p class="text-xs text-green-600 mt-1">{{ $countPendientes }} depósitos</p>
                </div>
                <div class="text-green-500">
                    <i class="fas fa-hand-holding-usd text-4xl opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 border-l-4 border-blue-500 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-700 uppercase">Total Recibido</p>
                    <p class="text-3xl font-bold text-blue-900 mt-2">${{ number_format($totalRecibido, 2) }}</p>
                    <p class="text-xs text-blue-600 mt-1">Este mes</p>
                </div>
                <div class="text-blue-500">
                    <i class="fas fa-check-circle text-4xl opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl p-6 border-l-4 border-red-500 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-red-700 uppercase">Vencidos</p>
                    <p class="text-3xl font-bold text-red-900 mt-2">{{ $countVencidos }}</p>
                    <p class="text-xs text-red-600 mt-1">Requieren atención</p>
                </div>
                <div class="text-red-500">
                    <i class="fas fa-exclamation-triangle text-4xl opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones y Filtros -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-800">Gestión de Depósitos</h3>
            <button onclick="mostrarModalNuevoDeposito()" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                <i class="fas fa-plus mr-2"></i>Nuevo Depósito
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Filtrar por Estado</label>
                <select id="filtro-estado" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="">Todos</option>
                    <option value="pendiente">Pendiente</option>
                    <option value="recibido">Recibido</option>
                    <option value="vencido">Vencido</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Filtrar por Tipo</label>
                <select id="filtro-tipo" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="">Todos</option>
                    <option value="deposito">Depósito</option>
                    <option value="efectivo">Efectivo</option>
                    <option value="transferencia">Transferencia</option>
                    <option value="cheque">Cheque</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Buscar Cliente</label>
                <input type="text" id="buscar-cliente" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Nombre del cliente...">
            </div>
            <div class="flex items-end">
                <button onclick="aplicarFiltros()" class="w-full px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                    <i class="fas fa-filter mr-2"></i>Filtrar
                </button>
            </div>
        </div>
    </div>

    <!-- Tabla de Depósitos -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        @if($depositos->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Concepto</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Monto</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha Esperada</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($depositos as $deposito)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900">{{ $deposito->concepto }}</div>
                                @if($deposito->notas)
                                    <div class="text-xs text-gray-500 mt-1">{{ Str::limit($deposito->notas, 50) }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">{{ $deposito->cliente ?? 'N/A' }}</td>
                            <td class="px-6 py-4">
                                @if($deposito->tipo === 'deposito')
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">Depósito</span>
                                @elseif($deposito->tipo === 'efectivo')
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Efectivo</span>
                                @elseif($deposito->tipo === 'transferencia')
                                    <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-semibold">Transferencia</span>
                                @else
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Cheque</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-semibold text-green-600">${{ number_format($deposito->monto, 2) }}</td>
                            <td class="px-6 py-4">{{ $deposito->fecha_esperada->format('d/m/Y') }}</td>
                            <td class="px-6 py-4">
                                @if($deposito->is_vencido)
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Vencido</span>
                                @elseif($deposito->estado === 'recibido')
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Recibido</span>
                                @else
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Pendiente</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    @if($deposito->estado === 'pendiente')
                                        <button onclick="marcarRecibido({{ $deposito->id }})" class="text-green-600 hover:text-green-800" title="Marcar como recibido">
                                            <i class="fas fa-check-circle"></i>
                                        </button>
                                    @endif
                                    <button onclick="editarDeposito({{ $deposito->id }})" class="text-blue-600 hover:text-blue-800" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="eliminarDeposito({{ $deposito->id }})" class="text-red-600 hover:text-red-800" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t border-gray-200">
                {{ $depositos->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">No hay depósitos registrados</p>
                <button onclick="mostrarModalNuevoDeposito()" class="mt-4 px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                    <i class="fas fa-plus mr-2"></i>Crear Primer Depósito
                </button>
            </div>
        @endif
    </div>
</div>

<script>
function aplicarFiltros() {
    // Implementar filtros
    console.log('Aplicando filtros...');
}

function mostrarModalNuevoDeposito() {
    // Implementar modal
    alert('Modal de nuevo depósito - Por implementar');
}

function marcarRecibido(id) {
    if(confirm('¿Marcar este depósito como recibido?')) {
        // Implementar
        console.log('Marcar recibido:', id);
    }
}

function editarDeposito(id) {
    console.log('Editar depósito:', id);
}

function eliminarDeposito(id) {
    if(confirm('¿Estás seguro de eliminar este depósito?')) {
        console.log('Eliminar depósito:', id);
    }
}
</script>
@endsection
