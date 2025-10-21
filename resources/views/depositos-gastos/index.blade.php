@extends('layouts.app-gray')

@section('header', 'Sistema de Depósitos y Gastos por Realizar')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Resumen Financiero Ejecutivo -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Saldo Actual en Bancos -->
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 border-l-4 border-blue-500 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-700 uppercase">Saldo Actual Bancos</p>
                    <p class="text-3xl font-bold text-blue-900 mt-2">${{ number_format($saldoActualBancos, 2) }}</p>
                    <p class="text-xs text-blue-600 mt-1">Disponible ahora</p>
                </div>
                <div class="text-blue-500">
                    <i class="fas fa-university text-4xl opacity-50"></i>
                </div>
            </div>
        </div>

        <!-- Depósitos por Recibir -->
        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6 border-l-4 border-green-500 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-green-700 uppercase">Ingresos por Recibir</p>
                    <p class="text-3xl font-bold text-green-900 mt-2">+${{ number_format($totalDepositosPendientes, 2) }}</p>
                    <p class="text-xs text-green-600 mt-1">{{ $depositosPendientes->count() }} pendientes</p>
                    @if($depositosVencidos > 0)
                        <p class="text-xs text-red-600 mt-1 font-semibold">⚠️ {{ $depositosVencidos }} vencidos</p>
                    @endif
                </div>
                <div class="text-green-500">
                    <i class="fas fa-hand-holding-usd text-4xl opacity-50"></i>
                </div>
            </div>
        </div>

        <!-- Pagos por Realizar -->
        <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl p-6 border-l-4 border-red-500 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-red-700 uppercase">Gastos por Pagar</p>
                    <p class="text-3xl font-bold text-red-900 mt-2">-${{ number_format($totalPagosPendientes, 2) }}</p>
                    <p class="text-xs text-red-600 mt-1">{{ $pagosPendientes->count() }} pendientes</p>
                    @if($pagosVencidos > 0)
                        <p class="text-xs text-red-700 mt-1 font-semibold">⚠️ {{ $pagosVencidos }} vencidos</p>
                    @endif
                </div>
                <div class="text-red-500">
                    <i class="fas fa-file-invoice-dollar text-4xl opacity-50"></i>
                </div>
            </div>
        </div>

        <!-- Saldo Final Proyectado -->
        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-6 border-l-4 border-purple-500 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-purple-700 uppercase">Saldo Final Proyectado</p>
                    <p class="text-3xl font-bold {{ $saldoFinalProyectado >= 0 ? 'text-purple-900' : 'text-red-900' }} mt-2">
                        ${{ number_format($saldoFinalProyectado, 2) }}
                    </p>
                    <p class="text-xs {{ $saldoFinalProyectado >= 0 ? 'text-purple-600' : 'text-red-600' }} mt-1">
                        {{ $saldoFinalProyectado >= 0 ? 'Positivo' : 'Negativo' }}
                    </p>
                </div>
                <div class="{{ $saldoFinalProyectado >= 0 ? 'text-purple-500' : 'text-red-500' }}">
                    <i class="fas fa-chart-line text-4xl opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Fórmula Visual del Cálculo -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
        <h3 class="text-lg font-bold text-gray-800 mb-4">
            <i class="fas fa-calculator mr-2 text-purple-500"></i>
            Proyección Financiera
        </h3>
        <div class="flex items-center justify-center gap-4 text-center">
            <div class="flex-1">
                <div class="text-sm text-gray-600 mb-1">Saldo Actual</div>
                <div class="text-2xl font-bold text-blue-600">${{ number_format($saldoActualBancos, 2) }}</div>
            </div>
            <div class="text-2xl text-gray-400">+</div>
            <div class="flex-1">
                <div class="text-sm text-gray-600 mb-1">Ingresos por Recibir</div>
                <div class="text-2xl font-bold text-green-600">${{ number_format($totalDepositosPendientes, 2) }}</div>
            </div>
            <div class="text-2xl text-gray-400">-</div>
            <div class="flex-1">
                <div class="text-sm text-gray-600 mb-1">Gastos por Pagar</div>
                <div class="text-2xl font-bold text-red-600">${{ number_format($totalPagosPendientes, 2) }}</div>
            </div>
            <div class="text-2xl text-gray-400">=</div>
            <div class="flex-1 bg-purple-50 rounded-lg p-4 border-2 border-purple-300">
                <div class="text-sm text-gray-600 mb-1">Saldo Final</div>
                <div class="text-3xl font-bold {{ $saldoFinalProyectado >= 0 ? 'text-purple-600' : 'text-red-600' }}">
                    ${{ number_format($saldoFinalProyectado, 2) }}
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs de Navegación -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px">
                <button onclick="switchTab('depositos')" id="tab-depositos" class="tab-button active flex-1 py-4 px-6 text-center border-b-2 font-medium text-sm">
                    <i class="fas fa-hand-holding-usd mr-2"></i>
                    Depósitos por Recibir
                    <span class="ml-2 px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">{{ $depositosPendientes->count() }}</span>
                </button>
                <button onclick="switchTab('pagos')" id="tab-pagos" class="tab-button flex-1 py-4 px-6 text-center border-b-2 font-medium text-sm">
                    <i class="fas fa-file-invoice-dollar mr-2"></i>
                    Pagos por Realizar
                    <span class="ml-2 px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">{{ $pagosPendientes->count() }}</span>
                </button>
            </nav>
        </div>

        <!-- Tab Content: Depósitos -->
        <div id="content-depositos" class="tab-content p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800">Depósitos y Efectivo Pendientes</h3>
                <a href="{{ url('/depositos-por-recibir') }}" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                    <i class="fas fa-arrow-right mr-2"></i>Ver Todos
                </a>
            </div>

            @if($depositosPendientes->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Concepto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Monto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha Esperada</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($depositosPendientes->take(10) as $deposito)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">{{ $deposito->concepto }}</td>
                                <td class="px-6 py-4">{{ $deposito->cliente ?? 'N/A' }}</td>
                                <td class="px-6 py-4 font-semibold text-green-600">${{ number_format($deposito->monto, 2) }}</td>
                                <td class="px-6 py-4">{{ $deposito->fecha_esperada->format('d/m/Y') }}</td>
                                <td class="px-6 py-4">
                                    @if($deposito->is_vencido)
                                        <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Vencido</span>
                                    @else
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Pendiente</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">No hay depósitos pendientes</p>
                </div>
            @endif
        </div>

        <!-- Tab Content: Pagos -->
        <div id="content-pagos" class="tab-content hidden p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800">Pagos y Gastos Pendientes</h3>
                <a href="{{ url('/pagos-por-realizar') }}" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                    <i class="fas fa-arrow-right mr-2"></i>Ver Todos
                </a>
            </div>

            @if($pagosPendientes->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Concepto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Proveedor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Monto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha Vencimiento</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($pagosPendientes->take(10) as $pago)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">{{ $pago->concepto }}</td>
                                <td class="px-6 py-4">{{ $pago->proveedor ?? 'N/A' }}</td>
                                <td class="px-6 py-4 font-semibold text-red-600">${{ number_format($pago->total, 2) }}</td>
                                <td class="px-6 py-4">{{ $pago->fecha_vencimiento ? $pago->fecha_vencimiento->format('d/m/Y') : 'N/A' }}</td>
                                <td class="px-6 py-4">
                                    @if($pago->estado === 'vencido')
                                        <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Vencido</span>
                                    @else
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Pendiente</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">No hay pagos pendientes</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .tab-button {
        color: #6b7280;
        border-color: transparent;
        transition: all 0.2s;
    }

    .tab-button:hover {
        color: #374151;
        border-color: #e5e7eb;
    }

    .tab-button.active {
        color: #3b82f6;
        border-color: #3b82f6;
    }
</style>

<script>
function switchTab(tab) {
    // Remover clase active de todos los botones
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('active');
    });

    // Ocultar todos los contenidos
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });

    // Activar tab seleccionado
    document.getElementById('tab-' + tab).classList.add('active');
    document.getElementById('content-' + tab).classList.remove('hidden');
}
</script>
@endsection
