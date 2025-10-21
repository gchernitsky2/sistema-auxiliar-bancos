@extends('layouts.app-gray')

@section('content')
    <!-- Actions Bar -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-calendar-check mr-2" style="color: var(--accent);"></i>
                Pagos por Realizar
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Gestiona los pagos pendientes y próximos vencimientos
            </p>
        </div>
        <div class="flex gap-2">
            <button onclick="openAddPaymentModal()" class="btn-gray">
                <i class="fas fa-plus mr-2"></i>
                Nuevo Pago
            </button>
            <button onclick="exportPayments()" class="btn-gray-outline">
                <i class="fas fa-download mr-2"></i>
                Exportar
            </button>
        </div>
    </div>

    <!-- Tabs -->
    <div class="gray-card mb-6" style="padding: 0;">
        <div style="display: flex; border-bottom: 2px solid var(--border-primary);">
            <button id="tab-pagos" class="tab-button active" onclick="switchTab('pagos')" style="flex: 1; padding: 1rem; background: transparent; border: none; color: var(--text-muted); font-weight: 600; cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s;">
                <i class="fas fa-calendar-check mr-2"></i>Pagos por Realizar
            </button>
            <button id="tab-relacion" class="tab-button" onclick="switchTab('relacion')" style="flex: 1; padding: 1rem; background: transparent; border: none; color: var(--text-muted); font-weight: 600; cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s;">
                <i class="fas fa-link mr-2"></i>RENTAS GENERADAS VS PAGADAS
            </button>
        </div>
    </div>

    <!-- Tab Content: Pagos por Realizar -->
    <div id="content-pagos" class="tab-content">
        <!-- Stats Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-6 gap-3 mb-6">
        <div class="gray-card" style="border-left: 4px solid #ef4444; padding: 1rem;">
            <div class="text-center">
                <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 0.5rem;">
                    <i class="fas fa-exclamation-triangle" style="color: #ef4444; font-size: 1.25rem; margin-right: 0.5rem;"></i>
                    <span style="color: var(--text-muted); font-size: 0.8rem; font-weight: 500; text-transform: uppercase;">Vencidos</span>
                </div>
                <p style="color: #ef4444; font-size: 1.75rem; font-weight: 700; margin: 0;">{{ $stats['vencidos'] }}</p>
            </div>
        </div>
        
        <div class="gray-card" style="border-left: 4px solid #f59e0b; padding: 1rem;">
            <div class="text-center">
                <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 0.5rem;">
                    <i class="fas fa-clock" style="color: #f59e0b; font-size: 1.25rem; margin-right: 0.5rem;"></i>
                    <span style="color: var(--text-muted); font-size: 0.8rem; font-weight: 500; text-transform: uppercase;">Hoy</span>
                </div>
                <p style="color: #f59e0b; font-size: 1.75rem; font-weight: 700; margin: 0;">{{ $stats['hoy'] }}</p>
            </div>
        </div>
        
        <div class="gray-card" style="border-left: 4px solid var(--accent); padding: 1rem;">
            <div class="text-center">
                <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 0.5rem;">
                    <i class="fas fa-calendar-week" style="color: var(--accent); font-size: 1.25rem; margin-right: 0.5rem;"></i>
                    <span style="color: var(--text-muted); font-size: 0.8rem; font-weight: 500; text-transform: uppercase;">7 Días</span>
                </div>
                <p style="color: var(--text-primary); font-size: 1.75rem; font-weight: 700; margin: 0;">{{ $stats['proximos'] }}</p>
            </div>
        </div>
        
        <div class="gray-card" style="border-left: 4px solid #22c55e; padding: 1rem;">
            <div class="text-center">
                <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 0.5rem;">
                    <i class="fas fa-dollar-sign" style="color: #22c55e; font-size: 1.25rem; margin-right: 0.5rem;"></i>
                    <span style="color: var(--text-muted); font-size: 0.8rem; font-weight: 500; text-transform: uppercase;">Pendiente</span>
                </div>
                <p style="color: #22c55e; font-size: 1.4rem; font-weight: 700; margin: 0;">${{ number_format($stats['total'], 0) }}</p>
            </div>
        </div>

        @php
            $ingresosMes = \App\Models\Movimiento::whereHas('tipoMovimiento', function($q) {
                $q->where('tipo', 'ingreso');
            })->whereMonth('fecha', now()->month)->sum('monto') ?? 0;
            
            $gastosMes = \App\Models\Movimiento::whereHas('tipoMovimiento', function($q) {
                $q->where('tipo', 'egreso');
            })->whereMonth('fecha', now()->month)->sum('monto') ?? 0;
        @endphp
        
        <div class="gray-card" style="border-left: 4px solid #10b981; padding: 1rem;">
            <div class="text-center">
                <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 0.5rem;">
                    <i class="fas fa-arrow-up" style="color: #10b981; font-size: 1.25rem; margin-right: 0.5rem;"></i>
                    <span style="color: var(--text-muted); font-size: 0.8rem; font-weight: 500; text-transform: uppercase;">Ingresos</span>
                </div>
                <p style="color: #10b981; font-size: 1.4rem; font-weight: 700; margin: 0;">${{ number_format($ingresosMes, 0) }}</p>
            </div>
        </div>
        
        <div class="gray-card" style="border-left: 4px solid #8b5cf6; padding: 1rem;">
            <div class="text-center">
                <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 0.5rem;">
                    <i class="fas fa-chart-pie" style="color: #8b5cf6; font-size: 1.25rem; margin-right: 0.5rem;"></i>
                    <span style="color: var(--text-muted); font-size: 0.8rem; font-weight: 500; text-transform: uppercase;">Balance</span>
                </div>
                <p style="color: {{ ($ingresosMes - $gastosMes) >= 0 ? '#10b981' : '#ef4444' }}; font-size: 1.4rem; font-weight: 700; margin: 0;">
                    ${{ number_format($ingresosMes - $gastosMes, 0) }}
                </p>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="gray-card mb-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                    <i class="fas fa-search mr-1"></i>Buscar
                </label>
                <input type="text" class="input-gray" id="search_pagos" placeholder="Buscar por concepto, beneficiario..." onkeyup="filtrarPagos()">
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                    <i class="fas fa-calendar mr-1"></i>Fecha desde
                </label>
                <input type="date" class="input-gray" id="fecha_desde_pagos" onchange="filtrarPagos()">
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                    <i class="fas fa-calendar-check mr-1"></i>Fecha hasta
                </label>
                <input type="date" class="input-gray" id="fecha_hasta_pagos" onchange="filtrarPagos()">
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                    <i class="fas fa-flag mr-1"></i>Estado
                </label>
                <select class="input-gray" id="estado_filter_pagos" onchange="filtrarPagos()">
                    <option value="">Todos</option>
                    <option value="vencido">Vencido</option>
                    <option value="hoy">Vence Hoy</option>
                    <option value="pendiente">Próximo</option>
                    <option value="pagado">Pagado</option>
                </select>
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                    <i class="fas fa-tag mr-1"></i>Categoría
                </label>
                <select class="input-gray" id="categoria_filter_pagos" onchange="filtrarPagos()">
                    <option value="">Todas</option>
                    <option value="renta">Renta</option>
                    <option value="servicios">Servicios</option>
                    <option value="nomina">Nómina</option>
                    <option value="impuestos">Impuestos</option>
                    <option value="proveedores">Proveedores</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="gray-card">
        <div class="overflow-x-auto">
            <table class="gray-table" id="tablaPagos">
                <thead>
                    <tr>
                        <th class="sortable" onclick="sortTablePagos(0)" style="cursor: pointer;">
                            ID <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                        </th>
                        <th class="sortable" onclick="sortTablePagos(1)" style="cursor: pointer;">
                            Fecha de Pago <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                        </th>
                        <th class="sortable" onclick="sortTablePagos(2)" style="cursor: pointer;">
                            Concepto <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                        </th>
                        <th class="sortable" onclick="sortTablePagos(3)" style="cursor: pointer;">
                            Categoría <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                        </th>
                        <th class="sortable" onclick="sortTablePagos(4)" style="cursor: pointer;">
                            Beneficiario <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                        </th>
                        <th class="sortable" onclick="sortTablePagos(5)" style="cursor: pointer;">
                            Importe <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                        </th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pagos as $pago)
                        <tr class="pago-row" onclick="verDetallePago({{ $pago->id }}, event)" style="cursor: pointer;"
                            data-pago-id="{{ $pago->id }}"
                            data-fecha="{{ $pago->fecha_pago->format('Y-m-d') }}"
                            data-concepto="{{ $pago->concepto }}"
                            data-beneficiario="{{ $pago->beneficiario ?? '' }}"
                            data-categoria="{{ $pago->categoria ?? '' }}"
                            data-importe="{{ $pago->importe }}"
                            data-estado="{{ $pago->estado }}">
                            <td>{{ $pago->id }}</td>
                            <td>
                                @php
                                    $fecha = $pago->fecha_pago;
                                    $hoy = \Carbon\Carbon::today();
                                    $diasDiff = $fecha->diffInDays($hoy, false);
                                @endphp
                                <span style="font-weight: 500;">{{ $fecha->format('d/m/Y') }}</span>
                                @if($diasDiff > 0)
                                    <small style="color: #ef4444; display: block;">Vencido hace {{ $diasDiff }} días</small>
                                @elseif($diasDiff == 0)
                                    <small style="color: #f59e0b; display: block;">Vence hoy</small>
                                @else
                                    <small style="color: var(--text-muted); display: block;">En {{ abs($diasDiff) }} días</small>
                                @endif
                            </td>
                            <td>{{ $pago->concepto }}</td>
                            <td>
                                <span class="badge-gray">{{ $pago->categoria ?? 'Sin categoría' }}</span>
                            </td>
                            <td>{{ $pago->beneficiario ?? '-' }}</td>
                            <td style="font-weight: 600; color: var(--text-primary);">
                                ${{ number_format($pago->importe, 2) }}
                            </td>
                            <td>
                                @if($pago->estado == 'vencido')
                                    <span style="color: #ef4444; font-weight: 500;">
                                        <i class="fas fa-exclamation-circle mr-1"></i>Vencido
                                    </span>
                                @elseif($pago->estado == 'hoy')
                                    <span style="color: #f59e0b; font-weight: 500;">
                                        <i class="fas fa-clock mr-1"></i>Vence Hoy
                                    </span>
                                @elseif($pago->estado == 'pendiente')
                                    <span style="color: var(--accent); font-weight: 500;">
                                        <i class="fas fa-calendar mr-1"></i>Próximo
                                    </span>
                                @else
                                    <span style="color: #22c55e; font-weight: 500;">
                                        <i class="fas fa-check-circle mr-1"></i>Pagado
                                    </span>
                                @endif
                            </td>
                            <td onclick="event.stopPropagation()">
                                <div class="flex gap-2">
                                    <button onclick="editarPago({{ $pago->id }})"
                                            class="text-blue-600 hover:text-blue-800"
                                            title="Editar"
                                            style="padding: 0.25rem 0.5rem; background: transparent; border: none; cursor: pointer;">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="marcarPagado({{ $pago->id }})"
                                            class="text-green-600 hover:text-green-800"
                                            title="Marcar como pagado"
                                            style="padding: 0.25rem 0.5rem; background: transparent; border: none; cursor: pointer;">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button onclick="eliminarPago({{ $pago->id }})"
                                            class="text-red-600 hover:text-red-800"
                                            title="Eliminar"
                                            style="padding: 0.25rem 0.5rem; background: transparent; border: none; cursor: pointer;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tab Content: RENTAS GENERADAS VS PAGADAS -->
