@extends('layouts.app-modern')

@section('header', 'Movimientos Bancarios')

@section('content')
    <div class="space-y-6">
        <!-- Selector Principal de Cuenta - Siempre Visible -->
        <div class="bg-white rounded-xl shadow-lg p-5 border-2 border-indigo-200">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="w-full md:w-auto flex items-center gap-3">
                    <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-filter text-gray-900 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Seleccionar Cuenta Bancaria</label>
                        <select id="mainAccountSelector" 
                                onchange="window.location.href='{{ route('movimientos.index') }}?cuenta_id=' + this.value"
                                class="w-full md:min-w-[400px] px-4 py-2 border-2 border-indigo-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-lg font-medium"
                                style="font-family: 'Calibri', sans-serif;">
                            <option value="">📊 Ver todas las cuentas ({{ $cuentas->count() }} cuentas)</option>
                            @foreach($cuentas as $cuenta)
                            <option value="{{ $cuenta->id }}" 
                                    {{ request('cuenta_id') == $cuenta->id ? 'selected' : '' }}>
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
                                {{ $icon }} {{ $cuenta->banco->nombre }} - {{ $cuenta->nombre_cuenta }} | {{ $cuenta->numero_cuenta }} | ${{ number_format($cuenta->saldo_actual, 2) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @if(request('cuenta_id'))
                <button onclick="window.location.href='{{ route('movimientos.index') }}'" 
                        class="px-5 py-2 bg-gray-500 text-gray-900 rounded-lg hover:bg-gray-600 transition flex items-center">
                    <i class="fas fa-times mr-2"></i>
                    Ver Todas
                </button>
                @endif
            </div>
        </div>
        
        <!-- Panel de Resumen Financiero -->
        @php
            $cuentaSeleccionada = null;
            $movimientosFiltrados = $movimientos;
            $totalIngresos = 0;
            $totalEgresos = 0;
            $totalWWW = 0;
            $totalPrestamos = 0;
            $totalIVA = 0;
            $totalNeto = 0;
            $saldoInicial = 0;
            
            if(request('cuenta_id')) {
                $cuentaSeleccionada = $cuentas->firstWhere('id', request('cuenta_id'));
                if($cuentaSeleccionada) {
                    $saldoInicial = $cuentaSeleccionada->saldo_inicial ?? 0;
                }
            }
            
            // Calcular totales
            foreach($movimientos as $mov) {
                if($mov->tipo == 'abono') {
                    $totalIngresos += $mov->monto;
                } else {
                    $totalEgresos += $mov->monto;
                }
                
                if($mov->es_www) {
                    $totalWWW += $mov->monto;
                }
                
                if($mov->es_prestamo_socio) {
                    if($mov->tipo == 'abono') {
                        $totalPrestamos += $mov->monto;
                    } else {
                        $totalPrestamos -= $mov->monto;
                    }
                }
                
                if($mov->tiene_iva) {
                    $totalIVA += $mov->monto_iva ?? 0;
                    $totalNeto += $mov->monto_neto ?? 0;
                }
            }
        @endphp
        
        <!-- Información de Cuenta Seleccionada -->
        @if($cuentaSeleccionada)
        <div class="bg-white rounded-xl shadow-md p-5 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">
                        <i class="fas fa-credit-card mr-2 text-blue-600"></i>
                        {{ $cuentaSeleccionada->nombre_cuenta }}
                    </h3>
                    <div class="mt-2 flex flex-wrap gap-4 text-sm text-gray-600">
                        <span><i class="fas fa-university mr-1"></i> {{ $cuentaSeleccionada->banco->nombre }}</span>
                        <span><i class="fas fa-hashtag mr-1"></i> {{ $cuentaSeleccionada->numero_cuenta }}</span>
                        @if($cuentaSeleccionada->clabe)
                        <span><i class="fas fa-barcode mr-1"></i> CLABE: {{ $cuentaSeleccionada->clabe }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Recuadros de Resumen -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <!-- Saldo Actual -->
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs text-gray-600 uppercase font-medium">Saldo Actual</p>
                        <p class="text-lg font-bold text-gray-800 mt-1">
                            ${{ number_format($cuentaSeleccionada ? $cuentaSeleccionada->saldo_actual : $cuentas->sum('saldo_actual'), 2) }}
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
                            ${{ number_format($cuentaSeleccionada ? $saldoInicial : $cuentas->sum('saldo_inicial'), 2) }}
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
                            +${{ number_format($totalIngresos, 2) }}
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
                            -${{ number_format($totalEgresos, 2) }}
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
                            ${{ number_format($totalWWW, 2) }}
                        </p>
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
                        <p class="text-lg font-bold {{ $totalPrestamos >= 0 ? 'text-yellow-600' : 'text-red-600' }} mt-1">
                            ${{ number_format(abs($totalPrestamos), 2) }}
                        </p>
                        @if($totalPrestamos != 0)
                        <div class="text-xs text-gray-500 mt-1">
                            {{ $totalPrestamos >= 0 ? 'A favor' : 'En contra' }}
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
        
        
        <!-- Botón de Nuevo Movimiento -->
        <div class="flex justify-between items-center">
            <div>
                @if(request('cuenta_id'))
                <a href="{{ route('movimientos.index') }}" class="btn-secondary flex items-center">
                    <i class="fas fa-times mr-2"></i>
                    Limpiar Filtro
                </a>
                @endif
            </div>
            <a href="{{ route('movimientos.create-multiple') }}" class="btn-primary flex items-center">
                <i class="fas fa-plus-circle mr-2"></i>
                Nuevo Movimiento
            </a>
        </div>

        @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg fade-in">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg fade-in">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
        @endif

        <!-- Filtros -->
        <div class="bg-white/95 backdrop-blur-sm card-shadow rounded-xl overflow-hidden border-2 border-white/50">
            <div class="gradient-header p-4">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-filter mr-2"></i>
                    Filtros de Búsqueda
                </h3>
            </div>
            <div class="p-6">
                <form method="GET" action="{{ route('movimientos.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @if(request('cuenta_id'))
                    <input type="hidden" name="cuenta_id" value="{{ request('cuenta_id') }}">
                    @endif
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Fecha Desde</label>
                        <input type="date" name="fecha_desde" value="{{ request('fecha_desde', date('Y-m-d')) }}" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Fecha Hasta</label>
                        <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta', date('Y-m-d')) }}" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                        <select name="estado" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Todos</option>
                            <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="conciliado" {{ request('estado') == 'conciliado' ? 'selected' : '' }}>Conciliado</option>
                            <option value="cancelado" {{ request('estado') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-3 flex space-x-3">
                        <button type="submit" class="bg-primary text-gray-900 px-4 py-2 rounded-lg hover:bg-primary-dark transition">
                            <i class="fas fa-search mr-2"></i>Filtrar
                        </button>
                        <a href="{{ route('movimientos.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition">
                            <i class="fas fa-times mr-2"></i>Limpiar
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabla de Movimientos -->
        <div class="bg-white/95 backdrop-blur-sm card-shadow rounded-xl overflow-hidden border-2 border-white/50">
            <div class="bg-gradient-to-r from-emerald-500 via-green-500 to-teal-500 p-5 rounded-t-xl">
                <h3 class="text-xl font-bold text-gray-900 flex items-center drop-shadow-lg">
                    <span class="text-2xl mr-3">💸</span>
                    Lista de Movimientos Bancarios
                    <span class="ml-auto text-sm bg-white/20 px-3 py-1 rounded-full">📈 Total: {{ $movimientos->count() }}</span>
                </h3>
            </div>
            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead style="background: linear-gradient(to right, #d1fae5, #a7f3d0, #6ee7b7);" class="border-b-2 border-emerald-300">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-bold text-emerald-900 uppercase tracking-wider">
                                    <i class="fas fa-calendar mr-2 text-lg text-emerald-700"></i> Fecha
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-emerald-900 uppercase tracking-wider">
                                    <i class="fas fa-credit-card mr-2 text-lg text-emerald-700"></i> Cuenta
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-emerald-900 uppercase tracking-wider">
                                    <i class="fas fa-file-alt mr-2 text-lg text-emerald-700"></i> Concepto
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-emerald-900 uppercase tracking-wider">
                                    <i class="fas fa-exchange-alt mr-2 text-lg text-emerald-700"></i> Tipo
                                </th>
                                <th class="px-6 py-4 text-right text-sm font-bold text-emerald-900 uppercase tracking-wider">
                                    <i class="fas fa-dollar-sign mr-2 text-lg text-emerald-700"></i> Monto
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-emerald-900 uppercase tracking-wider">
                                    <i class="fas fa-flag mr-2 text-lg text-emerald-700"></i> Estado
                                </th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-emerald-900 uppercase tracking-wider">
                                    <i class="fas fa-cogs mr-2 text-lg text-emerald-700"></i> Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/60">
                            @forelse($movimientos as $index => $movimiento)
                            @php
                                $colors = [
                                    'bg-gradient-to-r from-green-50 to-emerald-50',
                                    'bg-gradient-to-r from-blue-50 to-sky-50',
                                    'bg-gradient-to-r from-yellow-50 to-amber-50',
                                    'bg-gradient-to-r from-purple-50 to-violet-50',
                                    'bg-gradient-to-r from-pink-50 to-rose-50',
                                    'bg-gradient-to-r from-cyan-50 to-teal-50',
                                ];
                                $rowColor = $colors[$index % count($colors)];
                            @endphp
                            @php
                                $bgColors = [
                                    '#dcfce7, #bbf7d0, #86efac',
                                    '#dbeafe, #bfdbfe, #93c5fd', 
                                    '#fef3c7, #fde68a, #fcd34d',
                                    '#e9d5ff, #d8b4fe, #c084fc',
                                    '#fce7f3, #fbcfe8, #f9a8d4',
                                    '#e0e7ff, #c7d2fe, #a5b4fc',
                                    '#ccfbf1, #99f6e4, #5eead4',
                                    '#fed7aa, #fdba74, #fb923c'
                                ];
                                $bgStyle = 'background: linear-gradient(to right, ' . $bgColors[$index % count($bgColors)] . ');';
                            @endphp
                            <tr style="{{ $bgStyle }}" class="hover:shadow-xl hover:scale-[1.02] transition-all duration-300 border-l-4 {{ $movimiento->tipo == 'abono' ? 'border-green-500' : 'border-red-500' }}">
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar text-xl text-blue-600 mr-2"></i>
                                        <span class="text-base font-semibold text-gray-800">{{ $movimiento->fecha_movimiento->format('d/m/Y') }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div>
                                        <p class="font-medium">{{ $movimiento->cuentaBancaria->nombre_cuenta }}</p>
                                        <p class="text-xs text-gray-500">{{ $movimiento->cuentaBancaria->numero_cuenta }}</p>
                                        <p class="text-xs font-semibold mt-1 {{ $movimiento->cuentaBancaria->saldo_actual >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                            Saldo: ${{ number_format($movimiento->cuentaBancaria->saldo_actual, 2) }}
                                        </p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div>
                                        <p class="text-gray-900">{{ Str::limit($movimiento->concepto, 40) }}</p>
                                        @if($movimiento->referencia)
                                        <p class="text-xs text-gray-500 mt-1">
                                            <i class="fas fa-link mr-1"></i>Ref: {{ $movimiento->referencia }}
                                        </p>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @if($movimiento->tipo == 'cargo')
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center mr-2">
                                                <i class="fas fa-arrow-up text-red-600 text-xs"></i>
                                            </div>
                                            <span class="text-red-600 font-semibold">Cargo</span>
                                        </div>
                                    @else
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mr-2">
                                                <i class="fas fa-arrow-down text-green-600 text-xs"></i>
                                            </div>
                                            <span class="text-green-600 font-semibold">Abono</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                                    <span class="{{ $movimiento->tipo == 'cargo' ? 'text-red-600' : 'text-green-600' }} font-bold text-lg">
                                        {{ $movimiento->tipo == 'cargo' ? '-' : '+' }}${{ number_format($movimiento->monto, 2) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($movimiento->estado == 'pendiente')
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-clock mr-1"></i> Pendiente
                                        </span>
                                    @elseif($movimiento->estado == 'conciliado')
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i> Conciliado
                                        </span>
                                    @else
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            <i class="fas fa-times-circle mr-1"></i> Cancelado
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('movimientos.show', $movimiento) }}" 
                                           class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-blue-100 text-blue-600 hover:bg-blue-200 transition"
                                           title="Ver detalles">
                                            <i class="fas fa-eye text-lg"></i>
                                        </a>
                                        @if($movimiento->estado != 'conciliado')
                                        <a href="{{ route('movimientos.edit', $movimiento) }}" 
                                           class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-indigo-100 text-indigo-600 hover:bg-indigo-200 transition"
                                           title="Editar">
                                            <i class="fas fa-edit text-lg"></i>
                                        </a>
                                        <form action="{{ route('movimientos.destroy', $movimiento) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-red-100 text-red-600 hover:bg-red-200 transition"
                                                    onclick="return confirm('¿Está seguro de eliminar este movimiento?')"
                                                    title="Eliminar">
                                                <i class="fas fa-trash text-lg"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            <!-- Fila de detalles expandible -->
                            <tr id="detail-mov-{{ $movimiento->id }}" class="hidden detail-row bg-gray-50">
                                <td colspan="7" class="px-8 py-4">
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                        <div>
                                            <p class="text-gray-600 font-semibold">Cuenta Bancaria:</p>
                                            <p>{{ $movimiento->cuentaBancaria->nombre_cuenta }}</p>
                                            <p class="text-xs text-gray-500">{{ $movimiento->cuentaBancaria->banco->nombre }}</p>
                                        </div>
                                        @if($movimiento->referencia)
                                        <div>
                                            <p class="text-gray-600 font-semibold">Referencia:</p>
                                            <p class="font-mono">{{ $movimiento->referencia }}</p>
                                        </div>
                                        @endif
                                        @if($movimiento->beneficiario)
                                        <div>
                                            <p class="text-gray-600 font-semibold">Beneficiario:</p>
                                            <p>{{ $movimiento->beneficiario }}</p>
                                        </div>
                                        @endif
                                        @if($movimiento->categoria)
                                        <div>
                                            <p class="text-gray-600 font-semibold">Categoría:</p>
                                            <p>{{ $movimiento->categoria }}</p>
                                        </div>
                                        @endif
                                        <div>
                                            <p class="text-gray-600 font-semibold">Hora del Movimiento:</p>
                                            <p>{{ $movimiento->fecha_movimiento->format('d/m/Y H:i:s') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-gray-600 font-semibold">Registrado:</p>
                                            <p>{{ $movimiento->created_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                        @if($movimiento->descripcion)
                                        <div class="col-span-2 md:col-span-4">
                                            <p class="text-gray-600 font-semibold">Descripción Completa:</p>
                                            <p class="mt-1 bg-white p-2 rounded border border-gray-200">{{ $movimiento->descripcion }}</p>
                                        </div>
                                        @endif
                                        <div class="col-span-2 md:col-span-4">
                                            <p class="text-gray-600 font-semibold">Saldo después del movimiento:</p>
                                            <p class="text-lg font-bold {{ $movimiento->tipo == 'cargo' ? 'text-red-600' : 'text-green-600' }}">
                                                Estimado: ${{ number_format($movimiento->cuentaBancaria->saldo_actual, 2) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-inbox text-gray-300 text-5xl mb-3"></i>
                                        <p class="text-gray-500 text-lg">No hay movimientos registrados</p>
                                        <p class="text-gray-400 text-sm mt-1">Comience agregando un nuevo movimiento</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Paginación -->
                @if($movimientos->hasPages())
                <div class="mt-6 border-t border-gray-200 pt-4">
                    {{ $movimientos->withQueryString()->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection