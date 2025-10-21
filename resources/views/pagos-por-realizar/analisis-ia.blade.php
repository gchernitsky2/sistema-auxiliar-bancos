@extends('layouts.app-gray')

@section('header', 'Análisis IA - Optimización de Pagos')

@section('content')
<div class="max-w-full mx-auto px-4">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl shadow-lg p-6 mb-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold mb-2">
                    <i class="fas fa-brain mr-3"></i>
                    Análisis Inteligente de Pagos
                </h2>
                <p class="text-purple-100">Optimización automática basada en flujo de caja y prioridades</p>
            </div>
            <a href="{{ route('pagos-por-realizar.index') }}"
               class="px-6 py-3 bg-white text-purple-600 rounded-lg hover:bg-purple-50 transition font-semibold shadow-lg">
                <i class="fas fa-arrow-left mr-2"></i>
                Volver a Pagos
            </a>
        </div>
    </div>

    <!-- Resumen Ejecutivo -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Liquidez Actual</p>
                    <p class="text-2xl font-bold {{ $analisis['liquidez']['ratio'] > 1.5 ? 'text-green-600' : ($analisis['liquidez']['ratio'] > 1 ? 'text-yellow-600' : 'text-red-600') }}">
                        {{ number_format($analisis['liquidez']['ratio'], 2) }}x
                    </p>
                </div>
                <i class="fas fa-tint text-4xl {{ $analisis['liquidez']['ratio'] > 1.5 ? 'text-green-300' : ($analisis['liquidez']['ratio'] > 1 ? 'text-yellow-300' : 'text-red-300') }}"></i>
            </div>
            <div class="mt-3 pt-3 border-t border-gray-200">
                <p class="text-xs text-gray-500">
                    {{ $analisis['liquidez']['estado'] }}
                </p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Saldo Disponible</p>
                    <p class="text-2xl font-bold text-blue-600">
                        ${{ number_format($analisis['saldo_total'], 2) }}
                    </p>
                </div>
                <i class="fas fa-wallet text-4xl text-blue-300"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Pagos Pendientes</p>
                    <p class="text-2xl font-bold text-red-600">
                        ${{ number_format($analisis['total_pendiente'], 2) }}
                    </p>
                </div>
                <i class="fas fa-money-bill-wave text-4xl text-red-300"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Ingresos Esperados</p>
                    <p class="text-2xl font-bold text-green-600">
                        ${{ number_format($analisis['total_por_recibir'], 2) }}
                    </p>
                </div>
                <i class="fas fa-arrow-down text-4xl text-green-300"></i>
            </div>
        </div>
    </div>

    <!-- Recomendaciones IA -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
            Recomendaciones Inteligentes
        </h3>

        <div class="space-y-4">
            @foreach($recomendaciones as $recomendacion)
            <div class="flex items-start gap-4 p-4 rounded-lg {{ $recomendacion['tipo'] == 'urgente' ? 'bg-red-50 border-l-4 border-red-500' : ($recomendacion['tipo'] == 'advertencia' ? 'bg-yellow-50 border-l-4 border-yellow-500' : 'bg-green-50 border-l-4 border-green-500') }}">
                <i class="fas {{ $recomendacion['tipo'] == 'urgente' ? 'fa-exclamation-triangle text-red-600' : ($recomendacion['tipo'] == 'advertencia' ? 'fa-exclamation-circle text-yellow-600' : 'fa-check-circle text-green-600') }} text-2xl mt-1"></i>
                <div class="flex-1">
                    <h4 class="font-bold {{ $recomendacion['tipo'] == 'urgente' ? 'text-red-800' : ($recomendacion['tipo'] == 'advertencia' ? 'text-yellow-800' : 'text-green-800') }} mb-2">
                        {{ $recomendacion['titulo'] }}
                    </h4>
                    <p class="text-gray-700 text-sm">{{ $recomendacion['descripcion'] }}</p>
                    @if(isset($recomendacion['accion']))
                    <div class="mt-2">
                        <a href="{{ $recomendacion['accion']['url'] }}" class="text-sm font-semibold {{ $recomendacion['tipo'] == 'urgente' ? 'text-red-600 hover:text-red-800' : ($recomendacion['tipo'] == 'advertencia' ? 'text-yellow-600 hover:text-yellow-800' : 'text-green-600 hover:text-green-800') }}">
                            {{ $recomendacion['accion']['texto'] }} <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Proyección de Flujo de Caja -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-chart-line mr-2 text-blue-500"></i>
            Proyección de Flujo de Caja (Próximas 4 Semanas)
        </h3>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Semana</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase">Saldo Inicial</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase">Ingresos</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase">Egresos</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase">Saldo Final</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($analisis['proyeccion_semanal'] as $index => $semana)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-semibold">
                            Semana {{ $index + 1 }}
                            <br>
                            <span class="text-xs text-gray-500">{{ $semana['rango_fechas'] }}</span>
                        </td>
                        <td class="px-4 py-3 text-right font-semibold">
                            ${{ number_format($semana['saldo_inicial'], 2) }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-green-600">
                            +${{ number_format($semana['ingresos'], 2) }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-red-600">
                            -${{ number_format($semana['egresos'], 2) }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold {{ $semana['saldo_final'] > 0 ? 'text-blue-600' : 'text-red-600' }}">
                            ${{ number_format($semana['saldo_final'], 2) }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($semana['saldo_final'] < 0)
                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Déficit
                                </span>
                            @elseif($semana['ratio_liquidez'] < 1.2)
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">
                                    <i class="fas fa-exclamation-circle mr-1"></i>Ajustado
                                </span>
                            @else
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                    <i class="fas fa-check-circle mr-1"></i>Saludable
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Distribución Óptima de Pagos -->
    @if(isset($analisis['distribucion_optima']) && count($analisis['distribucion_optima']) > 0)
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-sort-amount-down mr-2 text-purple-500"></i>
            Distribución Óptima Sugerida
        </h3>

        <div class="space-y-3">
            @foreach($analisis['distribucion_optima'] as $categoria => $pagos)
            @if(count($pagos) > 0)
            <div class="border border-gray-200 rounded-lg p-4">
                <h4 class="font-bold text-gray-700 mb-3">
                    @if($categoria == 'pagar_ahora')
                        <i class="fas fa-bolt text-red-500 mr-2"></i>Pagar Inmediatamente
                    @elseif($categoria == 'pagar_esta_semana')
                        <i class="fas fa-calendar-week text-orange-500 mr-2"></i>Pagar Esta Semana
                    @elseif($categoria == 'pagar_proxima_semana')
                        <i class="fas fa-calendar-alt text-yellow-500 mr-2"></i>Pagar Próxima Semana
                    @else
                        <i class="fas fa-clock text-blue-500 mr-2"></i>Puede Esperar
                    @endif
                </h4>
                <div class="space-y-2">
                    @foreach($pagos as $pago)
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800">{{ $pago['concepto'] }}</p>
                            <p class="text-sm text-gray-600">
                                {{ $pago['beneficiario'] }} •
                                Vence: {{ $pago['fecha_vencimiento'] }} •
                                Prioridad: {{ $pago['prioridad'] }}
                            </p>
                        </div>
                        <div class="text-right ml-4">
                            <p class="font-bold text-gray-800">${{ number_format($pago['monto'], 2) }}</p>
                            <a href="{{ route('pagos-por-realizar.edit', $pago['id']) }}"
                               class="text-xs text-blue-600 hover:text-blue-800">
                                Ver detalles <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-3 pt-3 border-t border-gray-200">
                    <p class="text-sm font-semibold text-gray-700">
                        Subtotal: ${{ number_format(array_sum(array_column($pagos, 'monto')), 2) }}
                    </p>
                </div>
            </div>
            @endif
            @endforeach
        </div>
    </div>
    @endif

    <!-- Pagos Urgentes -->
    @if(isset($analisis['pagos_urgentes']) && count($analisis['pagos_urgentes']) > 0)
    <div class="bg-red-50 border-2 border-red-200 rounded-xl shadow-lg p-6 mb-6">
        <h3 class="text-xl font-bold text-red-800 mb-4">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            Atención: Pagos Urgentes (Vencen en 3 días o menos)
        </h3>

        <div class="space-y-3">
            @foreach($analisis['pagos_urgentes'] as $pago)
            <div class="bg-white border border-red-200 rounded-lg p-4">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="font-bold text-gray-800 text-lg">{{ $pago['concepto'] }}</p>
                        <p class="text-gray-600 mt-1">
                            <i class="fas fa-user mr-2"></i>{{ $pago['beneficiario'] }}
                        </p>
                        <p class="text-red-600 font-semibold mt-1">
                            <i class="fas fa-clock mr-2"></i>
                            @if($pago['dias_para_vencimiento'] < 0)
                                Vencido hace {{ abs($pago['dias_para_vencimiento']) }} días
                            @elseif($pago['dias_para_vencimiento'] == 0)
                                Vence HOY
                            @else
                                Vence en {{ $pago['dias_para_vencimiento'] }} días
                            @endif
                        </p>
                    </div>
                    <div class="text-right ml-4">
                        <p class="text-2xl font-bold text-red-600">${{ number_format($pago['monto_pendiente'], 2) }}</p>
                        <a href="{{ route('pagos-por-realizar.edit', $pago['id']) }}"
                           class="mt-2 inline-block px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 text-sm font-semibold">
                            <i class="fas fa-dollar-sign mr-1"></i>Pagar Ahora
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Información Adicional -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Análisis por Cuenta -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fas fa-university mr-2 text-blue-500"></i>
                Análisis por Cuenta Bancaria
            </h3>
            <div class="space-y-3">
                @foreach($analisis['por_cuenta'] as $cuenta)
                <div class="border-b border-gray-200 pb-3">
                    <p class="font-semibold text-gray-800">{{ $cuenta['nombre'] }}</p>
                    <div class="mt-2 flex justify-between text-sm">
                        <span class="text-gray-600">Saldo:</span>
                        <span class="font-bold text-blue-600">${{ number_format($cuenta['saldo'], 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Pagos Pendientes:</span>
                        <span class="font-bold text-red-600">${{ number_format($cuenta['pagos_pendientes'], 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Disponible después:</span>
                        <span class="font-bold {{ ($cuenta['saldo'] - $cuenta['pagos_pendientes']) > 0 ? 'text-green-600' : 'text-red-600' }}">
                            ${{ number_format($cuenta['saldo'] - $cuenta['pagos_pendientes'], 2) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Métricas Adicionales -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fas fa-chart-pie mr-2 text-purple-500"></i>
                Métricas de Análisis
            </h3>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm text-gray-600">Capacidad de Pago</span>
                        <span class="text-sm font-bold">{{ number_format($analisis['capacidad_pago_porcentaje'], 1) }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-{{ $analisis['capacidad_pago_porcentaje'] > 80 ? 'green' : ($analisis['capacidad_pago_porcentaje'] > 50 ? 'yellow' : 'red') }}-500 h-2 rounded-full"
                             style="width: {{ min($analisis['capacidad_pago_porcentaje'], 100) }}%"></div>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <div class="flex justify-between mb-2">
                        <span class="text-sm text-gray-600">Total Pagos Programados:</span>
                        <span class="text-sm font-bold">{{ $analisis['total_pagos_programados'] }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-sm text-gray-600">Pagos Autorizados:</span>
                        <span class="text-sm font-bold text-green-600">{{ $analisis['total_autorizados'] }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-sm text-gray-600">Pendientes Autorización:</span>
                        <span class="text-sm font-bold text-orange-600">{{ $analisis['total_pendientes_autorizacion'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Pagos Recurrentes:</span>
                        <span class="text-sm font-bold text-purple-600">{{ $analisis['total_recurrentes'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actualización -->
    <div class="bg-gray-100 rounded-xl p-4 text-center text-sm text-gray-600">
        <i class="fas fa-sync-alt mr-2"></i>
        Análisis generado el {{ now()->format('d/m/Y H:i:s') }}
        <a href="{{ route('pagos-por-realizar.analisis-ia') }}" class="ml-4 text-blue-600 hover:text-blue-800 font-semibold">
            <i class="fas fa-redo mr-1"></i>Actualizar Análisis
        </a>
    </div>
</div>
@endsection
