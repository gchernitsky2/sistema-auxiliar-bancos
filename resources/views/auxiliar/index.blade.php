@extends('layouts.app-modern')

@section('header', 'Auxiliar de Bancos')

@section('content')
    <div class="space-y-6" x-data="{ colorScheme: 'gray' }">
        <!-- Selector de Esquema de Colores -->
        <div class="bg-white rounded-lg shadow-sm p-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="text-sm font-medium text-gray-600">Esquema de Color:</span>
                <div class="flex gap-2">
                    <button @click="colorScheme = 'gray'" class="w-8 h-8 rounded bg-gray-500 hover:ring-2 ring-gray-400" :class="colorScheme === 'gray' ? 'ring-2' : ''"></button>
                    <button @click="colorScheme = 'aqua'" class="w-8 h-8 rounded bg-cyan-500 hover:ring-2 ring-cyan-400" :class="colorScheme === 'aqua' ? 'ring-2' : ''"></button>
                    <button @click="colorScheme = 'green'" class="w-8 h-8 rounded bg-emerald-600 hover:ring-2 ring-emerald-400" :class="colorScheme === 'green' ? 'ring-2' : ''"></button>
                    <button @click="colorScheme = 'blue'" class="w-8 h-8 rounded bg-blue-500 hover:ring-2 ring-blue-400" :class="colorScheme === 'blue' ? 'ring-2' : ''"></button>
                    <button @click="colorScheme = 'purple'" class="w-8 h-8 rounded bg-purple-500 hover:ring-2 ring-purple-400" :class="colorScheme === 'purple' ? 'ring-2' : ''"></button>
                    <button @click="colorScheme = 'rose'" class="w-8 h-8 rounded bg-rose-500 hover:ring-2 ring-rose-400" :class="colorScheme === 'rose' ? 'ring-2' : ''"></button>
                </div>
            </div>
        </div>
        
        <!-- Selector de Cuenta y Filtros -->
        <div class="bg-white rounded-lg shadow-md p-4">
            <form method="GET" action="{{ route('auxiliar.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        Seleccionar Cuenta Bancaria
                    </label>
                    <select name="cuenta_id" required onchange="this.form.submit()"
                            class="w-full px-3 py-2 bg-white border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
                            style="font-family: 'Calibri', sans-serif;">
                        <option value="">-- Seleccione una cuenta --</option>
                        @foreach($cuentas as $cuenta)
                        <option value="{{ $cuenta->id }}" {{ request('cuenta_id') == $cuenta->id ? 'selected' : '' }}>
                            @php
                                $bankName = strtoupper($cuenta->banco->nombre);
                                $icon = '🏦';
                                if (str_contains($bankName, 'BANAMEX') || str_contains($bankName, 'CITIBANAMEX')) $icon = '🏛️';
                                elseif (str_contains($bankName, 'BBVA') || str_contains($bankName, 'BANCOMER')) $icon = '🏦';
                                elseif (str_contains($bankName, 'SANTANDER')) $icon = '🏧';
                                elseif (str_contains($bankName, 'HSBC')) $icon = '🌐';
                                elseif (str_contains($bankName, 'SCOTIABANK')) $icon = '🏴󠁧󠁢󠁳󠁣󠁴󠁿';
                                elseif (str_contains($bankName, 'BANORTE')) $icon = '🏪';
                                elseif (str_contains($bankName, 'MIFEL')) $icon = '💼';
                                elseif (str_contains($bankName, 'INBURSA')) $icon = '🏬';
                                elseif (str_contains($bankName, 'AZTECA')) $icon = '⚡';
                                elseif (str_contains($bankName, 'EFECTIVO') || str_contains($bankName, 'CAJA')) $icon = '💵';
                                elseif (str_contains($bankName, 'WWW')) $icon = '🌐';
                            @endphp
                            {{ $icon }} {{ $cuenta->banco->nombre }} - {{ $cuenta->nombre_cuenta }} ({{ $cuenta->numero_cuenta }})
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        Fecha Desde
                    </label>
                    <input type="date" name="fecha_desde" value="{{ request('fecha_desde', date('Y-m-d')) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        Fecha Hasta
                    </label>
                    <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta', date('Y-m-d')) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="flex items-end space-x-2">
                    <button type="submit" 
                            class="flex-1 bg-blue-500 text-gray-900 px-4 py-2 rounded-lg hover:bg-blue-600 transition flex items-center justify-center text-sm font-medium">
                        <i class="fas fa-search mr-2"></i>
                        Generar
                    </button>
                    @if($auxiliar)
                    <button type="button" onclick="window.print()"
                            class="bg-green-500 text-gray-900 px-3 py-2 rounded-lg hover:bg-green-600 transition">
                        <i class="fas fa-print"></i>
                    </button>
                    @endif
                </div>
            </form>
        </div>

        @if($auxiliar)
        <!-- Recuadros de Resumen - Igual que Movimientos -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <!-- Saldo Actual -->
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs text-gray-600 uppercase font-medium">Saldo Actual</p>
                        <p class="text-lg font-bold text-gray-800 mt-1">
                            ${{ number_format($auxiliar['cuenta']->saldo_actual, 2) }}
                        </p>
                    </div>
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-wallet text-blue-600"></i>
                    </div>
                </div>
            </div>
            
            <!-- Saldo Inicial -->
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs text-gray-600 uppercase font-medium">Saldo Inicial</p>
                        <p class="text-lg font-bold text-gray-800 mt-1">
                            ${{ number_format($auxiliar['saldo_inicial'], 2) }}
                        </p>
                    </div>
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-flag text-purple-600"></i>
                    </div>
                </div>
            </div>
            
            <!-- Total Ingresos -->
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs text-gray-600 uppercase font-medium">Total Ingresos</p>
                        <p class="text-lg font-bold text-green-600 mt-1">
                            +${{ number_format($auxiliar['total_ingresos'], 2) }}
                        </p>
                    </div>
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-down text-green-600"></i>
                    </div>
                </div>
            </div>
            
            <!-- Total Egresos -->
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs text-gray-600 uppercase font-medium">Total Egresos</p>
                        <p class="text-lg font-bold text-red-600 mt-1">
                            -${{ number_format($auxiliar['total_egresos'], 2) }}
                        </p>
                    </div>
                    <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-up text-red-600"></i>
                    </div>
                </div>
            </div>
            
            <!-- Movimientos WWW -->
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-cyan-500">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs text-gray-600 uppercase font-medium">Movimientos WWW</p>
                        <p class="text-lg font-bold text-cyan-600 mt-1">
                            ${{ number_format($auxiliar['total_www'], 2) }}
                        </p>
                        @php
                            $totalIVA = 0;
                            $totalNeto = 0;
                            foreach($movimientos as $mov) {
                                if($mov->tiene_iva) {
                                    $totalIVA += $mov->monto_iva ?? 0;
                                    $totalNeto += $mov->monto_neto ?? 0;
                                }
                            }
                        @endphp
                        @if($totalIVA > 0)
                        <div class="text-xs text-gray-500 mt-1">
                            <span>Neto: ${{ number_format($totalNeto, 2) }}</span>
                        </div>
                        @endif
                    </div>
                    <div class="w-10 h-10 bg-cyan-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-globe text-cyan-600"></i>
                    </div>
                </div>
            </div>
            
            <!-- Préstamo Socios -->
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs text-gray-600 uppercase font-medium">Préstamo Socios</p>
                        <p class="text-lg font-bold {{ $auxiliar['total_prestamos'] >= 0 ? 'text-yellow-600' : 'text-red-600' }} mt-1">
                            ${{ number_format(abs($auxiliar['total_prestamos']), 2) }}
                        </p>
                        @if($auxiliar['total_prestamos'] != 0)
                        <div class="text-xs text-gray-500 mt-1">
                            {{ $auxiliar['total_prestamos'] >= 0 ? 'A favor' : 'En contra' }}
                        </div>
                        @endif
                    </div>
                    <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-handshake text-yellow-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Desglose de IVA si hay movimientos con IVA -->
        @if($totalIVA > 0)
        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-percentage text-purple-600 mr-3 text-xl"></i>
                    <div>
                        <p class="text-sm font-semibold text-gray-700">Desglose de IVA en Movimientos</p>
                        <div class="flex gap-6 mt-1">
                            <span class="text-sm">
                                <span class="text-gray-600">Total Neto:</span>
                                <span class="font-bold text-gray-800">${{ number_format($totalNeto, 2) }}</span>
                            </span>
                            <span class="text-sm">
                                <span class="text-gray-600">Total IVA:</span>
                                <span class="font-bold text-purple-600">${{ number_format($totalIVA, 2) }}</span>
                            </span>
                            <span class="text-sm">
                                <span class="text-gray-600">Total con IVA:</span>
                                <span class="font-bold text-gray-800">${{ number_format($totalNeto + $totalIVA, 2) }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Tabla de Movimientos Detallada con Colores Alternados -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden"
             :class="{
                 'aux-gray': colorScheme === 'gray',
                 'aux-aqua': colorScheme === 'aqua', 
                 'aux-green': colorScheme === 'green',
                 'aux-blue': colorScheme === 'blue',
                 'aux-purple': colorScheme === 'purple',
                 'aux-rose': colorScheme === 'rose'
             }">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="table-header">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">
                                Fecha
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">
                                Documento
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">
                                Concepto
                            </th>
                            <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider">
                                Tipo
                            </th>
                            <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider">
                                Cargo
                            </th>
                            <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider">
                                Abono
                            </th>
                            <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider">
                                Saldo
                            </th>
                            <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider">
                                Marcadores
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Fila de saldo inicial -->
                        @if($auxiliar['saldo_inicial'] != 0)
                        <tr class="row-initial">
                            <td class="px-4 py-3 text-sm font-bold" colspan="6">
                                SALDO INICIAL
                            </td>
                            <td class="px-4 py-3 text-right text-sm font-bold">
                                ${{ number_format($auxiliar['saldo_inicial'], 2) }}
                            </td>
                            <td></td>
                        </tr>
                        @endif
                        
                        @foreach($movimientos as $index => $movimiento)
                        <tr class="{{ $index % 2 == 0 ? 'row-even' : 'row-odd' }}">
                            <td class="px-4 py-3 text-sm">
                                {{ $movimiento->fecha_movimiento->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $movimiento->numero_documento ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <div>
                                    <p class="font-medium">{{ Str::limit($movimiento->concepto, 50) }}</p>
                                    @if($movimiento->beneficiario)
                                        <p class="text-xs opacity-75">{{ $movimiento->beneficiario }}</p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center text-sm">
                                @if($movimiento->tipo == 'cargo')
                                    <span class="px-2 py-1 badge-cargo rounded-full text-xs font-semibold">
                                        Cargo
                                    </span>
                                @else
                                    <span class="px-2 py-1 badge-abono rounded-full text-xs font-semibold">
                                        Abono
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right text-sm text-cargo font-semibold">
                                @if($movimiento->tipo == 'cargo')
                                    ${{ number_format($movimiento->monto, 2) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right text-sm text-abono font-semibold">
                                @if($movimiento->tipo == 'abono')
                                    ${{ number_format($movimiento->monto, 2) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right text-sm font-bold text-saldo">
                                ${{ number_format($movimiento->saldo_acumulado, 2) }}
                            </td>
                            <td class="px-4 py-3 text-center text-sm">
                                <div class="flex items-center justify-center gap-1">
                                    @if($movimiento->es_www ?? false)
                                        <span class="px-2 py-1 badge-www rounded text-xs font-semibold" title="WWW">
                                            WWW
                                        </span>
                                    @endif
                                    @if($movimiento->es_prestamo_socio ?? false)
                                        <span class="px-2 py-1 badge-ps rounded text-xs font-semibold" title="Préstamo Socio">
                                            PS
                                        </span>
                                    @endif
                                    @if($movimiento->tiene_iva ?? false)
                                        <span class="px-2 py-1 badge-iva rounded text-xs font-semibold" title="IVA Incluido">
                                            IVA
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        
                        <!-- Fila de totales -->
                        <tr class="row-total">
                            <td class="px-4 py-3 text-sm font-bold" colspan="4">
                                TOTALES
                            </td>
                            <td class="px-4 py-3 text-right text-sm font-bold text-cargo">
                                ${{ number_format($auxiliar['total_egresos'], 2) }}
                            </td>
                            <td class="px-4 py-3 text-right text-sm font-bold text-abono">
                                ${{ number_format($auxiliar['total_ingresos'], 2) }}
                            </td>
                            <td class="px-4 py-3 text-right text-sm font-bold text-saldo">
                                ${{ number_format($auxiliar['saldo_final'], 2) }}
                            </td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        @else
            @if(request('cuenta_id'))
            <!-- No hay datos -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-8 text-center">
                <i class="fas fa-exclamation-triangle text-yellow-500 text-5xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">No se encontraron movimientos</h3>
                <p class="text-gray-600">No hay movimientos registrados para la cuenta seleccionada en el período especificado.</p>
            </div>
            @else
            <!-- Instrucciones -->
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <i class="fas fa-info-circle text-blue-500 text-5xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Seleccione una Cuenta</h3>
                <p class="text-gray-600">Para generar el auxiliar bancario, seleccione una cuenta bancaria y opcionalmente especifique un rango de fechas.</p>
            </div>
            @endif
        @endif
    </div>

    <style>
        /* Esquema Gris */
        .aux-gray .table-header { @apply bg-gray-100 text-gray-700; }
        .aux-gray .row-even { @apply bg-gray-50; }
        .aux-gray .row-odd { @apply bg-white; }
        .aux-gray .row-initial { @apply bg-gray-200 text-gray-800; }
        .aux-gray .row-total { @apply bg-gray-300 text-gray-900; }
        .aux-gray .badge-cargo { @apply bg-red-100 text-red-700; }
        .aux-gray .badge-abono { @apply bg-green-100 text-green-700; }
        .aux-gray .text-cargo { @apply text-red-600; }
        .aux-gray .text-abono { @apply text-green-600; }
        .aux-gray .text-saldo { @apply text-gray-800; }
        .aux-gray .badge-www { @apply bg-cyan-100 text-cyan-700; }
        .aux-gray .badge-ps { @apply bg-yellow-100 text-yellow-700; }
        .aux-gray .badge-iva { @apply bg-purple-100 text-purple-700; }
        
        /* Esquema Aqua */
        .aux-aqua .table-header { @apply bg-cyan-100 text-cyan-900; }
        .aux-aqua .row-even { @apply bg-cyan-50; }
        .aux-aqua .row-odd { @apply bg-white; }
        .aux-aqua .row-initial { @apply bg-cyan-200 text-cyan-900; }
        .aux-aqua .row-total { @apply bg-cyan-300 text-cyan-950; }
        .aux-aqua .badge-cargo { @apply bg-orange-100 text-orange-700; }
        .aux-aqua .badge-abono { @apply bg-teal-100 text-teal-700; }
        .aux-aqua .text-cargo { @apply text-orange-600; }
        .aux-aqua .text-abono { @apply text-teal-600; }
        .aux-aqua .text-saldo { @apply text-cyan-800; }
        .aux-aqua .badge-www { @apply bg-blue-100 text-blue-700; }
        .aux-aqua .badge-ps { @apply bg-amber-100 text-amber-700; }
        .aux-aqua .badge-iva { @apply bg-indigo-100 text-indigo-700; }
        
        /* Esquema Verde Contabilidad */
        .aux-green .table-header { @apply bg-emerald-100 text-emerald-900; }
        .aux-green .row-even { @apply bg-emerald-50; }
        .aux-green .row-odd { @apply bg-green-50; }
        .aux-green .row-initial { @apply bg-emerald-200 text-emerald-900; }
        .aux-green .row-total { @apply bg-emerald-300 text-emerald-950; }
        .aux-green .badge-cargo { @apply bg-red-100 text-red-700; }
        .aux-green .badge-abono { @apply bg-lime-100 text-lime-700; }
        .aux-green .text-cargo { @apply text-red-600; }
        .aux-green .text-abono { @apply text-lime-700; }
        .aux-green .text-saldo { @apply text-emerald-800; }
        .aux-green .badge-www { @apply bg-teal-100 text-teal-700; }
        .aux-green .badge-ps { @apply bg-yellow-100 text-yellow-700; }
        .aux-green .badge-iva { @apply bg-violet-100 text-violet-700; }
        
        /* Esquema Azul */
        .aux-blue .table-header { @apply bg-blue-100 text-blue-900; }
        .aux-blue .row-even { @apply bg-blue-50; }
        .aux-blue .row-odd { @apply bg-sky-50; }
        .aux-blue .row-initial { @apply bg-blue-200 text-blue-900; }
        .aux-blue .row-total { @apply bg-blue-300 text-blue-950; }
        .aux-blue .badge-cargo { @apply bg-rose-100 text-rose-700; }
        .aux-blue .badge-abono { @apply bg-green-100 text-green-700; }
        .aux-blue .text-cargo { @apply text-rose-600; }
        .aux-blue .text-abono { @apply text-green-600; }
        .aux-blue .text-saldo { @apply text-blue-800; }
        .aux-blue .badge-www { @apply bg-cyan-100 text-cyan-700; }
        .aux-blue .badge-ps { @apply bg-amber-100 text-amber-700; }
        .aux-blue .badge-iva { @apply bg-purple-100 text-purple-700; }
        
        /* Esquema Morado */
        .aux-purple .table-header { @apply bg-purple-100 text-purple-900; }
        .aux-purple .row-even { @apply bg-purple-50; }
        .aux-purple .row-odd { @apply bg-violet-50; }
        .aux-purple .row-initial { @apply bg-purple-200 text-purple-900; }
        .aux-purple .row-total { @apply bg-purple-300 text-purple-950; }
        .aux-purple .badge-cargo { @apply bg-pink-100 text-pink-700; }
        .aux-purple .badge-abono { @apply bg-green-100 text-green-700; }
        .aux-purple .text-cargo { @apply text-pink-600; }
        .aux-purple .text-abono { @apply text-green-600; }
        .aux-purple .text-saldo { @apply text-purple-800; }
        .aux-purple .badge-www { @apply bg-indigo-100 text-indigo-700; }
        .aux-purple .badge-ps { @apply bg-yellow-100 text-yellow-700; }
        .aux-purple .badge-iva { @apply bg-fuchsia-100 text-fuchsia-700; }
        
        /* Esquema Rosa */
        .aux-rose .table-header { @apply bg-rose-100 text-rose-900; }
        .aux-rose .row-even { @apply bg-rose-50; }
        .aux-rose .row-odd { @apply bg-pink-50; }
        .aux-rose .row-initial { @apply bg-rose-200 text-rose-900; }
        .aux-rose .row-total { @apply bg-rose-300 text-rose-950; }
        .aux-rose .badge-cargo { @apply bg-red-100 text-red-700; }
        .aux-rose .badge-abono { @apply bg-emerald-100 text-emerald-700; }
        .aux-rose .text-cargo { @apply text-red-600; }
        .aux-rose .text-abono { @apply text-emerald-600; }
        .aux-rose .text-saldo { @apply text-rose-800; }
        .aux-rose .badge-www { @apply bg-blue-100 text-blue-700; }
        .aux-rose .badge-ps { @apply bg-amber-100 text-amber-700; }
        .aux-rose .badge-iva { @apply bg-violet-100 text-violet-700; }
        
        @media print {
            body * {
                visibility: hidden;
            }
            #content, #content * {
                visibility: visible;
            }
            #content {
                position: absolute;
                left: 0;
                top: 0;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
@endsection