<div id="content-relacion" class="tab-content" style="display: none;">
    <div class="gray-card">
        <h3 style="color: var(--text-primary); font-weight: 600; font-size: 1.125rem; margin-bottom: 1.5rem;">
            <i class="fas fa-link mr-2" style="color: var(--accent);"></i>
            Relación entre Rentas Generadas y Rentas Cobradas
        </h3>

        <!-- Filters for Relación -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                    <i class="fas fa-calendar mr-1"></i>Mes
                </label>
                <select class="input-gray" id="mes_relacion" onchange="cargarRelacionPagos()">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ $i == date('n') ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                    <i class="fas fa-calendar-alt mr-1"></i>Año
                </label>
                <select class="input-gray" id="ano_relacion" onchange="cargarRelacionPagos()">
                    @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="flex items-end">
                <button class="btn-gray w-full" onclick="cargarRelacionPagos()">
                    <i class="fas fa-sync mr-2"></i>
                    Actualizar
                </button>
            </div>
        </div>

        <!-- Relación Table -->
        <div class="overflow-x-auto">
            <table class="gray-table" id="tablaRelacion">
                <thead>
                    <tr>
                        <th>Inmueble</th>
                        <th>Inquilino</th>
                        <th>Renta Generada</th>
                        <th>Fecha Generada</th>
                        <th>Renta Cobrada</th>
                        <th>Fecha Cobro</th>
                        <th>Diferencia</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody id="tbody-relacion">
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            <i class="fas fa-spinner fa-spin mr-2"></i>
                            Cargando datos...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

    <!-- Financial Analytics Dashboard (moved down) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Gráfico de Flujo de Caja -->
        <div class="gray-card" style="padding: 1.5rem;">
            <div class="flex justify-between items-center mb-4">
                <h3 style="color: var(--text-primary); font-weight: 600; font-size: 1.125rem;">
                    <i class="fas fa-chart-line mr-2" style="color: var(--accent);"></i>
                    Flujo de Caja Mensual
                </h3>
                <div class="flex gap-2">
                    <button onclick="toggleChartType('cashflow')" class="btn-gray-outline" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                        <i class="fas fa-exchange-alt mr-1"></i>Cambiar Vista
                    </button>
                </div>
            </div>
            <div style="height: 300px; position: relative;">
                <canvas id="cashflowChart" style="width: 100%; height: 100%;"></canvas>
            </div>
        </div>

        <!-- Distribución por Categorías -->
        <div class="gray-card" style="padding: 1.5rem;">
            <div class="flex justify-between items-center mb-4">
                <h3 style="color: var(--text-primary); font-weight: 600; font-size: 1.125rem;">
                    <i class="fas fa-chart-pie mr-2" style="color: var(--accent);"></i>
                    Gastos por Categoría
                </h3>
                <select id="categoryPeriod" class="input-gray" style="font-size: 0.875rem; padding: 0.25rem 0.5rem;" onchange="updateCategoryChart()">
                    <option value="month">Este Mes</option>
                    <option value="quarter">Este Trimestre</option>
                    <option value="year">Este Año</option>
                </select>
            </div>
            <div style="height: 300px; position: relative;">
                <canvas id="categoryChart" style="width: 100%; height: 100%;"></canvas>
            </div>
        </div>
    </div>

    <!-- Financial Insights & Trends -->
    <div class="gray-card mb-6" style="padding: 1.5rem;">
        <h3 style="color: var(--text-primary); font-weight: 600; font-size: 1.125rem; margin-bottom: 1rem;">
            <i class="fas fa-lightbulb mr-2" style="color: var(--accent);"></i>
            Análisis Financiero Inteligente
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.1)); padding: 1rem; border-radius: 8px; border-left: 4px solid #10b981;">
                <div class="flex items-center mb-2">
                    <i class="fas fa-trending-up" style="color: #10b981; margin-right: 0.5rem;"></i>
                    <span style="color: var(--text-primary); font-weight: 600; font-size: 0.875rem;">Tendencia Positiva</span>
                </div>
                <p style="color: var(--text-secondary); font-size: 0.8rem; margin: 0;">
                    Tus ingresos han aumentado un <strong>12%</strong> comparado con el mes anterior.
                </p>
            </div>
            
            <div style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.1)); padding: 1rem; border-radius: 8px; border-left: 4px solid #f59e0b;">
                <div class="flex items-center mb-2">
                    <i class="fas fa-exclamation-triangle" style="color: #f59e0b; margin-right: 0.5rem;"></i>
                    <span style="color: var(--text-primary); font-weight: 600; font-size: 0.875rem;">Alerta de Gasto</span>
                </div>
                <p style="color: var(--text-secondary); font-size: 0.8rem; margin: 0;">
                    Los gastos en <strong>servicios</strong> superaron el presupuesto en un <strong>8%</strong>.
                </p>
            </div>
            
            <div style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(124, 58, 237, 0.1)); padding: 1rem; border-radius: 8px; border-left: 4px solid #8b5cf6;">
                <div class="flex items-center mb-2">
                    <i class="fas fa-chart-bar" style="color: #8b5cf6; margin-right: 0.5rem;"></i>
                    <span style="color: var(--text-primary); font-weight: 600; font-size: 0.875rem;">Proyección</span>
                </div>
                <p style="color: var(--text-secondary); font-size: 0.8rem; margin: 0;">
                    Con el ritmo actual, el ahorro mensual será de <strong>${{ number_format(($ingresosMes - $gastosMes) * 1.05, 0) }}</strong>.
                </p>
            </div>
        </div>
    </div>

    <!-- Quick Actions for Financial Management -->
    <div class="gray-card mb-6" style="padding: 1.5rem;">
        <h3 style="color: var(--text-primary); font-weight: 600; font-size: 1.125rem; margin-bottom: 1rem;">
            <i class="fas fa-rocket mr-2" style="color: var(--accent);"></i>
            Gestión Financiera Rápida
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <button onclick="openIncomeModal()" class="btn-gray" style="display: flex; flex-direction: column; align-items: center; padding: 1rem; text-align: center;">
                <i class="fas fa-plus-circle" style="font-size: 1.5rem; color: #10b981; margin-bottom: 0.5rem;"></i>
                <span style="font-size: 0.875rem;">Registrar Ingreso</span>
            </button>
            
            <button onclick="openExpenseModal()" class="btn-gray" style="display: flex; flex-direction: column; align-items: center; padding: 1rem; text-align: center;">
                <i class="fas fa-minus-circle" style="font-size: 1.5rem; color: #ef4444; margin-bottom: 0.5rem;"></i>
                <span style="font-size: 0.875rem;">Registrar Gasto</span>
            </button>
            
            <button onclick="openBudgetModal()" class="btn-gray" style="display: flex; flex-direction: column; align-items: center; padding: 1rem; text-align: center;">
                <i class="fas fa-calculator" style="font-size: 1.5rem; color: #8b5cf6; margin-bottom: 0.5rem;"></i>
                <span style="font-size: 0.875rem;">Crear Presupuesto</span>
            </button>
            
            <button onclick="generateReport()" class="btn-gray" style="display: flex; flex-direction: column; align-items: center; padding: 1rem; text-align: center;">
                <i class="fas fa-file-pdf" style="font-size: 1.5rem; color: #f59e0b; margin-bottom: 0.5rem;"></i>
                <span style="font-size: 0.875rem;">Generar Reporte</span>
            </button>
        </div>
    </div>

    <!-- Provider/Beneficiary Management (moved down) -->
    <div class="gray-card mb-6" style="padding: 1.5rem;">
        <div class="flex justify-between items-center mb-4">
            <h3 style="color: var(--text-primary); font-weight: 600; font-size: 1.125rem;">
                <i class="fas fa-users mr-2" style="color: var(--accent);"></i>
                Gestión de Proveedores y Beneficiarios
            </h3>
            <div class="flex gap-2">
                <button onclick="openProviderModal()" class="btn-gray">
                    <i class="fas fa-plus mr-2"></i>Nuevo Proveedor
                </button>
                <button onclick="openBeneficiaryModal()" class="btn-gray-outline">
                    <i class="fas fa-user-plus mr-2"></i>Nuevo Beneficiario
                </button>
            </div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Top Providers -->
            <div>
                <h4 style="color: var(--text-primary); font-weight: 600; margin-bottom: 1rem; font-size: 1rem;">
                    <i class="fas fa-star mr-2" style="color: #f59e0b;"></i>
                    Principales Proveedores
                </h4>
                <div class="space-y-3">
                    @php
                        $topProveedores = [
                            ['nombre' => 'Servicios Eléctricos SA', 'categoria' => 'Servicios', 'monto' => 150000, 'pagos' => 12],
                            ['nombre' => 'Inmobiliaria Centro', 'categoria' => 'Renta', 'monto' => 250000, 'pagos' => 6],
                            ['nombre' => 'Proveedora Tech', 'categoria' => 'Equipos', 'monto' => 80000, 'pagos' => 8],
                            ['nombre' => 'Marketing Digital Pro', 'categoria' => 'Marketing', 'monto' => 65000, 'pagos' => 4]
                        ];
                    @endphp
                    
                    @foreach($topProveedores as $proveedor)
                        <div style="background: var(--bg-secondary); padding: 1rem; border-radius: 8px; border-left: 4px solid var(--accent);">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h5 style="color: var(--text-primary); font-weight: 600; margin-bottom: 0.25rem;">
                                        {{ $proveedor['nombre'] }}
                                    </h5>
                                    <p style="color: var(--text-muted); font-size: 0.875rem; margin: 0;">
                                        <span class="badge-gray">{{ $proveedor['categoria'] }}</span>
                                        • {{ $proveedor['pagos'] }} pagos realizados
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p style="color: var(--text-primary); font-weight: 600; margin: 0;">
                                        ${{ number_format($proveedor['monto'], 0) }}
                                    </p>
                                    <p style="color: var(--text-muted); font-size: 0.75rem; margin: 0;">Total pagado</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Payment Distribution -->
            <div>
                <h4 style="color: var(--text-primary); font-weight: 600; margin-bottom: 1rem; font-size: 1rem;">
                    <i class="fas fa-chart-pie mr-2" style="color: #8b5cf6;"></i>
                    Distribución de Pagos por Tipo
                </h4>
                <div style="height: 250px; position: relative;">
                    <canvas id="providerChart" style="width: 100%; height: 100%;"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Payment Frequency Analysis -->
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-primary);">
            <h4 style="color: var(--text-primary); font-weight: 600; margin-bottom: 1rem; font-size: 1rem;">
                <i class="fas fa-calendar-alt mr-2" style="color: #10b981;"></i>
                Análisis de Frecuencia de Pagos
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div style="background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(21, 128, 61, 0.1)); padding: 1rem; border-radius: 8px; text-center;">
                    <i class="fas fa-calendar-day" style="color: #22c55e; font-size: 2rem; margin-bottom: 0.5rem;"></i>
                    <p style="color: var(--text-primary); font-weight: 600; font-size: 1.5rem; margin: 0;">8</p>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin: 0;">Pagos Diarios</p>
                </div>
                <div style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(29, 78, 216, 0.1)); padding: 1rem; border-radius: 8px; text-center;">
                    <i class="fas fa-calendar-week" style="color: #3b82f6; font-size: 2rem; margin-bottom: 0.5rem;"></i>
                    <p style="color: var(--text-primary); font-weight: 600; font-size: 1.5rem; margin: 0;">24</p>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin: 0;">Pagos Semanales</p>
                </div>
                <div style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(109, 40, 217, 0.1)); padding: 1rem; border-radius: 8px; text-center;">
                    <i class="fas fa-calendar" style="color: #8b5cf6; font-size: 2rem; margin-bottom: 0.5rem;"></i>
                    <p style="color: var(--text-primary); font-weight: 600; font-size: 1.5rem; margin: 0;">156</p>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin: 0;">Pagos Mensuales</p>
                </div>
                <div style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.1)); padding: 1rem; border-radius: 8px; text-center;">
                    <i class="fas fa-calendar-check" style="color: #f59e0b; font-size: 2rem; margin-bottom: 0.5rem;"></i>
                    <p style="color: var(--text-primary); font-weight: 600; font-size: 1.5rem; margin: 0;">12</p>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin: 0;">Pagos Anuales</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Projections & Budget Management -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Monthly Budget Overview -->
        <div class="gray-card" style="padding: 1.5rem;">
            <div class="flex justify-between items-center mb-4">
                <h3 style="color: var(--text-primary); font-weight: 600; font-size: 1.125rem;">
                    <i class="fas fa-chart-bar mr-2" style="color: var(--accent);"></i>
                    Presupuesto Mensual
                </h3>
                <button onclick="openBudgetModal()" class="btn-gray-outline" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                    <i class="fas fa-plus mr-1"></i>Nuevo
                </button>
            </div>
            
            @php
                $budgetCategories = [
                    ['name' => 'Renta', 'budgeted' => 180000, 'spent' => 175000, 'color' => '#ef4444'],
                    ['name' => 'Servicios', 'budgeted' => 80000, 'spent' => 85000, 'color' => '#f59e0b'],
                    ['name' => 'Nómina', 'budgeted' => 350000, 'spent' => 340000, 'color' => '#10b981'],
                    ['name' => 'Marketing', 'budgeted' => 50000, 'spent' => 42000, 'color' => '#8b5cf6'],
                ];
            @endphp
            
            <div class="space-y-4">
                @foreach($budgetCategories as $budget)
                    @php
                        $percentage = ($budget['spent'] / $budget['budgeted']) * 100;
                        $isOverBudget = $percentage > 100;
                    @endphp
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <h4 style="color: var(--text-primary); font-weight: 500; font-size: 0.875rem;">
                                {{ $budget['name'] }}
                            </h4>
                            <div class="text-right">
                                <span style="color: {{ $isOverBudget ? '#ef4444' : 'var(--text-primary)' }}; font-weight: 600; font-size: 0.875rem;">
                                    ${{ number_format($budget['spent'], 0) }}
                                </span>
                                <span style="color: var(--text-muted); font-size: 0.75rem;">
                                    / ${{ number_format($budget['budgeted'], 0) }}
                                </span>
                            </div>
                        </div>
                        <div style="background: var(--bg-secondary); border-radius: 6px; height: 8px; overflow: hidden;">
                            <div style="
                                background: {{ $isOverBudget ? '#ef4444' : $budget['color'] }}; 
                                height: 100%; 
                                width: {{ min($percentage, 100) }}%; 
                                transition: width 0.3s ease;
                                {{ $isOverBudget ? 'animation: pulse 2s infinite;' : '' }}
                            "></div>
                        </div>
                        <div class="flex justify-between items-center mt-1">
                            <span style="color: {{ $isOverBudget ? '#ef4444' : $budget['color'] }}; font-size: 0.75rem; font-weight: 500;">
                                {{ number_format($percentage, 1) }}%
                            </span>
                            @if($isOverBudget)
                                <span style="color: #ef4444; font-size: 0.75rem;">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                    Sobre presupuesto
                                </span>
                            @else
                                <span style="color: var(--text-muted); font-size: 0.75rem;">
                                    ${{ number_format($budget['budgeted'] - $budget['spent'], 0) }} restante
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        
        <!-- Financial Projections -->
        <div class="gray-card" style="padding: 1.5rem;">
            <div class="flex justify-between items-center mb-4">
                <h3 style="color: var(--text-primary); font-weight: 600; font-size: 1.125rem;">
                    <i class="fas fa-crystal-ball mr-2" style="color: var(--accent);"></i>
                    Proyecciones Financieras
                </h3>
                <select class="input-gray" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                    <option>Próximos 3 meses</option>
                    <option>Próximos 6 meses</option>
                    <option>Próximo año</option>
                </select>
            </div>
            
            @php
                $projections = [
                    ['month' => 'Julio', 'income' => $ingresosMes * 1.05, 'expenses' => $gastosMes * 0.98],
                    ['month' => 'Agosto', 'income' => $ingresosMes * 1.08, 'expenses' => $gastosMes * 1.02],
                    ['month' => 'Septiembre', 'income' => $ingresosMes * 1.12, 'expenses' => $gastosMes * 1.05],
                ];
            @endphp
            
            <div class="space-y-4">
                @foreach($projections as $projection)
                    @php
                        $netIncome = $projection['income'] - $projection['expenses'];
                        $isPositive = $netIncome > 0;
                    @endphp
                    <div style="background: var(--bg-secondary); padding: 1rem; border-radius: 8px; border-left: 4px solid {{ $isPositive ? '#10b981' : '#ef4444' }};">
                        <div class="flex justify-between items-center mb-2">
                            <h4 style="color: var(--text-primary); font-weight: 600; font-size: 1rem;">
                                {{ $projection['month'] }} 2024
                            </h4>
                            <span style="color: {{ $isPositive ? '#10b981' : '#ef4444' }}; font-weight: 600;">
                                {{ $isPositive ? '+' : '' }}${{ number_format($netIncome, 0) }}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span style="color: var(--text-muted);">Ingresos</span>
                                <p style="color: #10b981; font-weight: 600; margin: 0;">
                                    ${{ number_format($projection['income'], 0) }}
                                </p>
                            </div>
                            <div>
                                <span style="color: var(--text-muted);">Gastos</span>
                                <p style="color: #ef4444; font-weight: 600; margin: 0;">
                                    ${{ number_format($projection['expenses'], 0) }}
                                </p>
                            </div>
                        </div>
                        <div style="margin-top: 0.5rem;">
                            <div style="background: var(--bg-primary); border-radius: 4px; height: 6px; overflow: hidden;">
                                @php
                                    $total = $projection['income'] + $projection['expenses'];
                                    $incomePercentage = $total > 0 ? ($projection['income'] / $total) * 100 : 0;
                                @endphp
                                <div style="background: #10b981; height: 100%; width: {{ $incomePercentage }}%; transition: width 0.3s ease;"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Savings Goal -->
            <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--border-primary);">
                <div class="flex justify-between items-center mb-2">
                    <h4 style="color: var(--text-primary); font-weight: 600; font-size: 0.875rem;">
                        <i class="fas fa-piggy-bank mr-2" style="color: #f59e0b;"></i>
                        Meta de Ahorro Trimestral
                    </h4>
                    <span style="color: var(--text-primary); font-weight: 600;">
                        ${{ number_format(($ingresosMes - $gastosMes) * 3, 0) }}
                    </span>
                </div>
                @php
                    $savingsGoal = 500000;
                    $currentSavings = ($ingresosMes - $gastosMes) * 3;
                    $savingsProgress = ($currentSavings / $savingsGoal) * 100;
                @endphp
                <div style="background: var(--bg-secondary); border-radius: 6px; height: 10px; overflow: hidden; margin-bottom: 0.5rem;">
                    <div style="background: linear-gradient(90deg, #f59e0b, #d97706); height: 100%; width: {{ min($savingsProgress, 100) }}%; transition: width 0.3s ease;"></div>
                </div>
                <div class="flex justify-between text-sm">
                    <span style="color: var(--text-muted);">Progreso: {{ number_format($savingsProgress, 1) }}%</span>
                    <span style="color: var(--text-muted);">Meta: ${{ number_format($savingsGoal, 0) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Adding Payment -->
    <div id="payment-modal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-plus-circle mr-2"></i>Nuevo Pago Programado</h2>
                <button class="modal-close" onclick="closePaymentModal()">×</button>
            </div>
            <div class="modal-body">
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="form-label">
                            <i class="fas fa-calendar mr-1"></i>
                            Fecha de Pago <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="date" id="payment-date" class="input-gray" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div>
                        <label class="form-label">
                            <i class="fas fa-edit mr-1"></i>
                            Concepto <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="text" id="payment-concept" class="input-gray" placeholder="Descripción del pago" required>
                    </div>
                    <div>
                        <label class="form-label">
                            <i class="fas fa-user mr-1"></i>
                            Beneficiario
                        </label>
                        <select id="payment-beneficiary" class="input-gray">
                            <option value="">Seleccionar beneficiario...</option>
                            @foreach($beneficiarios as $beneficiario)
                                <option value="{{ $beneficiario->valor }}">{{ $beneficiario->valor }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">
                            <i class="fas fa-tag mr-1"></i>
                            Categoría
                        </label>
                        <select id="payment-category" class="input-gray">
                            <optgroup label="📍 Gastos Operativos">
                                <option value="renta">🏢 Renta y Alquileres</option>
                                <option value="servicios">⚡ Servicios Públicos</option>
                                <option value="internet">🌐 Internet y Telecomunicaciones</option>
                                <option value="mantenimiento">🔧 Mantenimiento y Reparaciones</option>
                                <option value="seguridad">🛡️ Seguridad y Vigilancia</option>
                            </optgroup>
                            <optgroup label="👥 Recursos Humanos">
                                <option value="nomina">💰 Nómina y Salarios</option>
                                <option value="prestaciones">🎁 Prestaciones y Beneficios</option>
                                <option value="capacitacion">📚 Capacitación</option>
                                <option value="seguros_empleados">🏥 Seguros de Empleados</option>
                            </optgroup>
                            <optgroup label="🏛️ Gobierno y Legal">
                                <option value="impuestos">🏛️ Impuestos</option>
                                <option value="licencias">📄 Licencias y Permisos</option>
                                <option value="legal">⚖️ Servicios Legales</option>
                                <option value="auditoria">🔍 Auditoría</option>
                            </optgroup>
                            <optgroup label="🏪 Proveedores y Compras">
                                <option value="proveedores">📦 Proveedores</option>
                                <option value="inventario">📋 Inventario</option>
                                <option value="equipos">💻 Equipos y Tecnología</option>
                                <option value="oficina">🗂️ Suministros de Oficina</option>
                            </optgroup>
                            <optgroup label="📈 Marketing y Ventas">
                                <option value="marketing">📢 Marketing y Publicidad</option>
                                <option value="eventos">🎉 Eventos y Conferencias</option>
                                <option value="viajes">✈️ Viajes y Representación</option>
                            </optgroup>
                            <optgroup label="💼 Financiero">
                                <option value="financieros">🏦 Gastos Financieros</option>
                                <option value="seguros">🛡️ Seguros</option>
                                <option value="inversiones">📊 Inversiones</option>
                            </optgroup>
                            <optgroup label="🎯 Otros">
                                <option value="donaciones">❤️ Donaciones</option>
                                <option value="otros">📌 Otros</option>
                            </optgroup>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">
                            <i class="fas fa-dollar-sign mr-1"></i>
                            Importe <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="text" id="payment-amount" class="input-gray" placeholder="$0.00" onblur="formatCurrency(this)" onfocus="removeCurrencyFormat(this)" required>
                    </div>
                    <div>
                        <label class="form-label">
                            <i class="fas fa-sync mr-1"></i>
                            Recurrencia
                        </label>
                        <select id="payment-recurrence" class="input-gray">
                            <option value="unico">Pago Único</option>
                            <option value="semanal">Semanal</option>
                            <option value="quincenal">Quincenal</option>
                            <option value="mensual">Mensual</option>
                            <option value="anual">Anual</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-gray-outline" onclick="closePaymentModal()">
                    <i class="fas fa-times mr-2"></i>Cancelar
                </button>
                <button class="btn-gray" onclick="savePayment()">
                    <i class="fas fa-save mr-2"></i>Guardar Pago
                </button>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    /* Tabs styling */
    .tab-button.active {
        color: var(--accent) !important;
        border-bottom-color: var(--accent) !important;
    }

    /* Table row hover effect */
    .pago-row:hover {
        background-color: rgba(139, 92, 246, 0.1) !important;
        transition: background-color 0.2s ease;
    }

    .pago-row {
        transition: background-color 0.2s ease;
    }

    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .modal-content {
        background: var(--bg-card);
        border-radius: 12px;
        max-width: 500px;
        width: 90%;
        max-height: 90vh;
        overflow: hidden;
        box-shadow: var(--shadow-xl);
    }
    
    .modal-header {
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-primary);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--bg-secondary);
    }
    
    .modal-header h2 {
        margin: 0;
        color: var(--text-primary);
        font-size: 1.125rem;
    }
    
    .modal-close {
        background: transparent;
        border: none;
        color: var(--text-muted);
        font-size: 1.5rem;
        cursor: pointer;
        padding: 0;
        width: 30px;
        height: 30px;
    }
    
    .modal-body {
        padding: 1.5rem;
        overflow-y: auto;
        max-height: calc(90vh - 140px);
    }
    
    .modal-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--border-primary);
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
        background: var(--bg-secondary);
    }
    
    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--text-secondary);
        font-size: 0.875rem;
        font-weight: 500;
    }
