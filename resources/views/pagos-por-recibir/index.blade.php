@extends('layouts.app-gray')

@section('header', 'Pagos por Recibir')

@section('content')
<div class="max-w-full mx-auto px-4">
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-hand-holding-usd mr-2 text-green-600"></i>
                    Pagos por Recibir
                </h2>
                <p class="text-gray-600 mt-1">Gestión de pagos pendientes de recibir</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('pagos-por-recibir.create') }}"
                   class="px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-semibold shadow-lg">
                    <i class="fas fa-plus mr-2"></i>
                    Nuevo Pago por Recibir
                </a>
            </div>
        </div>

        <!-- Estadísticas rápidas -->
        @if(isset($stats))
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg p-4 text-white">
                <p class="text-blue-100 text-sm mb-1">Total Pendiente</p>
                <p class="text-2xl font-bold">${{ number_format($stats['total_pendiente'] ?? 0, 2) }}</p>
            </div>
            <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg p-4 text-white">
                <p class="text-green-100 text-sm mb-1">Total Recibido</p>
                <p class="text-2xl font-bold">${{ number_format($stats['total_recibido'] ?? 0, 2) }}</p>
            </div>
            <div class="bg-gradient-to-br from-yellow-500 to-orange-600 rounded-lg p-4 text-white">
                <p class="text-yellow-100 text-sm mb-1">Pagos Vencidos</p>
                <p class="text-2xl font-bold">{{ $stats['vencidos'] ?? 0 }}</p>
            </div>
            <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-lg p-4 text-white">
                <p class="text-purple-100 text-sm mb-1">Pagos Pendientes</p>
                <p class="text-2xl font-bold">{{ $stats['pendientes'] ?? 0 }}</p>
            </div>
        </div>
        @endif

        <!-- Filtros -->
        <form method="GET" class="bg-gray-50 rounded-lg p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Cliente</label>
                    <input type="text" name="cliente" value="{{ request('cliente') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                           placeholder="Buscar cliente...">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Estado</label>
                    <select name="estado" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="">Todos</option>
                        <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="parcial" {{ request('estado') == 'parcial' ? 'selected' : '' }}>Parcial</option>
                        <option value="recibido" {{ request('estado') == 'recibido' ? 'selected' : '' }}>Recibido</option>
                        <option value="vencido" {{ request('estado') == 'vencido' ? 'selected' : '' }}>Vencido</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Prioridad</label>
                    <select name="prioridad" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="">Todas</option>
                        <option value="1" {{ request('prioridad') == '1' ? 'selected' : '' }}>Alta (1)</option>
                        <option value="2" {{ request('prioridad') == '2' ? 'selected' : '' }}>Media-Alta (2)</option>
                        <option value="3" {{ request('prioridad') == '3' ? 'selected' : '' }}>Media (3)</option>
                        <option value="4" {{ request('prioridad') == '4' ? 'selected' : '' }}>Media-Baja (4)</option>
                        <option value="5" {{ request('prioridad') == '5' ? 'selected' : '' }}>Baja (5)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Desde</label>
                    <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Hasta</label>
                    <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
            </div>
            <div class="flex gap-3 mt-4">
                <button type="submit" class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                    <i class="fas fa-filter mr-2"></i>Filtrar
                </button>
                <a href="{{ route('pagos-por-recibir.index') }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                    <i class="fas fa-times mr-2"></i>Limpiar
                </a>
            </div>
        </form>
    </div>

    <!-- Tabla de pagos -->
    @if($pagos->count() > 0)
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-100 to-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Fecha Esperada</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Cliente</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Concepto</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Cuenta Destino</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase">Prioridad</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase">Monto Total</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase">Recibido</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase">Pendiente</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase">Estado</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($pagos as $pago)
                    <tr class="hover:bg-gray-50 {{ $pago->estado == 'vencido' ? 'bg-red-50' : '' }}">
                        <td class="px-4 py-3 text-sm">
                            {{ $pago->fecha_esperada->format('d/m/Y') }}
                            @if($pago->diasRestantes() !== null)
                                <br>
                                <span class="text-xs {{ $pago->diasRestantes() < 0 ? 'text-red-600 font-bold' : 'text-gray-500' }}">
                                    {{ $pago->diasRestantes() < 0 ? 'Vencido hace ' . abs($pago->diasRestantes()) : 'Faltan ' . $pago->diasRestantes() }} días
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm font-semibold">{{ $pago->cliente ?? 'Sin especificar' }}</td>
                        <td class="px-4 py-3 text-sm">{{ Str::limit($pago->concepto, 40) }}</td>
                        <td class="px-4 py-3 text-sm">
                            {{ $pago->cuentaBancaria->nombre ?? 'Sin asignar' }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                @if($pago->prioridad == 1) bg-red-100 text-red-800
                                @elseif($pago->prioridad == 2) bg-orange-100 text-orange-800
                                @elseif($pago->prioridad == 3) bg-yellow-100 text-yellow-800
                                @elseif($pago->prioridad == 4) bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ $pago->prioridad }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-gray-700">
                            ${{ number_format($pago->monto, 2) }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-green-600">
                            ${{ number_format($pago->monto_recibido, 2) }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-red-600">
                            ${{ number_format($pago->monto_pendiente, 2) }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($pago->estado == 'recibido') bg-green-100 text-green-800
                                @elseif($pago->estado == 'parcial') bg-blue-100 text-blue-800
                                @elseif($pago->estado == 'vencido') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($pago->estado) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-2">
                                @if($pago->estado != 'recibido')
                                <button onclick="marcarRecibido({{ $pago->id }})"
                                        class="px-3 py-1 bg-green-500 text-white rounded text-xs hover:bg-green-600 transition"
                                        title="Marcar como recibido">
                                    <i class="fas fa-check"></i>
                                </button>
                                @endif
                                <a href="{{ route('pagos-por-recibir.edit', $pago) }}"
                                   class="px-3 py-1 bg-blue-500 text-white rounded text-xs hover:bg-blue-600 transition">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('pagos-por-recibir.destroy', $pago) }}" method="POST" class="inline"
                                      onsubmit="return confirm('¿Eliminar este pago?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded text-xs hover:bg-red-600 transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-100">
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-right font-bold text-gray-700">TOTALES:</td>
                        <td class="px-4 py-3 text-right font-bold text-gray-700">
                            ${{ number_format($pagos->sum('monto'), 2) }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-green-600">
                            ${{ number_format($pagos->sum('monto_recibido'), 2) }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-red-600">
                            ${{ number_format($pagos->sum('monto_pendiente'), 2) }}
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="p-4 border-t border-gray-200">
            {{ $pagos->links() }}
        </div>
    </div>
    @else
    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
        <p class="text-gray-500 text-lg">No hay pagos por recibir registrados</p>
        <a href="{{ route('pagos-por-recibir.create') }}"
           class="mt-4 inline-block px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
            <i class="fas fa-plus mr-2"></i>Crear Primer Pago
        </a>
    </div>
    @endif
</div>

<!-- Modal para marcar como recibido -->
<div id="modalMarcarRecibido" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Marcar Pago como Recibido</h3>
            <form id="formMarcarRecibido" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Monto Recibido</label>
                    <input type="number" name="monto_recibido" step="0.01" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Fecha de Recepción</label>
                    <input type="date" name="fecha_recibida" value="{{ date('Y-m-d') }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Notas (Opcional)</label>
                    <textarea name="notas_recepcion" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">
                        Confirmar
                    </button>
                    <button type="button" onclick="cerrarModal()" class="flex-1 px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function marcarRecibido(pagoId) {
    const modal = document.getElementById('modalMarcarRecibido');
    const form = document.getElementById('formMarcarRecibido');
    form.action = `/pagos-por-recibir/${pagoId}/marcar-recibido`;
    modal.classList.remove('hidden');
}

function cerrarModal() {
    document.getElementById('modalMarcarRecibido').classList.add('hidden');
}

// Cerrar modal al hacer clic fuera
document.getElementById('modalMarcarRecibido').addEventListener('click', function(e) {
    if (e.target === this) {
        cerrarModal();
    }
});
</script>
@endsection