</style>
@endpush

@push('styles')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@push('scripts')
<script>
    // Sorting functionality
    let sortDirectionPagos = {};
    
    function sortTablePagos(columnIndex) {
        const table = document.getElementById('tablaPagos');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const header = table.querySelectorAll('th')[columnIndex];
        
        // Change sort direction
        if (!sortDirectionPagos[columnIndex]) {
            sortDirectionPagos[columnIndex] = 'asc';
        } else {
            sortDirectionPagos[columnIndex] = sortDirectionPagos[columnIndex] === 'asc' ? 'desc' : 'asc';
        }
        
        // Update icons
        table.querySelectorAll('th i').forEach(icon => {
            icon.className = 'fas fa-sort';
            icon.style.opacity = '0.5';
        });
        
        const icon = header.querySelector('i');
        if (sortDirectionPagos[columnIndex] === 'asc') {
            icon.className = 'fas fa-sort-up';
            icon.style.opacity = '1';
        } else {
            icon.className = 'fas fa-sort-down';
            icon.style.opacity = '1';
        }
        // Sort rows
        rows.sort((a, b) => {
            let aValue, bValue;
            
            // Handle date column using data attribute
            if (columnIndex === 1) { // Date
                aValue = new Date(a.dataset.fecha);
                bValue = new Date(b.dataset.fecha);
            } else {
                aValue = a.cells[columnIndex].textContent.trim();
                bValue = b.cells[columnIndex].textContent.trim();
                
                // Handle numeric values
                if (columnIndex === 0 || columnIndex === 5) { // ID or Amount
                    aValue = parseFloat(aValue.replace(/[$,]/g, "")) || 0;
                    bValue = parseFloat(bValue.replace(/[$,]/g, "")) || 0;
                }
            }
            
            if (sortDirectionPagos[columnIndex] === "asc") {
                if (aValue < bValue) return -1;
                if (aValue > bValue) return 1;
                return 0;
            } else {
                if (aValue < bValue) return 1;
                if (aValue > bValue) return -1;
                return 0;
            }
        });
        
        // Update table
        tbody.innerHTML = '';
        rows.forEach(row => tbody.appendChild(row));
    }
    
    function openAddPaymentModal() {
        document.getElementById('payment-modal').style.display = 'flex';
    }
    
    function closePaymentModal() {
        document.getElementById('payment-modal').style.display = 'none';
    }
    
    function savePayment() {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('pagos.store') }}';
        form.innerHTML = `
            @csrf
            <input type="hidden" name="fecha_pago" value="${document.getElementById('payment-date').value}">
            <input type="hidden" name="concepto" value="${document.getElementById('payment-concept').value}">
            <input type="hidden" name="beneficiario" value="${document.getElementById('payment-beneficiary').value}">
            <input type="hidden" name="categoria" value="${document.getElementById('payment-category').value}">
            <input type="hidden" name="importe" value="${document.getElementById('payment-amount').value.replace(/[$,]/g, '')}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
    
    function marcarPagado(id) {
        if (confirm('¿Marcar este pago como realizado?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/pagos/${id}/marcar-pagado`;
            form.innerHTML = '@csrf';
            document.body.appendChild(form);
            form.submit();
        }
    }
    
    function editarPago(id) {
        openAddPaymentModal();
        // TODO: Load payment data for editing
    }
    
    function eliminarPago(id) {
        const modalHtml = `
            <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
                    <h3 class="text-xl font-semibold mb-4" style="color: var(--text-primary);">
                        <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                        Confirmar eliminación
                    </h3>
                    <p class="mb-4" style="color: var(--text-secondary);">
                        Para confirmar la eliminación, escribe <strong>BORRAR</strong> en el campo de abajo:
                    </p>
                    <input type="text" id="deleteConfirmation" class="input-gray w-full mb-4" placeholder="Escribe BORRAR para confirmar">
                    <div class="flex justify-end gap-2">
                        <button onclick="cancelDelete()" class="btn-gray-outline">
                            <i class="fas fa-times mr-2"></i>Cancelar
                        </button>
                        <button onclick="confirmDelete(${id})" class="btn-gray bg-red-600 hover:bg-red-700">
                            <i class="fas fa-trash mr-2"></i>Eliminar
                        </button>
                    </div>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
    }
    
    function cancelDelete() {
        document.getElementById('deleteModal').remove();
    }
    
    function confirmDelete(id) {
        const confirmation = document.getElementById('deleteConfirmation').value;
        if (confirmation === 'BORRAR') {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/pagos/${id}`;
            form.innerHTML = `
                @csrf
                @method('DELETE')
            `;
            document.body.appendChild(form);
            form.submit();
        } else {
            alert('Debes escribir BORRAR para confirmar la eliminación');
        }
    }
    
    // Switch between tabs
    function switchTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.style.display = 'none';
        });

        // Remove active class from all tab buttons
        document.querySelectorAll('.tab-button').forEach(button => {
            button.style.color = 'var(--text-muted)';
            button.style.borderBottom = '3px solid transparent';
        });

        // Show selected tab content
        document.getElementById('content-' + tabName).style.display = 'block';

        // Add active class to selected tab button
        const activeButton = document.getElementById('tab-' + tabName);
        activeButton.style.color = 'var(--accent)';
        activeButton.style.borderBottom = '3px solid var(--accent)';

        // Load data if needed
        if (tabName === 'relacion') {
            cargarRelacionPagos();
        }
    }

    // Filter pagos
    function filtrarPagos() {
        const search = document.getElementById('search_pagos').value.toLowerCase();
        const fechaDesde = document.getElementById('fecha_desde_pagos').value;
        const fechaHasta = document.getElementById('fecha_hasta_pagos').value;
        const estado = document.getElementById('estado_filter_pagos').value;
        const categoria = document.getElementById('categoria_filter_pagos').value;

        const rows = document.querySelectorAll('#tablaPagos tbody tr');

        rows.forEach(row => {
            const concepto = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
            const beneficiario = row.querySelector('td:nth-child(5)').textContent.toLowerCase();
            const rowCategoria = row.dataset.categoria || '';
            const rowEstado = row.dataset.estado || '';
            const rowFecha = row.dataset.fecha || '';

            let show = true;

            // Filter by search
            if (search && !concepto.includes(search) && !beneficiario.includes(search)) {
                show = false;
            }

            // Filter by fecha desde
            if (fechaDesde && rowFecha < fechaDesde) {
                show = false;
            }

            // Filter by fecha hasta
            if (fechaHasta && rowFecha > fechaHasta) {
                show = false;
            }

            // Filter by estado
            if (estado && rowEstado !== estado) {
                show = false;
            }

            // Filter by categoria
            if (categoria && rowCategoria !== categoria) {
                show = false;
            }

            row.style.display = show ? '' : 'none';
        });
    }

    // Ver detalle de pago al hacer click
    function verDetallePago(id, event) {
        // Si se hizo click en la columna de acciones, no mostrar el detalle
        if (event.target.closest('td:last-child')) {
            return;
        }

        const row = event.currentTarget;
        const fecha = row.dataset.fecha;
        const concepto = row.dataset.concepto;
        const beneficiario = row.dataset.beneficiario || 'No especificado';
        const categoria = row.dataset.categoria || 'Sin categoría';
        const importe = row.dataset.importe;
        const estado = row.dataset.estado;

        const modal = document.createElement('div');
        modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 10000;';

        modal.innerHTML = `
            <div style="background: var(--bg-primary); border-radius: 12px; padding: 2rem; max-width: 600px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.5);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin: 0;">
                        <i class="fas fa-file-invoice mr-2" style="color: var(--accent);"></i>
                        Detalle del Pago #${id}
                    </h3>
                    <button onclick="this.closest('div[style*=fixed]').remove()"
                            style="padding: 0.5rem 0.75rem; background: transparent; border: none; color: var(--text-muted); cursor: pointer; border-radius: 6px; transition: all 0.2s; font-size: 1.5rem;"
                            onmouseover="this.style.background='var(--bg-secondary)'"
                            onmouseout="this.style.background='transparent'">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div>
                        <label style="display: block; color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Fecha de Pago</label>
                        <p style="color: var(--text-primary); font-weight: 600; margin: 0;">${new Date(fecha).toLocaleDateString()}</p>
                    </div>
                    <div>
                        <label style="display: block; color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Importe</label>
                        <p style="color: var(--text-primary); font-weight: 700; font-size: 1.25rem; margin: 0;">$${parseFloat(importe).toLocaleString('en-US', {minimumFractionDigits: 2})}</p>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <label style="display: block; color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Concepto</label>
                        <p style="color: var(--text-primary); font-weight: 600; margin: 0;">${concepto}</p>
                    </div>
                    <div>
                        <label style="display: block; color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Beneficiario</label>
                        <p style="color: var(--text-primary); font-weight: 600; margin: 0;">${beneficiario}</p>
                    </div>
                    <div>
                        <label style="display: block; color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Categoría</label>
                        <p style="color: var(--text-primary); font-weight: 600; margin: 0;">${categoria}</p>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <label style="display: block; color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Estado</label>
                        <p style="color: var(--text-primary); font-weight: 600; margin: 0; text-transform: capitalize;">${estado}</p>
                    </div>
                </div>
                <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-primary); display: flex; justify-content: flex-end; gap: 0.75rem;">
                    <button onclick="this.closest('div[style*=fixed]').remove()"
                            style="padding: 0.75rem 1.5rem; background: var(--bg-secondary); color: var(--text-primary); border: 1px solid var(--border-primary); border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                            onmouseover="this.style.background='var(--bg-tertiary)'"
                            onmouseout="this.style.background='var(--bg-secondary)'">
                        Cerrar
                    </button>
                    <button onclick="this.closest('div[style*=fixed]').remove(); editarPago(${id});"
                            style="padding: 0.75rem 1.5rem; background: #8b5cf6; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                            onmouseover="this.style.background='#7c3aed'"
                            onmouseout="this.style.background='#8b5cf6'">
                        <i class="fas fa-edit mr-2"></i>
                        Editar
                    </button>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
    }

    // Cargar relación de pagos (rentas generadas vs cobradas)
    function cargarRelacionPagos() {
        const mes = document.getElementById('mes_relacion').value;
        const ano = document.getElementById('ano_relacion').value;

        const tbody = document.getElementById('tbody-relacion');
        tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 2rem; color: var(--text-muted);"><i class="fas fa-spinner fa-spin mr-2"></i>Cargando datos...</td></tr>';

        // Fetch data from backend
        fetch(`/api/relacion-rentas?mes=${mes}&ano=${ano}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.relaciones.length > 0) {
                tbody.innerHTML = data.relaciones.map(rel => {
                    const diferencia = rel.renta_cobrada - rel.renta_generada;
                    const estadoColor = rel.estado === 'cobrado' ? '#22c55e' : (rel.estado === 'parcial' ? '#f59e0b' : '#ef4444');
                    const estadoTexto = rel.estado === 'cobrado' ? 'Cobrado' : (rel.estado === 'parcial' ? 'Parcial' : 'Pendiente');

                    return `
                        <tr>
                            <td>${rel.inmueble}</td>
                            <td>${rel.inquilino}</td>
                            <td style="font-weight: 600;">$${parseFloat(rel.renta_generada).toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                            <td>${rel.fecha_generada}</td>
                            <td style="font-weight: 600; color: ${rel.renta_cobrada > 0 ? '#22c55e' : 'var(--text-muted)'};">
                                $${parseFloat(rel.renta_cobrada).toLocaleString('en-US', {minimumFractionDigits: 2})}
                            </td>
                            <td>${rel.fecha_cobro || '-'}</td>
                            <td style="font-weight: 600; color: ${diferencia >= 0 ? '#22c55e' : '#ef4444'};">
                                ${diferencia >= 0 ? '+' : ''}$${Math.abs(diferencia).toLocaleString('en-US', {minimumFractionDigits: 2})}
                            </td>
                            <td>
                                <span style="color: ${estadoColor}; font-weight: 500;">
                                    <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i>${estadoTexto}
                                </span>
                            </td>
                        </tr>
                    `;
                }).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 2rem; color: var(--text-muted);">No se encontraron datos para este período</td></tr>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 2rem; color: #ef4444;">Error al cargar los datos</td></tr>';
        });
    }

    function exportPayments() {
        alert('Exportando pagos pendientes (próximamente)');
    }
    
    // Currency formatting functions
    function formatCurrency(input) {
        let value = input.value.replace(/[^0-9.-]/g, '');
        
        if (value === '') {
            input.value = '';
            return;
        }
        
        let number = parseFloat(value);
        if (isNaN(number)) {
            input.value = '';
            return;
        }
        
        // Format with commas and 2 decimal places
        input.value = '$' + number.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
    
    function removeCurrencyFormat(input) {
        let value = input.value.replace(/[^0-9.-]/g, '');
        input.value = value;
    }
    
    // Apply formatting on page load for amount field
    document.addEventListener('DOMContentLoaded', function() {
        const amountField = document.getElementById('payment-amount');
        if (amountField && amountField.value) {
            formatCurrency(amountField);
        }
        
        // Initialize charts
        initializeCharts();
    });
    
    // Chart Management
    let cashflowChart = null;
    let categoryChart = null;
    let chartType = 'bar';
    
    function initializeCharts() {
        createCashflowChart();
        createCategoryChart();
        createProviderChart();
    }
    
    function createCashflowChart() {
        const ctx = document.getElementById('cashflowChart');
        if (!ctx) return;
        
        const data = {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
            datasets: [{
                label: 'Ingresos',
                data: [{{ $ingresosMes * 0.8 }}, {{ $ingresosMes * 0.9 }}, {{ $ingresosMes * 1.1 }}, {{ $ingresosMes * 0.95 }}, {{ $ingresosMes }}, 0, 0, 0, 0, 0, 0, 0],
                backgroundColor: 'rgba(16, 185, 129, 0.2)',
                borderColor: 'rgba(16, 185, 129, 1)',
                borderWidth: 2,
                tension: 0.4
            }, {
                label: 'Gastos',
                data: [{{ $gastosMes * 0.9 }}, {{ $gastosMes * 1.1 }}, {{ $gastosMes * 0.85 }}, {{ $gastosMes * 1.05 }}, {{ $gastosMes }}, 0, 0, 0, 0, 0, 0, 0],
                backgroundColor: 'rgba(239, 68, 68, 0.2)',
                borderColor: 'rgba(239, 68, 68, 1)',
                borderWidth: 2,
                tension: 0.4
            }]
        };
        
        const config = {
            type: chartType,
            data: data,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        };
        
        if (cashflowChart) {
            cashflowChart.destroy();
        }
        
        cashflowChart = new Chart(ctx, config);
    }
    
    function createCategoryChart() {
        const ctx = document.getElementById('categoryChart');
        if (!ctx) return;
        
        const data = {
            labels: ['Renta', 'Servicios', 'Nómina', 'Proveedores', 'Marketing', 'Otros'],
            datasets: [{
                data: [35, 20, 25, 10, 7, 3],
                backgroundColor: [
                    '#ef4444',
                    '#f59e0b',
                    '#10b981',
                    '#3b82f6',
                    '#8b5cf6',
                    '#6b7280'
                ],
                borderWidth: 0
            }]
        };
        
        const config = {
            type: 'doughnut',
            data: data,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        };
        
        if (categoryChart) {
            categoryChart.destroy();
        }
        
        categoryChart = new Chart(ctx, config);
    }
    
    function toggleChartType(chartName) {
        if (chartName === 'cashflow') {
            chartType = chartType === 'bar' ? 'line' : 'bar';
            createCashflowChart();
        }
    }
    
    function updateCategoryChart() {
        const period = document.getElementById('categoryPeriod').value;
        // TODO: Update chart data based on period
        createCategoryChart();
    }
    
    // New Modal Functions
    function openIncomeModal() {
        showModal('Registrar Nuevo Ingreso', `
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="form-label">
                        <i class="fas fa-calendar mr-1"></i>
                        Fecha del Ingreso <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="date" id="income-date" class="input-gray" value="{{ date('Y-m-d') }}" required>
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-edit mr-1"></i>
                        Concepto <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" id="income-concept" class="input-gray" placeholder="Descripción del ingreso" required>
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-tag mr-1"></i>
                        Categoría de Ingreso
                    </label>
                    <select id="income-category" class="input-gray">
                        <option value="ventas">💰 Ventas</option>
                        <option value="servicios">🔧 Servicios</option>
                        <option value="intereses">📈 Intereses</option>
                        <option value="alquileres">🏢 Alquileres</option>
                        <option value="inversiones">📊 Inversiones</option>
                        <option value="otros">📌 Otros</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-dollar-sign mr-1"></i>
                        Importe <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" id="income-amount" class="input-gray" placeholder="$0.00" onblur="formatCurrency(this)" onfocus="removeCurrencyFormat(this)" required>
                </div>
            </div>
        `, 'saveIncome');
    }
    
    function openExpenseModal() {
        showModal('Registrar Nuevo Gasto', `
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="form-label">
                        <i class="fas fa-calendar mr-1"></i>
                        Fecha del Gasto <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="date" id="expense-date" class="input-gray" value="{{ date('Y-m-d') }}" required>
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-edit mr-1"></i>
                        Concepto <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" id="expense-concept" class="input-gray" placeholder="Descripción del gasto" required>
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-tag mr-1"></i>
                        Categoría
                    </label>
                    <select id="expense-category" class="input-gray">
                        <option value="renta">🏢 Renta</option>
                        <option value="servicios">⚡ Servicios</option>
                        <option value="nomina">💰 Nómina</option>
                        <option value="proveedores">📦 Proveedores</option>
                        <option value="marketing">📢 Marketing</option>
                        <option value="otros">📌 Otros</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-dollar-sign mr-1"></i>
                        Importe <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" id="expense-amount" class="input-gray" placeholder="$0.00" onblur="formatCurrency(this)" onfocus="removeCurrencyFormat(this)" required>
                </div>
            </div>
        `, 'saveExpense');
    }
    
    function openBudgetModal() {
        showModal('Crear Presupuesto', `
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="form-label">
                        <i class="fas fa-tag mr-1"></i>
                        Categoría <span style="color: #ef4444;">*</span>
                    </label>
                    <select id="budget-category" class="input-gray" required>
                        <option value="">Seleccionar categoría...</option>
                        <option value="renta">🏢 Renta</option>
                        <option value="servicios">⚡ Servicios</option>
                        <option value="nomina">💰 Nómina</option>
                        <option value="marketing">📢 Marketing</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-calendar mr-1"></i>
                        Período <span style="color: #ef4444;">*</span>
                    </label>
                    <select id="budget-period" class="input-gray" required>
                        <option value="monthly">Mensual</option>
                        <option value="quarterly">Trimestral</option>
                        <option value="yearly">Anual</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-dollar-sign mr-1"></i>
                        Monto Presupuestado <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" id="budget-amount" class="input-gray" placeholder="$0.00" onblur="formatCurrency(this)" onfocus="removeCurrencyFormat(this)" required>
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-bell mr-1"></i>
                        Alerta cuando se alcance (%)
                    </label>
                    <select id="budget-alert" class="input-gray">
                        <option value="80">80%</option>
                        <option value="90">90%</option>
                        <option value="95">95%</option>
                        <option value="100">100%</option>
                    </select>
                </div>
            </div>
        `, 'saveBudget');
    }
    
    function showModal(title, content, saveFunction) {
        const modalHtml = `
            <div id="custom-modal" class="modal-overlay">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2><i class="fas fa-plus-circle mr-2"></i>${title}</h2>
                        <button class="modal-close" onclick="closeCustomModal()">×</button>
                    </div>
                    <div class="modal-body">
                        ${content}
                    </div>
                    <div class="modal-footer">
                        <button class="btn-gray-outline" onclick="closeCustomModal()">
                            <i class="fas fa-times mr-2"></i>Cancelar
                        </button>
                        <button class="btn-gray" onclick="${saveFunction}()">
                            <i class="fas fa-save mr-2"></i>Guardar
                        </button>
                    </div>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
    }
    
    function closeCustomModal() {
        const modal = document.getElementById('custom-modal');
        if (modal) {
            modal.remove();
        }
    }
    
    function saveIncome() {
        alert('Funcionalidad de guardar ingreso (en desarrollo)');
        closeCustomModal();
    }
    
    function saveExpense() {
        alert('Funcionalidad de guardar gasto (en desarrollo)');
        closeCustomModal();
    }
    
    function saveBudget() {
        alert('Funcionalidad de crear presupuesto (en desarrollo)');
        closeCustomModal();
    }
    
    function generateReport() {
        alert('Generando reporte financiero PDF (próximamente)');
    }
    
    // Provider Chart
    let providerChart = null;
    
    function createProviderChart() {
        const ctx = document.getElementById('providerChart');
        if (!ctx) return;
        
        const data = {
            labels: ['Servicios', 'Renta', 'Equipos', 'Marketing', 'Legal', 'Otros'],
            datasets: [{
                data: [30, 25, 20, 12, 8, 5],
                backgroundColor: [
                    '#f59e0b',
                    '#ef4444', 
                    '#10b981',
                    '#8b5cf6',
                    '#3b82f6',
                    '#6b7280'
                ],
                borderWidth: 0
            }]
        };
        
        const config = {
            type: 'doughnut',
            data: data,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        };
        
        if (providerChart) {
            providerChart.destroy();
        }
        
        providerChart = new Chart(ctx, config);
    }
    
    // Provider and Beneficiary Modals
    function openProviderModal() {
        showModal('Nuevo Proveedor', `
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="form-label">
                        <i class="fas fa-building mr-1"></i>
                        Nombre de la Empresa <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" id="provider-name" class="input-gray" placeholder="Nombre del proveedor" required>
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-tag mr-1"></i>
                        Categoría Principal <span style="color: #ef4444;">*</span>
                    </label>
                    <select id="provider-category" class="input-gray" required>
                        <option value="">Seleccionar categoría...</option>
                        <option value="servicios">⚡ Servicios Públicos</option>
                        <option value="renta">🏢 Renta y Alquileres</option>
                        <option value="equipos">💻 Equipos y Tecnología</option>
                        <option value="marketing">📢 Marketing</option>
                        <option value="legal">⚖️ Servicios Legales</option>
                        <option value="mantenimiento">🔧 Mantenimiento</option>
                    </select>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">
                            <i class="fas fa-id-card mr-1"></i>
                            RFC/ID Fiscal
                        </label>
                        <input type="text" id="provider-rfc" class="input-gray" placeholder="RFC123456789">
                    </div>
                    <div>
                        <label class="form-label">
                            <i class="fas fa-phone mr-1"></i>
                            Teléfono
                        </label>
                        <input type="tel" id="provider-phone" class="input-gray" placeholder="+52 55 1234 5678">
                    </div>
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-envelope mr-1"></i>
                        Email de Contacto
                    </label>
                    <input type="email" id="provider-email" class="input-gray" placeholder="contacto@proveedor.com">
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-map-marker-alt mr-1"></i>
                        Dirección
                    </label>
                    <textarea id="provider-address" class="input-gray" rows="2" placeholder="Dirección completa del proveedor"></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">
                            <i class="fas fa-calendar mr-1"></i>
                            Días de Pago Preferidos
                        </label>
                        <select id="provider-payment-days" class="input-gray">
                            <option value="1-5">Primeros 5 días</option>
                            <option value="15">Día 15</option>
                            <option value="30">Fin de mes</option>
                            <option value="custom">Personalizado</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">
                            <i class="fas fa-star mr-1"></i>
                            Prioridad
                        </label>
                        <select id="provider-priority" class="input-gray">
                            <option value="high">🔴 Alta</option>
                            <option value="medium">🟡 Media</option>
                            <option value="low">🟢 Baja</option>
                        </select>
                    </div>
                </div>
            </div>
        `, 'saveProvider');
    }
    
    function openBeneficiaryModal() {
        showModal('Nuevo Beneficiario', `
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="form-label">
                        <i class="fas fa-user mr-1"></i>
                        Nombre del Beneficiario <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" id="beneficiary-name" class="input-gray" placeholder="Nombre completo" required>
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-users mr-1"></i>
                        Tipo de Beneficiario <span style="color: #ef4444;">*</span>
                    </label>
                    <select id="beneficiary-type" class="input-gray" required>
                        <option value="">Seleccionar tipo...</option>
                        <option value="empleado">👨‍💼 Empleado</option>
                        <option value="contratista">🔧 Contratista</option>
                        <option value="proveedor">🏢 Proveedor</option>
                        <option value="gobierno">🏛️ Gobierno/Impuestos</option>
                        <option value="accionista">📊 Accionista</option>
                        <option value="otros">📌 Otros</option>
                    </select>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">
                            <i class="fas fa-id-card mr-1"></i>
                            CURP/ID
                        </label>
                        <input type="text" id="beneficiary-id" class="input-gray" placeholder="CURP o ID oficial">
                    </div>
                    <div>
                        <label class="form-label">
                            <i class="fas fa-phone mr-1"></i>
                            Teléfono
                        </label>
                        <input type="tel" id="beneficiary-phone" class="input-gray" placeholder="+52 55 1234 5678">
                    </div>
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-envelope mr-1"></i>
                        Email
                    </label>
                    <input type="email" id="beneficiary-email" class="input-gray" placeholder="email@dominio.com">
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-university mr-1"></i>
                        Información Bancaria
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2 mt-2">
                        <input type="text" id="beneficiary-bank" class="input-gray" placeholder="Banco">
                        <input type="text" id="beneficiary-account" class="input-gray" placeholder="Número de cuenta">
                        <input type="text" id="beneficiary-clabe" class="input-gray" placeholder="CLABE">
                    </div>
                </div>
                <div>
                    <label class="form-label">
                        <i class="fas fa-sticky-note mr-1"></i>
                        Notas Adicionales
                    </label>
                    <textarea id="beneficiary-notes" class="input-gray" rows="2" placeholder="Información adicional sobre el beneficiario"></textarea>
                </div>
            </div>
        `, 'saveBeneficiary');
    }
    
    function saveProvider() {
        alert('Funcionalidad de guardar proveedor (en desarrollo)');
        closeCustomModal();
    }
    
    function saveBeneficiary() {
        alert('Funcionalidad de guardar beneficiario (en desarrollo)');
        closeCustomModal();
    }
</script>
@endpush