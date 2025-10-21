@extends('layouts.app-gray')

@section('content')
<style>
    .modern-table-container {
        background: var(--bg-primary);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-table thead {
        background: linear-gradient(135deg, var(--bg-secondary), var(--bg-tertiary));
    }

    .modern-table th {
        padding: 0.4rem 0.5rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.75rem;
        color: var(--text-primary);
        border-right: 1px solid var(--border-primary);
        border-bottom: 2px solid var(--border-primary);
        white-space: nowrap;
        background: var(--bg-secondary);
    }

    .modern-table th:last-child {
        border-right: none;
    }

    .modern-table td {
        padding: 0.4rem 0.5rem;
        font-size: 0.75rem;
        color: var(--text-primary);
        border-right: 1px solid rgba(148, 163, 184, 0.15);
        border-bottom: 1px solid rgba(148, 163, 184, 0.2);
    }

    .modern-table td:last-child {
        border-right: none;
    }

    .modern-table tbody tr {
        transition: background-color 0.2s ease;
    }

    /* Estilo tipo Excel con filas alternadas - Temas de colores */

    /* Tema Azul (por defecto) */
    .modern-table.theme-azul tbody tr:nth-child(even) {
        background: rgba(59, 130, 246, 0.04);
    }
    .modern-table.theme-azul tbody tr:hover {
        background: rgba(59, 130, 246, 0.12) !important;
        box-shadow: inset 0 0 0 1px rgba(59, 130, 246, 0.3);
    }

    /* Tema Verde */
    .modern-table.theme-verde tbody tr:nth-child(even) {
        background: rgba(34, 197, 94, 0.04);
    }
    .modern-table.theme-verde tbody tr:hover {
        background: rgba(34, 197, 94, 0.12) !important;
        box-shadow: inset 0 0 0 1px rgba(34, 197, 94, 0.3);
    }

    /* Tema Gris */
    .modern-table.theme-gris tbody tr:nth-child(even) {
        background: rgba(148, 163, 184, 0.05);
    }
    .modern-table.theme-gris tbody tr:hover {
        background: rgba(148, 163, 184, 0.15) !important;
        box-shadow: inset 0 0 0 1px rgba(148, 163, 184, 0.3);
    }

    /* Tema Beige */
    .modern-table.theme-beige tbody tr:nth-child(even) {
        background: rgba(217, 197, 172, 0.12);
    }
    .modern-table.theme-beige tbody tr:hover {
        background: rgba(217, 197, 172, 0.25) !important;
        box-shadow: inset 0 0 0 1px rgba(217, 197, 172, 0.4);
    }

    /* Tema Morado */
    .modern-table.theme-morado tbody tr:nth-child(even) {
        background: rgba(139, 92, 246, 0.04);
    }
    .modern-table.theme-morado tbody tr:hover {
        background: rgba(139, 92, 246, 0.12) !important;
        box-shadow: inset 0 0 0 1px rgba(139, 92, 246, 0.3);
    }

    /* Tema Rosa */
    .modern-table.theme-rosa tbody tr:nth-child(even) {
        background: rgba(236, 72, 153, 0.04);
    }
    .modern-table.theme-rosa tbody tr:hover {
        background: rgba(236, 72, 153, 0.12) !important;
        box-shadow: inset 0 0 0 1px rgba(236, 72, 153, 0.3);
    }

    /* Selector de temas */
    .theme-selector {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.75rem;
        background: var(--bg-secondary);
        border: 1px solid var(--border-primary);
        border-radius: 8px;
        font-size: 0.813rem;
    }

    .theme-option {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.2s;
        position: relative;
    }

    .theme-option:hover {
        transform: scale(1.1);
        border-color: var(--text-primary);
    }

    .theme-option.active {
        border-color: var(--text-primary);
        box-shadow: 0 0 0 2px var(--bg-primary), 0 0 0 4px var(--text-primary);
    }

    .theme-option.azul {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(59, 130, 246, 0.4));
    }

    .theme-option.verde {
        background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(34, 197, 94, 0.4));
    }

    .theme-option.gris {
        background: linear-gradient(135deg, rgba(148, 163, 184, 0.2), rgba(148, 163, 184, 0.4));
    }

    .theme-option.beige {
        background: linear-gradient(135deg, rgba(217, 197, 172, 0.3), rgba(217, 197, 172, 0.5));
    }

    .theme-option.morado {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(139, 92, 246, 0.4));
    }

    .theme-option.rosa {
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.2), rgba(236, 72, 153, 0.4));
    }

    .compact-filters {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .filter-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.375rem 0.75rem;
        background: var(--bg-secondary);
        border: 1px solid var(--border-primary);
        border-radius: 6px;
        font-size: 0.813rem;
        color: var(--text-primary);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .filter-tag:hover {
        background: var(--bg-tertiary);
        border-color: var(--accent);
    }

    .filter-tag input[type="checkbox"] {
        width: 14px;
        height: 14px;
        cursor: pointer;
    }

    .filter-tag.active {
        background: var(--accent);
        color: white;
        border-color: var(--accent);
    }

    .action-btn {
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-size: 0.813rem;
        font-weight: 500;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }

    .action-btn-primary {
        background: var(--accent);
        color: white;
    }

    .action-btn-primary:hover {
        background: var(--primary);
        transform: translateY(-1px);
    }

    .action-btn-outline {
        background: transparent;
        color: var(--text-primary);
        border: 1px solid var(--border-primary);
    }

    .action-btn-outline:hover {
        background: var(--bg-secondary);
        border-color: var(--accent);
    }

    .stats-compact {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .stat-compact {
        background: var(--bg-primary);
        border-radius: 8px;
        padding: 0.5rem;
        border-left: 3px solid;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    .stat-content h4 {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        margin: 0 0 0.25rem 0;
        font-weight: 600;
    }

    .stat-content p {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
    }

    .badge-status {
        padding: 0.25rem 0.625rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .badge-ingreso {
        background: #dcfce7;
        color: #166534;
    }

    .badge-egreso {
        background: #fee2e2;
        color: #991b1b;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes highlight {
        0%, 100% {
            background: var(--bg-primary);
        }
        50% {
            background: rgba(34, 197, 94, 0.15);
        }
    }

    .nuevo-movimiento-highlight {
        animation: highlight 2s ease-in-out 3;
        border-left: 4px solid #22c55e !important;
    }

    .select-row {
        cursor: pointer;
        accent-color: var(--accent);
    }

    .modern-table tbody tr:has(.select-row:checked) {
        background: rgba(59, 130, 246, 0.08) !important;
        border-left: 3px solid var(--accent);
    }
</style>

    <!-- Header -->
    <div style="margin-bottom: 0.5rem; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin: 0 0 0.25rem 0;">
                <i class="fas fa-book" style="color: var(--accent); margin-right: 0.5rem;"></i>
                Auxiliar Bancario
            </h2>
            <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0;">
                Registro completo de movimientos bancarios con seguimiento de ingresos y egresos
            </p>
        </div>

        <!-- Botón de Acciones Rápidas Dorado -->
        <div style="position: relative;">
            <button onclick="toggleQuickActionsAuxiliar()" id="btnQuickActions"
                    style="width: 3.5rem; height: 3.5rem; border-radius: 50%; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 50%, #d97706 100%); border: 3px solid white; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s; position: relative; z-index: 10;"
                    onmouseover="this.style.transform='scale(1.1) rotate(90deg)'; this.style.boxShadow='0 6px 16px rgba(245, 158, 11, 0.6)'"
                    onmouseout="this.style.transform='scale(1) rotate(0deg)'; this.style.boxShadow='0 4px 12px rgba(245, 158, 11, 0.4)'">
                <i class="fas fa-coins" style="color: white; font-size: 1.5rem;"></i>
            </button>

            <!-- Menú desplegable de acciones rápidas -->
            <div id="quickActionsMenuAuxiliar"
                 style="display: none; position: absolute; top: 4rem; right: 0; background: white; border-radius: 1rem; box-shadow: 0 10px 25px rgba(0,0,0,0.15); min-width: 250px; overflow: hidden; z-index: 1000;">
                <div style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); padding: 0.75rem 1rem; border-bottom: 1px solid rgba(255,255,255,0.2);">
                    <p style="color: white; font-weight: 600; font-size: 0.875rem; text-shadow: 0 1px 2px rgba(0,0,0,0.2);">
                        <i class="fas fa-bolt mr-2"></i>
                        Acciones Rápidas
                    </p>
                </div>
                <div style="padding: 0.5rem;">
                    <a href="{{ route('movimientos.create') }}"
                       style="display: flex; align-items: center; padding: 0.75rem 1rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; margin-bottom: 0.25rem;"
                       onmouseover="this.style.background='linear-gradient(90deg, #fef3c7 0%, #fde68a 100%)'"
                       onmouseout="this.style.background='transparent'">
                        <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.5rem; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); display: flex; align-items: center; justify-content: center; margin-right: 0.75rem;">
                            <i class="fas fa-plus-circle" style="color: white; font-size: 1rem;"></i>
                        </div>
                        <div>
                            <p style="color: #78350f; font-weight: 600; font-size: 0.875rem;">Movimiento Normal</p>
                            <p style="color: #92400e; font-size: 0.75rem;">Formulario completo</p>
                        </div>
                    </a>

                    <a href="{{ route('movimientos.create-multiple') }}"
                       style="display: flex; align-items: center; padding: 0.75rem 1rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; margin-bottom: 0.25rem;"
                       onmouseover="this.style.background='linear-gradient(90deg, #fef3c7 0%, #fde68a 100%)'"
                       onmouseout="this.style.background='transparent'">
                        <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.5rem; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); display: flex; align-items: center; justify-content: center; margin-right: 0.75rem;">
                            <i class="fas fa-bolt" style="color: white; font-size: 1rem;"></i>
                        </div>
                        <div>
                            <p style="color: #78350f; font-weight: 600; font-size: 0.875rem;">Movimiento Fast</p>
                            <p style="color: #92400e; font-size: 0.75rem;">Registro rápido</p>
                        </div>
                    </a>

                    <a href="/movimientos/create-property-style"
                       style="display: flex; align-items: center; padding: 0.75rem 1rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; margin-bottom: 0.25rem;"
                       onmouseover="this.style.background='linear-gradient(90deg, #dbeafe 0%, #bfdbfe 100%)'"
                       onmouseout="this.style.background='transparent'">
                        <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.5rem; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); display: flex; align-items: center; justify-content: center; margin-right: 0.75rem;">
                            <i class="fas fa-credit-card" style="color: white; font-size: 1rem;"></i>
                        </div>
                        <div>
                            <p style="color: #1e40af; font-weight: 600; font-size: 0.875rem;">Registrar Pago</p>
                            <p style="color: #1e3a8a; font-size: 0.75rem;">Estilo Property Sync</p>
                        </div>
                    </a>

                    <a href="{{ route('auxiliar.gray') }}"
                       style="display: flex; align-items: center; padding: 0.75rem 1rem; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s;"
                       onmouseover="this.style.background='linear-gradient(90deg, #fef3c7 0%, #fde68a 100%)'"
                       onmouseout="this.style.background='transparent'">
                        <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.5rem; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); display: flex; align-items: center; justify-content: center; margin-right: 0.75rem;">
                            <i class="fas fa-book" style="color: white; font-size: 1rem;"></i>
                        </div>
                        <div>
                            <p style="color: #78350f; font-weight: 600; font-size: 0.875rem;">Auxiliar Bancario</p>
                            <p style="color: #92400e; font-size: 0.75rem;">Vista completa</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div id="success-message" style="margin-bottom: 0.5rem; padding: 0.5rem 1rem; background: linear-gradient(135deg, #dcfce7, #bbf7d0); border-left: 4px solid #22c55e; border-radius: 8px; display: flex; align-items: center; justify-content: space-between; animation: slideIn 0.3s ease;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-check-circle" style="color: #16a34a; font-size: 1.25rem;"></i>
                <div>
                    <h4 style="margin: 0; color: #166534; font-weight: 600; font-size: 0.9rem;">¡Éxito!</h4>
                    <p style="margin: 0.15rem 0 0 0; color: #166534; font-size: 0.8rem;">{{ session('success') }}</p>
                </div>
            </div>
            <button onclick="this.parentElement.remove()" style="background: none; border: none; color: #16a34a; cursor: pointer; padding: 0.35rem; font-size: 1.1rem;">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    <!-- Stats Cards -->
    @php
        // Calcular totales correctamente
        $movimientosConTipo = \App\Models\Movimiento::with('tipoMovimiento')->get();
        $totalIngresos = 0;
        $totalEgresos = 0;
        $totalIVAPagar = 0;

        foreach($movimientosConTipo as $mov) {
            $tipoMov = optional($mov->tipoMovimiento)->tipo;
            if (!$tipoMov && $mov->tipo) {
                $tipoMov = ($mov->tipo == 'cargo') ? 'egreso' : 'ingreso';
            }

            if ($tipoMov == 'ingreso') {
                $totalIngresos += $mov->monto ?? 0;
                // IVA de ingresos es IVA por pagar (positivo)
                if ($mov->tiene_iva) {
                    $ivaAmount = $mov->monto_iva ?? (($mov->monto ?? 0) - (($mov->monto ?? 0) / 1.16));
                    $totalIVAPagar += $ivaAmount;
                }
            } elseif ($tipoMov == 'egreso') {
                $totalEgresos += $mov->monto ?? 0;
                // IVA de egresos es IVA acreditable (resta del IVA a pagar)
                if ($mov->tiene_iva) {
                    $ivaAmount = $mov->monto_iva ?? (($mov->monto ?? 0) - (($mov->monto ?? 0) / 1.16));
                    $totalIVAPagar -= $ivaAmount;
                }
            }
        }

        $balance = $totalIngresos - $totalEgresos;
        $movimientosHoy = \App\Models\Movimiento::whereDate('fecha_movimiento', today())->count();

        // Obtener movimientos para la tabla (ordenados del más antiguo al más reciente para calcular saldo corrido)
        $movimientos = \App\Models\Movimiento::with(['cuentaBancaria', 'tipoMovimiento'])
            ->orderBy('fecha_movimiento', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // Obtener saldo inicial (asumiendo que es 0 si no hay saldo previo)
        // O puedes obtenerlo de la cuenta bancaria
        $cuentaPrincipal = \App\Models\CuentaBancaria::where('es_principal', true)->first();
        $saldoInicial = $cuentaPrincipal ? $cuentaPrincipal->saldo_inicial ?? 0 : 0;

        $saldoActual = $saldoInicial;
    @endphp

    <div class="stats-compact">
        <div class="stat-compact" style="border-color: var(--border-primary);">
            <div class="stat-icon" style="background: var(--bg-tertiary); color: var(--text-primary);">
                <i class="fas fa-arrow-up"></i>
            </div>
            <div class="stat-content">
                <h4>Ingresos</h4>
                <p style="color: var(--text-primary);">${{ number_format($totalIngresos, 0) }}</p>
            </div>
        </div>

        <div class="stat-compact" style="border-color: var(--border-primary);">
            <div class="stat-icon" style="background: var(--bg-tertiary); color: var(--text-primary);">
                <i class="fas fa-arrow-down"></i>
            </div>
            <div class="stat-content">
                <h4>Egresos</h4>
                <p style="color: var(--text-primary);">${{ number_format($totalEgresos, 0) }}</p>
            </div>
        </div>

        <div class="stat-compact" style="border-color: var(--accent);">
            <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1); color: var(--accent);">
                <i class="fas fa-balance-scale"></i>
            </div>
            <div class="stat-content">
                <h4>Balance</h4>
                <p style="color: var(--text-primary);">${{ number_format($balance, 0) }}</p>
            </div>
        </div>

        <div class="stat-compact" style="border-color: var(--primary);">
            <div class="stat-icon" style="background: rgba(99, 102, 241, 0.1); color: var(--primary);">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="stat-content">
                <h4>Hoy</h4>
                <p style="color: var(--text-primary);">{{ $movimientosHoy }}</p>
            </div>
        </div>

        <div class="stat-compact" style="border-color: #f59e0b;">
            <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                <i class="fas fa-percentage"></i>
            </div>
            <div class="stat-content">
                <h4>IVA a Pagar</h4>
                <p style="color: {{ $totalIVAPagar >= 0 ? '#16a34a' : '#dc2626' }};">
                    {{ $totalIVAPagar >= 0 ? '' : '-' }}${{ number_format(abs($totalIVAPagar), 0) }}
                </p>
            </div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="gray-card" style="margin-bottom: 1.5rem; padding: 1.25rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                <a href="{{ url('/movimientos/create') }}" class="action-btn action-btn-primary">
                    <i class="fas fa-plus" style="margin-right: 0.5rem;"></i>
                    Nuevo Movimiento
                </a>
                <button id="bulk-delete-btn" class="action-btn" onclick="confirmBulkDelete()"
                        style="display: none; background: #ef4444; color: white; border: none;">
                    <i class="fas fa-trash" style="margin-right: 0.5rem;"></i>
                    Borrar Seleccionados (<span id="selected-count">0</span>)
                </button>
                <button class="action-btn action-btn-outline" onclick="toggleFilters()">
                    <i class="fas fa-filter" style="margin-right: 0.5rem;"></i>
                    Filtros
                </button>
                <button class="action-btn action-btn-outline" onclick="toggleIVAColumns(document.getElementById('iva_toggle'))">
                    <i class="fas fa-eye" style="margin-right: 0.5rem;"></i>
                    <span id="iva_toggle_text">Mostrar IVA</span>
                    <input type="checkbox" id="iva_toggle" style="display: none;">
                </button>
            </div>
            <div style="color: var(--text-muted); font-size: 0.875rem;">
                <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>
                <span id="total_registros">{{ $movimientos->count() ?? 0 }}</span> registros
            </div>
        </div>

        <!-- Filtros Compactos (ocultos por defecto) -->
        <div id="filters_section" style="display: none; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-primary);">
            <h4 style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary); margin: 0 0 1rem 0;">
                <i class="fas fa-filter mr-2"></i>Tipo de Movimiento
            </h4>
            <div class="compact-filters" style="margin-bottom: 1.5rem;">
                <label class="filter-tag" style="background: linear-gradient(135deg, #22c55e15, #22c55e08); border-color: #22c55e;">
                    <input type="checkbox" id="filter_ingreso" class="tipo-filter" data-tipo="ingreso" onchange="filterTable()">
                    <span style="color: #22c55e; font-weight: 600;">
                        <i class="fas fa-arrow-down mr-1"></i>Ingresos
                    </span>
                </label>
                <label class="filter-tag" style="background: linear-gradient(135deg, #ef444415, #ef444408); border-color: #ef4444;">
                    <input type="checkbox" id="filter_egreso" class="tipo-filter" data-tipo="egreso" onchange="filterTable()">
                    <span style="color: #ef4444; font-weight: 600;">
                        <i class="fas fa-arrow-up mr-1"></i>Egresos
                    </span>
                </label>
                <label class="filter-tag" style="background: linear-gradient(135deg, #3b82f615, #3b82f608); border-color: #3b82f6;">
                    <input type="checkbox" id="filter_traspaso" class="tipo-filter" data-tipo="traspaso" onchange="filterTable()">
                    <span style="color: #3b82f6; font-weight: 600;">
                        <i class="fas fa-exchange-alt mr-1"></i>Traspasos
                    </span>
                </label>
            </div>

            <h4 style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary); margin: 0 0 1rem 0;">
                <i class="fas fa-calendar mr-2"></i>Filtrar por Meses
            </h4>
            <div class="compact-filters" style="margin-bottom: 1.5rem;">
                <label class="filter-tag">
                    <input type="checkbox" id="filter_month_1" class="month-filter" data-month="01" onchange="filterByMonth()">
                    <span>Enero</span>
                </label>
                <label class="filter-tag">
                    <input type="checkbox" id="filter_month_2" class="month-filter" data-month="02" onchange="filterByMonth()">
                    <span>Febrero</span>
                </label>
                <label class="filter-tag">
                    <input type="checkbox" id="filter_month_3" class="month-filter" data-month="03" onchange="filterByMonth()">
                    <span>Marzo</span>
                </label>
                <label class="filter-tag">
                    <input type="checkbox" id="filter_month_4" class="month-filter" data-month="04" onchange="filterByMonth()">
                    <span>Abril</span>
                </label>
                <label class="filter-tag">
                    <input type="checkbox" id="filter_month_5" class="month-filter" data-month="05" onchange="filterByMonth()">
                    <span>Mayo</span>
                </label>
                <label class="filter-tag">
                    <input type="checkbox" id="filter_month_6" class="month-filter" data-month="06" onchange="filterByMonth()">
                    <span>Junio</span>
                </label>
                <label class="filter-tag">
                    <input type="checkbox" id="filter_month_7" class="month-filter" data-month="07" onchange="filterByMonth()">
                    <span>Julio</span>
                </label>
                <label class="filter-tag">
                    <input type="checkbox" id="filter_month_8" class="month-filter" data-month="08" onchange="filterByMonth()">
                    <span>Agosto</span>
                </label>
                <label class="filter-tag">
                    <input type="checkbox" id="filter_month_9" class="month-filter" data-month="09" onchange="filterByMonth()">
                    <span>Septiembre</span>
                </label>
                <label class="filter-tag">
                    <input type="checkbox" id="filter_month_10" class="month-filter" data-month="10" onchange="filterByMonth()">
                    <span>Octubre</span>
                </label>
                <label class="filter-tag">
                    <input type="checkbox" id="filter_month_11" class="month-filter" data-month="11" onchange="filterByMonth()">
                    <span>Noviembre</span>
                </label>
                <label class="filter-tag">
                    <input type="checkbox" id="filter_month_12" class="month-filter" data-month="12" onchange="filterByMonth()">
                    <span>Diciembre</span>
                </label>
            </div>

            <h4 style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary); margin: 0 0 1rem 0;">
                <i class="fas fa-tags mr-2"></i>Filtros de Operación
            </h4>
            <div class="compact-filters">
                <label class="filter-tag">
                    <input type="checkbox" id="filter_www" class="operation-filter" data-type="www">
                    <span>WWW</span>
                </label>
                <label class="filter-tag">
                    <input type="checkbox" id="filter_prestamo" class="operation-filter" data-type="prestamo">
                    <span>Préstamo Socios</span>
                </label>
                <label class="filter-tag">
                    <input type="checkbox" id="filter_rentas" class="operation-filter" data-type="renta" onchange="toggleRentaFields(this)">
                    <span>Rentas Cobradas</span>
                </label>
                <label class="filter-tag">
                    <input type="checkbox" id="filter_agua" class="operation-filter" data-type="agua">
                    <span>Agua</span>
                </label>
            </div>

            <!-- Filtros por Columna -->
            <div style="margin-top: 2rem;">
                <h4 style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary); margin: 0 0 1rem 0;">
                    <i class="fas fa-search mr-2"></i>Buscar por Columna
                </h4>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.25rem;">Cuenta</label>
                        <input type="text" id="filter_cuenta" class="input-gray" placeholder="Buscar cuenta..." style="font-size: 0.813rem; padding: 0.5rem;" oninput="filterTable()">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.25rem;">Beneficiario</label>
                        <input type="text" id="filter_beneficiario" class="input-gray" placeholder="Buscar beneficiario..." style="font-size: 0.813rem; padding: 0.5rem;" oninput="filterTable()">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.25rem;">Concepto</label>
                        <input type="text" id="filter_concepto" class="input-gray" placeholder="Buscar concepto..." style="font-size: 0.813rem; padding: 0.5rem;" oninput="filterTable()">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.25rem;">Clase</label>
                        <input type="text" id="filter_clase" class="input-gray" placeholder="Buscar clase..." style="font-size: 0.813rem; padding: 0.5rem;" oninput="filterTable()">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.25rem;">Categoría</label>
                        <input type="text" id="filter_categoria" class="input-gray" placeholder="Buscar categoría..." style="font-size: 0.813rem; padding: 0.5rem;" oninput="filterTable()">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.25rem;">Inmueble</label>
                        <input type="text" id="filter_inmueble" class="input-gray" placeholder="Buscar inmueble..." style="font-size: 0.813rem; padding: 0.5rem;" oninput="filterTable()">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.25rem;">Cliente</label>
                        <input type="text" id="filter_cliente" class="input-gray" placeholder="Buscar cliente..." style="font-size: 0.813rem; padding: 0.5rem;" oninput="filterTable()">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.25rem;">Referencia</label>
                        <input type="text" id="filter_referencia" class="input-gray" placeholder="Buscar referencia..." style="font-size: 0.813rem; padding: 0.5rem;" oninput="filterTable()">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.25rem;">Método de Pago</label>
                        <select id="filter_metodo_pago" class="input-gray" style="font-size: 0.813rem; padding: 0.5rem;" onchange="filterTable()">
                            <option value="">Todos los métodos</option>
                            <option value="transferencia">Transferencia</option>
                            <option value="cheque">Cheque</option>
                            <option value="efectivo">Efectivo</option>
                            <option value="spei">SPEI</option>
                            <option value="tarjeta">Tarjeta</option>
                            <option value="deposito">Depósito</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Controles de Visibilidad de Columnas -->
            <div style="margin-top: 2rem;">
                <h4 style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary); margin: 0 0 1rem 0;">
                    <i class="fas fa-columns mr-2"></i>Visibilidad de Columnas
                </h4>
                <div class="compact-filters">
                    <label class="filter-tag">
                        <input type="checkbox" id="toggle_cuenta" class="column-toggle" checked onchange="toggleColumn('cuenta')">
                        <span>Cuenta</span>
                    </label>
                    <label class="filter-tag">
                        <input type="checkbox" id="toggle_inmueble" class="column-toggle" checked onchange="toggleColumn('inmueble')">
                        <span>Inmueble</span>
                    </label>
                    <label class="filter-tag">
                        <input type="checkbox" id="toggle_referencia" class="column-toggle" checked onchange="toggleColumn('referencia')">
                        <span>Referencia</span>
                    </label>
                    <label class="filter-tag">
                        <input type="checkbox" id="toggle_metodo_pago" class="column-toggle" checked onchange="toggleColumn('metodo-pago')">
                        <span>Método Pago</span>
                    </label>
                    <label class="filter-tag">
                        <input type="checkbox" id="toggle_observaciones" class="column-toggle" onchange="toggleColumn('observaciones')">
                        <span>Observaciones</span>
                    </label>
                    <label class="filter-tag">
                        <input type="checkbox" id="toggle_documento" class="column-toggle" checked onchange="toggleColumn('documento')">
                        <span>Documentos</span>
                    </label>
                    <label class="filter-tag">
                        <input type="checkbox" id="toggle_tipo" class="column-toggle" checked onchange="toggleColumn('tipo')">
                        <span>Tipo</span>
                    </label>
                    <label class="filter-tag">
                        <input type="checkbox" id="toggle_iva" class="column-toggle" onchange="toggleColumn('iva')">
                        <span>IVA</span>
                    </label>
                    <label class="filter-tag">
                        <input type="checkbox" id="toggle_acciones" class="column-toggle" checked onchange="toggleColumn('acciones')">
                        <span>Acciones</span>
                    </label>
                </div>
            </div>

            <div style="margin-top: 1.5rem; text-align: right; display: flex; gap: 0.5rem; justify-content: flex-end;">
                <button class="action-btn action-btn-outline" onclick="clearAllFilters()">
                    <i class="fas fa-times" style="margin-right: 0.5rem;"></i>
                    Limpiar Todos
                </button>
                <button class="action-btn action-btn-primary" onclick="toggleFilters()">
                    <i class="fas fa-check" style="margin-right: 0.5rem;"></i>
                    Aplicar
                </button>
            </div>

            <!-- Campos de Renta (condicionales) -->
            <div id="renta_fields" style="display: none; margin-top: 1rem; padding: 1rem; background: var(--bg-secondary); border-radius: 6px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.813rem; font-weight: 500; color: var(--text-primary); margin-bottom: 0.5rem;">
                            Mes de la Renta
                        </label>
                        <select id="mes_renta" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-primary); border-radius: 6px; background: var(--bg-primary); color: var(--text-primary); font-size: 0.875rem;">
                            <option value="1">Enero</option>
                            <option value="2">Febrero</option>
                            <option value="3">Marzo</option>
                            <option value="4">Abril</option>
                            <option value="5">Mayo</option>
                            <option value="6">Junio</option>
                            <option value="7">Julio</option>
                            <option value="8">Agosto</option>
                            <option value="9">Septiembre</option>
                            <option value="10">Octubre</option>
                            <option value="11">Noviembre</option>
                            <option value="12">Diciembre</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.813rem; font-weight: 500; color: var(--text-primary); margin-bottom: 0.5rem;">
                            Tipo de Pago
                        </label>
                        <div style="display: flex; gap: 1rem; align-items: center; margin-top: 0.75rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; cursor: pointer;">
                                <input type="radio" name="tipo_pago_renta" value="a_cuenta">
                                <span>A Cuenta</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; cursor: pointer;">
                                <input type="radio" name="tipo_pago_renta" value="saldo">
                                <span>Saldo</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Theme Selector -->
    <div style="margin-bottom: 1rem; display: flex; justify-content: flex-end; align-items: center; gap: 1rem;">
        <div class="theme-selector">
            <span style="font-weight: 600; color: var(--text-primary); margin-right: 0.5rem;">
                <i class="fas fa-palette"></i> Tema de Colores:
            </span>
            <div class="theme-option azul active" onclick="cambiarTemaTabla('azul')" title="Azul"></div>
            <div class="theme-option verde" onclick="cambiarTemaTabla('verde')" title="Verde"></div>
            <div class="theme-option gris" onclick="cambiarTemaTabla('gris')" title="Gris"></div>
            <div class="theme-option beige" onclick="cambiarTemaTabla('beige')" title="Beige"></div>
            <div class="theme-option morado" onclick="cambiarTemaTabla('morado')" title="Morado"></div>
            <div class="theme-option rosa" onclick="cambiarTemaTabla('rosa')" title="Rosa"></div>
        </div>
    </div>

    <!-- Table -->
    @if($movimientos->count() > 0)
        <div class="modern-table-container">
            <div style="overflow-x: auto;">
                <table class="modern-table theme-azul" id="tablaMovimientos">
                    <thead>
                        <tr>
                            <th style="padding: 0.75rem 1rem; width: 40px;">
                                <input type="checkbox" id="select-all" onchange="toggleSelectAll(this)"
                                       style="width: 18px; height: 18px; cursor: pointer;"
                                       title="Seleccionar todos">
                            </th>
                            <th style="padding: 0.75rem 1rem;">
                                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                    <div onclick="sortTable(1)" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                                        <span>Fecha</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="date" id="filter-fecha" onchange="filterByColumn()"
                                           style="width: 100%; padding: 0.25rem 0.5rem; font-size: 0.75rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-primary); color: var(--text-primary);">
                                </div>
                            </th>
                            <th class="columna-cuenta" style="padding: 0.75rem 1rem;">
                                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                    <div onclick="sortTable(1)" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                                        <span>Cuenta</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <div class="multiselect-container" data-column="cuenta"></div>
                                </div>
                            </th>
                            <th style="padding: 0.75rem 1rem;">
                                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                    <div onclick="sortTable(2)" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                                        <span>Beneficiario</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <div class="multiselect-container" data-column="beneficiario"></div>
                                </div>
                            </th>
                            <th style="padding: 0.75rem 1rem;">
                                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                    <div onclick="sortTable(3)" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                                        <span>Concepto</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <div class="multiselect-container" data-column="concepto"></div>
                                </div>
                            </th>
                            <th style="padding: 0.75rem 1rem;">
                                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                    <div onclick="sortTable(4)" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                                        <span>Clase</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <div class="multiselect-container" data-column="clase"></div>
                                </div>
                            </th>
                            <th style="padding: 0.75rem 1rem;">
                                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                    <div onclick="sortTable(5)" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                                        <span>Categoría</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <div class="multiselect-container" data-column="categoria"></div>
                                </div>
                            </th>
                            <th class="columna-inmueble" style="padding: 0.75rem 1rem;">
                                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                    <div onclick="sortTable(6)" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                                        <span>Inmueble</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <div class="multiselect-container" data-column="inmueble"></div>
                                </div>
                            </th>
                            <th style="padding: 0.75rem 1rem;">
                                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                    <div onclick="sortTable(7)" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                                        <span>Cliente</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <div class="multiselect-container" data-column="cliente"></div>
                                </div>
                            </th>
                            <th class="columna-referencia" style="padding: 0.75rem 1rem;">
                                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                    <div onclick="sortTable(8)" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                                        <span>Referencia</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <div class="multiselect-container" data-column="referencia"></div>
                                </div>
                            </th>
                            <th class="columna-metodo-pago" style="padding: 0.75rem 1rem;">
                                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                    <div onclick="sortTable(9)" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                                        <span>Método Pago</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <div class="multiselect-container" data-column="metodo_pago"></div>
                                </div>
                            </th>
                            <th class="columna-observaciones" style="padding: 0.75rem 1rem; display: none;">
                                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                    <div onclick="sortTable(10)" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                                        <span>Observaciones</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" id="filter-observaciones" placeholder="Buscar..." onchange="filterByColumn()"
                                           style="width: 100%; padding: 0.25rem 0.5rem; font-size: 0.75rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-primary); color: var(--text-primary);">
                                </div>
                            </th>
                            <th class="columna-documento" style="text-align: center; padding: 0.75rem 1rem;">
                                <i class="fas fa-paperclip" title="Documentos"></i>
                            </th>
                            <th class="columna-tipo" style="text-align: center;">
                                Tipo
                            </th>
                            <th onclick="sortTable(9)" style="cursor: pointer; text-align: right; background: rgba(34, 197, 94, 0.05);">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: flex-end;">
                                        <span>Ingresos</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem; margin-left: 0.25rem;"></i>
                                    </div>
                                    <div style="font-size: 0.75rem; font-weight: 700; color: #16a34a;">
                                        ${{ number_format($totalIngresos, 2) }}
                                    </div>
                                </div>
                            </th>
                            <th onclick="sortTable(10)" style="cursor: pointer; text-align: right; background: rgba(239, 68, 68, 0.05);">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: flex-end;">
                                        <span>Egresos</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem; margin-left: 0.25rem;"></i>
                                    </div>
                                    <div style="font-size: 0.75rem; font-weight: 700; color: #dc2626;">
                                        ${{ number_format($totalEgresos, 2) }}
                                    </div>
                                </div>
                            </th>
                            <th onclick="sortTable(10)" style="cursor: pointer; text-align: right;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: flex-end;">
                                        <span>Saldo</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem; margin-left: 0.25rem;"></i>
                                    </div>
                                    <div style="font-size: 0.75rem; font-weight: 700; color: var(--accent);">
                                        ${{ number_format($balance, 2) }}
                                    </div>
                                </div>
                            </th>
                            <th class="columna-iva-desglosado" style="display: none; text-align: center;">
                                IVA Desg.
                            </th>
                            <th class="columna-importe-iva" style="display: none; text-align: right;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <span>Importe IVA</span>
                                    <div id="total-iva-header" style="font-size: 0.75rem; font-weight: 700; color: #f59e0b;">
                                        $0.00
                                    </div>
                                </div>
                            </th>
                            <th class="columna-acciones" style="text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Fila de Saldo Inicial -->
                        <tr style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(99, 102, 241, 0.05)); border-top: 2px solid var(--accent); border-bottom: 2px solid var(--accent);">
                            <td style="padding: 1rem;"></td>
                            <td colspan="12" style="font-weight: 700; color: var(--accent); padding: 1rem;">
                                <i class="fas fa-flag-checkered" style="margin-right: 0.5rem;"></i>
                                SALDO INICIAL
                            </td>
                            <td style="text-align: right; padding: 1rem;"></td>
                            <td style="text-align: right; padding: 1rem;"></td>
                            <td style="text-align: right; font-weight: 700; font-size: 1rem; color: var(--accent); padding: 1rem;">
                                <strong>${{ number_format($saldoInicial, 2) }}</strong>
                            </td>
                            <td class="columna-iva-desglosado" style="display: none;"></td>
                            <td class="columna-importe-iva" style="display: none;"></td>
                            <td></td>
                        </tr>

                        @php
                            $ultimoMes = null;
                            $mesActual = now()->format('Y-m');
                        @endphp

                        @foreach($movimientos as $movimiento)
                            @php
                                $montoTotal = $movimiento->monto ?? 0;
                                $montoNeto = $montoTotal / 1.16;
                                $montoIVA = $montoTotal - $montoNeto;

                                // Ajustar signo del IVA según tipo de movimiento
                                // Si es egreso (gasto), el IVA es negativo (IVA acreditable)
                                // Si es ingreso, el IVA es positivo (IVA por pagar)

                                // Obtener tipo de movimiento - usar SOLO el campo tipo del movimiento (es la fuente de verdad)
                                // El campo tipo se establece correctamente en el controlador basado en tipo_operacion
                                $tipoMovimiento = ($movimiento->tipo == 'cargo') ? 'egreso' : 'ingreso';

                                // Calcular saldo corrido
                                if ($tipoMovimiento == 'ingreso') {
                                    $saldoActual += $montoTotal;
                                } elseif ($tipoMovimiento == 'egreso') {
                                    $saldoActual -= $montoTotal;
                                }

                                $saldoFila = $saldoActual;

                                // Detectar cambio de mes
                                $fechaMovimiento = \Carbon\Carbon::parse($movimiento->fecha_movimiento);
                                $mesMovimiento = $fechaMovimiento->format('Y-m');
                                $mostrarSeparadorMes = false;

                                if ($ultimoMes === null || $ultimoMes !== $mesMovimiento) {
                                    $mostrarSeparadorMes = true;
                                }
                                $ultimoMes = $mesMovimiento;
                            @endphp

                            {{-- Mostrar separador de mes --}}
                            @if($mostrarSeparadorMes)
                                <tr class="month-separator" data-month="{{ $mesMovimiento }}" style="background: rgba(99, 102, 241, 0.03); border-top: 1px solid var(--border-light);">
                                    <td colspan="20" style="padding: 0.5rem 1rem; font-weight: 400; color: var(--text-muted); text-align: left; font-size: 0.813rem;">
                                        <i class="fas fa-calendar-alt" style="margin-right: 0.5rem; color: var(--text-muted); opacity: 0.6;"></i>
                                        {{ ucfirst($fechaMovimiento->locale('es')->isoFormat('MMMM YYYY')) }}
                                    </td>
                                </tr>
                            @endif

                            <tr data-movimiento-id="{{ $movimiento->id }}">
                                <td style="text-align: center; padding: 0.875rem 1rem;">
                                    <input type="checkbox" class="select-row" value="{{ $movimiento->id }}" onchange="updateBulkDeleteButton()"
                                           style="width: 18px; height: 18px; cursor: pointer;">
                                </td>
                                <td style="white-space: nowrap;">{{ $movimiento->fecha_movimiento ? \Carbon\Carbon::parse($movimiento->fecha_movimiento)->format('d/m/Y') : 'N/A' }}</td>
                                <td class="columna-cuenta">
                                    <span style="padding: 0.25rem 0.5rem; background: var(--bg-secondary); border-radius: 4px; font-size: 0.813rem; white-space: nowrap;">
                                        {{ $movimiento->cuentaBancaria->nombre ?? 'Sin cuenta' }}
                                    </span>
                                </td>
                                <td class="editable-cell" data-field="beneficiario" data-type="text"
                                    data-movimiento-id="{{ $movimiento->id }}"
                                    style="position: relative; padding-right: 2.5rem;"
                                    title="Doble clic en el ícono para editar">
                                    <span class="cell-content">{{ $movimiento->beneficiario ?? $movimiento->cliente ?? '-' }}</span>
                                    <i class="fas fa-edit edit-icon"
                                       ondblclick="makeEditableByIcon(this)"
                                       style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); opacity: 0.4; transition: all 0.2s; font-size: 0.75rem; color: var(--accent); cursor: pointer; padding: 0.25rem;"
                                       onmouseover="this.style.opacity='1'; this.style.transform='translateY(-50%) scale(1.2)'"
                                       onmouseout="this.style.opacity='0.4'; this.style.transform='translateY(-50%) scale(1)'"></i>
                                </td>
                                <td class="editable-cell" data-field="concepto" data-type="textarea"
                                    data-movimiento-id="{{ $movimiento->id }}"
                                    style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; position: relative; padding-right: 2.5rem;"
                                    title="Doble clic en el ícono para editar">
                                    <span class="cell-content">{{ $movimiento->concepto ?? 'Sin descripción' }}</span>
                                    <i class="fas fa-edit edit-icon"
                                       ondblclick="makeEditableByIcon(this)"
                                       style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); opacity: 0.4; transition: all 0.2s; font-size: 0.75rem; color: var(--accent); cursor: pointer; padding: 0.25rem;"
                                       onmouseover="this.style.opacity='1'; this.style.transform='translateY(-50%) scale(1.2)'"
                                       onmouseout="this.style.opacity='0.4'; this.style.transform='translateY(-50%) scale(1)'"></i>
                                </td>
                                <td class="editable-cell" data-field="clase" data-type="text"
                                    data-movimiento-id="{{ $movimiento->id }}"
                                    style="position: relative; padding-right: 2.5rem;"
                                    title="Doble clic en el ícono para editar">
                                    <span class="cell-content" style="color: var(--text-muted); font-size: 0.813rem;">{{ $movimiento->clase ?? 'Operativo' }}</span>
                                    <i class="fas fa-edit edit-icon"
                                       ondblclick="makeEditableByIcon(this)"
                                       style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); opacity: 0.4; transition: all 0.2s; font-size: 0.75rem; color: var(--accent); cursor: pointer; padding: 0.25rem;"
                                       onmouseover="this.style.opacity='1'; this.style.transform='translateY(-50%) scale(1.2)'"
                                       onmouseout="this.style.opacity='0.4'; this.style.transform='translateY(-50%) scale(1)'"></i>
                                </td>
                                <td class="editable-cell" data-field="categoria" data-type="text"
                                    data-movimiento-id="{{ $movimiento->id }}"
                                    style="position: relative; padding-right: 2.5rem;"
                                    title="Doble clic en el ícono para editar">
                                    <span class="cell-content" style="color: var(--text-muted); font-size: 0.813rem;">{{ $movimiento->categoria ?? 'General' }}</span>
                                    <i class="fas fa-edit edit-icon"
                                       ondblclick="makeEditableByIcon(this)"
                                       style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); opacity: 0.4; transition: all 0.2s; font-size: 0.75rem; color: var(--accent); cursor: pointer; padding: 0.25rem;"
                                       onmouseover="this.style.opacity='1'; this.style.transform='translateY(-50%) scale(1.2)'"
                                       onmouseout="this.style.opacity='0.4'; this.style.transform='translateY(-50%) scale(1)'"></i>
                                </td>
                                <td class="editable-cell columna-inmueble" data-field="inmueble" data-type="text"
                                    data-movimiento-id="{{ $movimiento->id }}"
                                    style="position: relative; padding-right: 2.5rem;"
                                    title="Doble clic en el ícono para editar">
                                    <span class="cell-content" style="font-size: 0.813rem;">{{ $movimiento->inmueble ?? '-' }}</span>
                                    <i class="fas fa-edit edit-icon"
                                       ondblclick="makeEditableByIcon(this)"
                                       style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); opacity: 0.4; transition: all 0.2s; font-size: 0.75rem; color: var(--accent); cursor: pointer; padding: 0.25rem;"
                                       onmouseover="this.style.opacity='1'; this.style.transform='translateY(-50%) scale(1.2)'"
                                       onmouseout="this.style.opacity='0.4'; this.style.transform='translateY(-50%) scale(1)'"></i>
                                </td>
                                <td class="editable-cell" data-field="cliente" data-type="text"
                                    data-movimiento-id="{{ $movimiento->id }}"
                                    style="position: relative; padding-right: 2.5rem;"
                                    title="Doble clic en el ícono para editar">
                                    <span class="cell-content" style="font-size: 0.813rem;">{{ $movimiento->cliente ?? '-' }}</span>
                                    <i class="fas fa-edit edit-icon"
                                       ondblclick="makeEditableByIcon(this)"
                                       style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); opacity: 0.4; transition: all 0.2s; font-size: 0.75rem; color: var(--accent); cursor: pointer; padding: 0.25rem;"
                                       onmouseover="this.style.opacity='1'; this.style.transform='translateY(-50%) scale(1.2)'"
                                       onmouseout="this.style.opacity='0.4'; this.style.transform='translateY(-50%) scale(1)'"></i>
                                </td>
                                {{-- Columna Referencia --}}
                                <td class="editable-cell columna-referencia" data-field="referencia" data-type="text"
                                    data-movimiento-id="{{ $movimiento->id }}"
                                    style="position: relative; padding-right: 2.5rem; font-size: 0.813rem; color: var(--text-muted);"
                                    title="Doble clic en el ícono para editar">
                                    <span class="cell-content">{{ $movimiento->referencia ?? '-' }}</span>
                                    <i class="fas fa-edit edit-icon"
                                       ondblclick="makeEditableByIcon(this)"
                                       style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); opacity: 0.4; transition: all 0.2s; font-size: 0.75rem; color: var(--accent); cursor: pointer; padding: 0.25rem;"
                                       onmouseover="this.style.opacity='1'; this.style.transform='translateY(-50%) scale(1.2)'"
                                       onmouseout="this.style.opacity='0.4'; this.style.transform='translateY(-50%) scale(1)'"></i>
                                </td>
                                {{-- Columna Método de Pago --}}
                                <td class="columna-metodo-pago" style="font-size: 0.813rem; color: var(--text-secondary); text-align: center;">
                                    @php
                                        $metodosIconos = [
                                            'transferencia' => ['icon' => 'exchange-alt', 'color' => '#3b82f6', 'text' => 'Transf.'],
                                            'cheque' => ['icon' => 'money-check', 'color' => '#10b981', 'text' => 'Cheque'],
                                            'efectivo' => ['icon' => 'money-bill-wave', 'color' => '#22c55e', 'text' => 'Efectivo'],
                                            'spei' => ['icon' => 'bolt', 'color' => '#8b5cf6', 'text' => 'SPEI'],
                                            'tarjeta' => ['icon' => 'credit-card', 'color' => '#f59e0b', 'text' => 'Tarjeta'],
                                            'deposito' => ['icon' => 'university', 'color' => '#6366f1', 'text' => 'Depósito']
                                        ];
                                        $metodo = $movimiento->metodo_pago ?? 'transferencia';
                                        $metodoData = $metodosIconos[$metodo] ?? $metodosIconos['transferencia'];
                                    @endphp
                                    <span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.5rem; background: {{ $metodoData['color'] }}15; border: 1px solid {{ $metodoData['color'] }}; border-radius: 6px; color: {{ $metodoData['color'] }}; font-size: 0.75rem; font-weight: 500;" title="{{ ucfirst($metodo) }}">
                                        <i class="fas fa-{{ $metodoData['icon'] }}"></i>
                                        <span>{{ $metodoData['text'] }}</span>
                                    </span>
                                </td>
                                {{-- Columna Observaciones (oculta por defecto) --}}
                                <td class="columna-observaciones" style="display: none; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 0.75rem; color: var(--text-muted);" title="{{ $movimiento->observaciones ?? '-' }}">
                                    {{ $movimiento->observaciones ? Str::limit($movimiento->observaciones, 50) : '-' }}
                                </td>
                                {{-- Columna Documento --}}
                                <td class="columna-documento" style="text-align: center;">
                                    @php
                                        $totalDocs = $movimiento->documentos->count();
                                        if ($movimiento->documento_url) {
                                            $totalDocs++;
                                        }
                                    @endphp
                                    @if($totalDocs > 0)
                                        <button onclick="verDocumentos({{ $movimiento->id }})"
                                                style="padding: 0.25rem 0.5rem; background: transparent; border: none; color: #f59e0b; cursor: pointer; border-radius: 4px; transition: background 0.2s; position: relative; font-size: 0.875rem;"
                                                onmouseover="this.style.background='rgba(245, 158, 11, 0.1)'"
                                                onmouseout="this.style.background='transparent'"
                                                title="Ver documentos ({{ $totalDocs }})">
                                            <i class="fas fa-paperclip"></i>
                                            @if($totalDocs > 1)
                                                <span style="position: absolute; top: -4px; right: -4px; background: #f59e0b; color: white; border-radius: 50%; width: 14px; height: 14px; font-size: 0.6rem; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                                    {{ $totalDocs }}
                                                </span>
                                            @endif
                                        </button>
                                    @else
                                        <span style="color: var(--text-muted); font-size: 0.75rem;">-</span>
                                    @endif
                                </td>
                                <td class="columna-tipo" style="text-align: center; padding: 0.5rem;" data-movimiento-id="{{ $movimiento->id }}" data-current-tipo="{{ $tipoMovimiento }}">
                                    @if($tipoMovimiento == 'ingreso')
                                        <span class="tipo-badge" ondblclick="cambiarTipoMovimiento({{ $movimiento->id }}, '{{ $tipoMovimiento }}')"
                                              style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.375rem 0.75rem; background: linear-gradient(135deg, #22c55e15, #22c55e08); border: 1px solid #22c55e; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; color: #22c55e; cursor: pointer; transition: all 0.2s;"
                                              onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 2px 8px rgba(34, 197, 94, 0.3)'"
                                              onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'"
                                              title="Doble clic para cambiar tipo">
                                            <i class="fas fa-arrow-down"></i>
                                            Ingreso
                                        </span>
                                    @elseif($tipoMovimiento == 'egreso')
                                        <span class="tipo-badge" ondblclick="cambiarTipoMovimiento({{ $movimiento->id }}, '{{ $tipoMovimiento }}')"
                                              style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.375rem 0.75rem; background: linear-gradient(135deg, #ef444415, #ef444408); border: 1px solid #ef4444; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; color: #ef4444; cursor: pointer; transition: all 0.2s;"
                                              onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 2px 8px rgba(239, 68, 68, 0.3)'"
                                              onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'"
                                              title="Doble clic para cambiar tipo">
                                            <i class="fas fa-arrow-up"></i>
                                            Egreso
                                        </span>
                                    @else
                                        <span class="tipo-badge" ondblclick="cambiarTipoMovimiento({{ $movimiento->id }}, 'traspaso')"
                                              style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.375rem 0.75rem; background: linear-gradient(135deg, #3b82f615, #3b82f608); border: 1px solid #3b82f6; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; color: #3b82f6; cursor: pointer; transition: all 0.2s;"
                                              onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 2px 8px rgba(59, 130, 246, 0.3)'"
                                              onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'"
                                              title="Doble clic para cambiar tipo">
                                            <i class="fas fa-exchange-alt"></i>
                                            Traspaso
                                        </span>
                                    @endif
                                </td>
                                <td style="text-align: right; font-weight: 400; padding: 0.875rem 1rem; font-size: 0.938rem; background: rgba(34, 197, 94, 0.03);">
                                    @if($tipoMovimiento == 'ingreso')
                                        <span style="color: #16a34a;">${{ number_format($montoTotal, 2) }}</span>
                                    @else
                                        <span style="color: var(--text-muted);">-</span>
                                    @endif
                                </td>
                                <td style="text-align: right; font-weight: 400; padding: 0.875rem 1rem; font-size: 0.938rem; background: rgba(239, 68, 68, 0.03);">
                                    @if($tipoMovimiento == 'egreso')
                                        <span style="color: #dc2626;">${{ number_format($montoTotal, 2) }}</span>
                                    @else
                                        <span style="color: var(--text-muted);">-</span>
                                    @endif
                                </td>
                                <td style="text-align: right; font-weight: 700; color: var(--text-primary); padding: 0.875rem 1rem; font-size: 1rem;">
                                    <strong style="color: var(--text-primary);">${{ number_format($saldoFila, 2) }}</strong>
                                </td>
                                <td class="columna-iva-desglosado" style="display: none; text-align: center;">
                                    @if($movimiento->tiene_iva)
                                        <span style="display: inline-block; width: 8px; height: 8px; background: #22c55e; border-radius: 50%;" title="IVA Desglosado"></span>
                                    @else
                                        <span style="color: var(--text-muted);">-</span>
                                    @endif
                                </td>
                                <td class="columna-importe-iva iva-cell" style="display: none; text-align: right; font-weight: 500; color: #f59e0b;"
                                    data-iva-monto="{{ $movimiento->tiene_iva ? ($tipoMovimiento == 'egreso' ? -$montoIVA : $montoIVA) : 0 }}">
                                    @if($movimiento->tiene_iva)
                                        @if($tipoMovimiento == 'egreso')
                                            <span style="color: #dc2626;">-${{ number_format($montoIVA, 2) }}</span>
                                        @else
                                            <span style="color: #16a34a;">${{ number_format($montoIVA, 2) }}</span>
                                        @endif
                                    @else
                                        <span style="color: var(--text-muted);">-</span>
                                    @endif
                                </td>
                                <td class="columna-acciones" style="text-align: center;">
                                    <div style="display: flex; gap: 0.5rem; justify-content: center; align-items: center;">
                                        {{-- Iconos de identificación --}}
                                        @if($movimiento->es_prestamo_socio)
                                            <span style="padding: 0.25rem 0.5rem; background: linear-gradient(135deg, #8b5cf615, #8b5cf608); border: 1px solid #8b5cf6; border-radius: 6px; color: #8b5cf6; font-size: 0.75rem;" title="Préstamo Socios">
                                                <i class="fas fa-user-friends"></i>
                                            </span>
                                        @endif
                                        @if($movimiento->es_www)
                                            <span style="padding: 0.25rem 0.5rem; background: linear-gradient(135deg, #f59e0b15, #f59e0b08); border: 1px solid #f59e0b; border-radius: 6px; color: #f59e0b; font-size: 0.75rem;" title="WWW">
                                                <i class="fas fa-globe"></i>
                                            </span>
                                        @endif
                                        <button onclick='previewMovimiento(@json($movimiento))'
                                                style="padding: 0.25rem 0.5rem; background: transparent; border: none; color: #3b82f6; cursor: pointer; border-radius: 4px; transition: background 0.2s;"
                                                onmouseover="this.style.background='rgba(59, 130, 246, 0.1)'"
                                                onmouseout="this.style.background='transparent'"
                                                title="Vista previa">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="editarMovimiento({{ $movimiento->id }})"
                                                style="padding: 0.25rem 0.5rem; background: transparent; border: none; color: #10b981; cursor: pointer; border-radius: 4px; transition: background 0.2s;"
                                                onmouseover="this.style.background='rgba(16, 185, 129, 0.1)'"
                                                onmouseout="this.style.background='transparent'"
                                                title="Editar formulario completo">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        @php
                                            $totalDocs = $movimiento->documentos->count();
                                            if ($movimiento->documento_url) {
                                                $totalDocs++;
                                            }
                                        @endphp
                                        @if($totalDocs > 0)
                                            <button onclick="verDocumentos({{ $movimiento->id }})"
                                                    style="padding: 0.25rem 0.5rem; background: transparent; border: none; color: #f59e0b; cursor: pointer; border-radius: 4px; transition: background 0.2s; position: relative;"
                                                    onmouseover="this.style.background='rgba(245, 158, 11, 0.1)'"
                                                    onmouseout="this.style.background='transparent'"
                                                    title="Ver documentos ({{ $totalDocs }})">
                                                <i class="fas fa-paperclip"></i>
                                                @if($totalDocs > 1)
                                                    <span style="position: absolute; top: -4px; right: -4px; background: #f59e0b; color: white; border-radius: 50%; width: 16px; height: 16px; font-size: 0.65rem; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                                        {{ $totalDocs }}
                                                    </span>
                                                @endif
                                            </button>
                                        @endif
                                        <button onclick="uploadDocumento({{ $movimiento->id }})"
                                                style="padding: 0.25rem 0.5rem; background: transparent; border: none; color: #8b5cf6; cursor: pointer; border-radius: 4px; transition: background 0.2s;"
                                                onmouseover="this.style.background='rgba(139, 92, 246, 0.1)'"
                                                onmouseout="this.style.background='transparent'"
                                                title="{{ $movimiento->documento_url ? 'Cambiar documento' : 'Subir documento' }}">
                                            <i class="fas fa-upload"></i>
                                        </button>
                                        <button onclick="deleteMovimientoSingle({{ $movimiento->id }}, '{{ addslashes($movimiento->concepto ?? 'Movimiento') }}')"
                                                style="padding: 0.25rem 0.5rem; background: transparent; border: none; color: #ef4444; cursor: pointer; border-radius: 4px; transition: background 0.2s;"
                                                onmouseover="this.style.background='rgba(239, 68, 68, 0.1)'"
                                                onmouseout="this.style.background='transparent'"
                                                title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        <!-- Fila de Totales -->
                        @php
                            $totalIngresosTabla = 0;
                            $totalEgresosTabla = 0;
                            $totalIVATabla = 0;

                            foreach($movimientos as $mov) {
                                $tipoMov = optional($mov->tipoMovimiento)->tipo;

                                // Fallback si no tiene relación tipoMovimiento
                                if (!$tipoMov && $mov->tipo) {
                                    $tipoMov = ($mov->tipo == 'cargo') ? 'egreso' : 'ingreso';
                                }

                                if ($tipoMov == 'ingreso') {
                                    $totalIngresosTabla += $mov->monto ?? 0;
                                } elseif ($tipoMov == 'egreso') {
                                    $totalEgresosTabla += $mov->monto ?? 0;
                                }

                                // Calcular IVA con signo correcto
                                if ($mov->tiene_iva) {
                                    $ivaAmount = $mov->monto_iva ?? (($mov->monto ?? 0) - (($mov->monto ?? 0) / 1.16));
                                    // Si es egreso, restar (IVA acreditable), si es ingreso, sumar (IVA por pagar)
                                    if ($tipoMov == 'egreso') {
                                        $totalIVATabla -= $ivaAmount;
                                    } else if ($tipoMov == 'ingreso') {
                                        $totalIVATabla += $ivaAmount;
                                    }
                                }
                            }

                            $saldoPagina = $totalIngresosTabla - $totalEgresosTabla;
                        @endphp
                        <tr style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.05)); border-top: 2px solid #10b981; border-bottom: 2px solid #10b981; font-weight: 700;">
                            <td style="padding: 1rem;"></td>
                            <td colspan="9" style="padding: 1rem; color: var(--text-primary); font-size: 1rem;">
                                <i class="fas fa-calculator" style="margin-right: 0.5rem;"></i>
                                TOTALES DE ESTA PÁGINA
                            </td>
                            <td style="text-align: right; color: var(--text-primary); padding: 1rem; font-size: 1rem;">
                                <strong>${{ number_format($totalIngresosTabla, 2) }}</strong>
                            </td>
                            <td style="text-align: right; color: var(--text-primary); padding: 1rem; font-size: 1rem;">
                                <strong>${{ number_format($totalEgresosTabla, 2) }}</strong>
                            </td>
                            <td style="text-align: right; padding: 1rem; font-size: 1.125rem;">
                                <strong style="color: var(--text-primary);">${{ number_format($saldoActual, 2) }}</strong>
                            </td>
                            <td class="columna-iva-desglosado" style="display: none; text-align: center; padding: 1rem;">
                                -
                            </td>
                            <td class="columna-importe-iva" style="display: none; text-align: right; padding: 1rem; font-size: 1rem;">
                                <strong style="color: #f59e0b;">${{ number_format($totalIVATabla, 2) }}</strong>
                            </td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="gray-card" style="text-align: center; padding: 4rem 2rem;">
            <i class="fas fa-inbox" style="font-size: 4rem; color: var(--text-muted); opacity: 0.3; margin-bottom: 1.5rem;"></i>
            <h3 style="color: var(--text-primary); font-size: 1.25rem; font-weight: 600; margin: 0 0 0.5rem 0;">
                No hay movimientos registrados
            </h3>
            <p style="color: var(--text-muted); margin: 0 0 1.5rem 0;">
                Comienza registrando tu primer movimiento bancario
            </p>
            <a href="{{ url('/movimientos/create') }}" class="action-btn action-btn-primary">
                <i class="fas fa-plus" style="margin-right: 0.5rem;"></i>
                Crear Primer Movimiento
            </a>
        </div>
    @endif

    <!-- Botón Flotante -->
    <a href="{{ url('/movimientos/create') }}"
       id="floating-btn"
       style="position: fixed; bottom: 2rem; right: 2rem; width: 56px; height: 56px; background: linear-gradient(135deg, var(--accent), var(--primary)); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0,0,0,0.15); text-decoration: none; transition: all 0.3s ease; z-index: 100;"
       onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.25)'"
       onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.15)'"
       title="Crear Otro Movimiento">
        <i class="fas fa-plus" style="font-size: 1.25rem;"></i>
    </a>

    @if(session('nuevo_movimiento'))
        <!-- Indicador pulsante en el botón flotante -->
        <style>
            @keyframes pulse {
                0%, 100% {
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15), 0 0 0 0 rgba(59, 130, 246, 0.7);
                }
                50% {
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15), 0 0 0 15px rgba(59, 130, 246, 0);
                }
            }
            #floating-btn {
                animation: pulse 2s ease-in-out 5;
            }
        </style>
    @endif
@endsection

@push('scripts')
<script>
    // Toggle filtros
    function toggleFilters() {
        const section = document.getElementById('filters_section');
        section.style.display = section.style.display === 'none' ? 'block' : 'none';
    }

    // Toggle columnas IVA
    function toggleIVAColumns(checkbox) {
        const columnas = document.querySelectorAll('.columna-iva-desglosado, .columna-importe-iva');
        const isChecked = checkbox.checked;
        checkbox.checked = !isChecked;

        const text = document.getElementById('iva_toggle_text');
        text.textContent = checkbox.checked ? 'Ocultar IVA' : 'Mostrar IVA';

        columnas.forEach(col => {
            col.style.display = checkbox.checked ? '' : 'none';
        });

        // Actualizar total de IVA en el header si está visible
        if (checkbox.checked) {
            updateIVATotal();
        }
    }

    // Actualizar total de IVA en el header
    function updateIVATotal() {
        const ivaCells = document.querySelectorAll('.iva-cell');
        let total = 0;

        ivaCells.forEach(cell => {
            if (cell.style.display !== 'none' && cell.closest('tr').style.display !== 'none') {
                const monto = parseFloat(cell.dataset.ivaMonto) || 0;
                total += monto;
            }
        });

        const headerTotal = document.getElementById('total-iva-header');
        if (headerTotal) {
            const color = total >= 0 ? '#16a34a' : '#dc2626';
            headerTotal.style.color = color;
            headerTotal.textContent = (total >= 0 ? '' : '-') + '$' + Math.abs(total).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }
    }

    // Filtrar por meses
    function filterByMonth() {
        const table = document.getElementById('tablaMovimientos');
        if (!table) return;

        const tbody = table.querySelector('tbody');
        const allRows = Array.from(tbody.querySelectorAll('tr'));

        // Obtener meses seleccionados
        const selectedMonths = new Set();
        document.querySelectorAll('.month-filter:checked').forEach(filter => {
            selectedMonths.add(filter.dataset.month);
        });

        // Si no hay meses seleccionados, mostrar todo
        const anyMonthSelected = selectedMonths.size > 0;

        allRows.forEach(row => {
            // Saltar filas especiales (saldo inicial, totales)
            if (row.style.background && (
                row.style.background.includes('rgba(59, 130, 246') ||
                row.style.background.includes('rgba(16, 185, 129'))) {
                return;
            }

            // Si es separador de mes
            if (row.classList.contains('month-separator')) {
                const rowMonth = row.dataset.month;
                if (anyMonthSelected) {
                    const monthPart = rowMonth.split('-')[1];
                    row.style.display = selectedMonths.has(monthPart) ? '' : 'none';
                } else {
                    row.style.display = '';
                }
                return;
            }

            // Para filas normales de movimientos
            if (anyMonthSelected && row.dataset.movimientoId) {
                const cells = row.cells;
                if (!cells || cells.length < 2) return;

                const fechaText = cells[1]?.textContent.trim() || '';
                const [day, month, year] = fechaText.split('/');

                if (month) {
                    const monthPadded = month.padStart(2, '0');
                    row.style.display = selectedMonths.has(monthPadded) ? '' : 'none';
                }
            } else if (!anyMonthSelected && row.dataset.movimientoId) {
                row.style.display = '';
            }
        });

        // Actualizar contador
        updateVisibleCount();

        // Actualizar IVA total si las columnas están visibles
        const ivaToggle = document.getElementById('iva_toggle');
        if (ivaToggle && ivaToggle.checked) {
            updateIVATotal();
        }
    }

    // Actualizar contador de registros visibles
    function updateVisibleCount() {
        const table = document.getElementById('tablaMovimientos');
        if (!table) return;

        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr[data-movimiento-id]'));

        let visibleCount = 0;
        rows.forEach(row => {
            if (row.style.display !== 'none') {
                visibleCount++;
            }
        });

        const totalRegistros = document.getElementById('total_registros');
        if (totalRegistros) {
            totalRegistros.textContent = visibleCount;
        }
    }

    // Toggle campos de renta
    function toggleRentaFields(checkbox) {
        const fields = document.getElementById('renta_fields');
        fields.style.display = checkbox.checked ? 'block' : 'none';
    }

    // Establecer mes actual
    document.addEventListener('DOMContentLoaded', function() {
        const mesRenta = document.getElementById('mes_renta');
        if (mesRenta) {
            mesRenta.value = new Date().getMonth() + 1;
        }

        // Poblar dropdowns de filtro con valores únicos
        populateFilterDropdowns();

        // Destacar movimiento recién creado
        @if(session('nuevo_movimiento'))
            const table = document.getElementById('tablaMovimientos');
            if (table) {
                const firstRow = table.querySelector('tbody tr:first-child');
                if (firstRow) {
                    // Agregar clase de highlight
                    firstRow.classList.add('nuevo-movimiento-highlight');

                    // Scroll suave hacia la tabla
                    setTimeout(() => {
                        firstRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 300);

                    // Remover highlight después de la animación
                    setTimeout(() => {
                        firstRow.classList.remove('nuevo-movimiento-highlight');
                    }, 6500);
                }
            }
        @endif

        // Auto-cerrar mensaje de éxito después de 8 segundos
        const successMessage = document.getElementById('success-message');
        if (successMessage) {
            setTimeout(() => {
                successMessage.style.opacity = '0';
                successMessage.style.transition = 'opacity 0.5s ease';
                setTimeout(() => successMessage.remove(), 500);
            }, 8000);
        }
    });

    // Ordenar tabla
    let sortDirection = {};

    function sortTable(columnIndex) {
        const table = document.getElementById('tablaMovimientos');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const headers = table.querySelectorAll('th');

        sortDirection[columnIndex] = sortDirection[columnIndex] === 'asc' ? 'desc' : 'asc';

        // Actualizar iconos
        headers.forEach((header, idx) => {
            const icon = header.querySelector('i');
            if (icon) {
                if (idx === columnIndex) {
                    icon.className = sortDirection[columnIndex] === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down';
                    icon.style.opacity = '1';
                } else {
                    icon.className = 'fas fa-sort';
                    icon.style.opacity = '0.5';
                }
            }
        });

        rows.sort((a, b) => {
            let aValue = a.cells[columnIndex].textContent.trim();
            let bValue = b.cells[columnIndex].textContent.trim();

            if (columnIndex === 1) { // Fecha (ahora índice 1 porque índice 0 es checkbox)
                const [aDay, aMonth, aYear] = aValue.split('/');
                const [bDay, bMonth, bYear] = bValue.split('/');
                aValue = new Date(aYear, aMonth - 1, aDay);
                bValue = new Date(bYear, bMonth - 1, bDay);
            } else if (columnIndex >= 9 && columnIndex <= 13) { // Montos (ajustados por checkbox + columna tipo)
                aValue = parseFloat(aValue.replace(/[$,\-]/g, '')) || 0;
                bValue = parseFloat(bValue.replace(/[$,\-]/g, '')) || 0;
            }

            if (sortDirection[columnIndex] === 'asc') {
                return aValue < bValue ? -1 : aValue > bValue ? 1 : 0;
            } else {
                return aValue < bValue ? 1 : aValue > bValue ? -1 : 0;
            }
        });

        tbody.innerHTML = '';
        rows.forEach(row => tbody.appendChild(row));
    }

    // Filtrar tabla por columnas
    function filterTable() {
        const table = document.getElementById('tablaMovimientos');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));

        const filters = {
            cuenta: document.getElementById('filter_cuenta')?.value.toLowerCase() || '',
            beneficiario: document.getElementById('filter_beneficiario')?.value.toLowerCase() || '',
            concepto: document.getElementById('filter_concepto')?.value.toLowerCase() || '',
            clase: document.getElementById('filter_clase')?.value.toLowerCase() || '',
            categoria: document.getElementById('filter_categoria')?.value.toLowerCase() || '',
            inmueble: document.getElementById('filter_inmueble')?.value.toLowerCase() || '',
            cliente: document.getElementById('filter_cliente')?.value.toLowerCase() || ''
        };

        // Filtros de tipo de movimiento
        const tipoFilters = {
            ingreso: document.getElementById('filter_ingreso')?.checked || false,
            egreso: document.getElementById('filter_egreso')?.checked || false,
            traspaso: document.getElementById('filter_traspaso')?.checked || false
        };
        const anyTipoSelected = tipoFilters.ingreso || tipoFilters.egreso || tipoFilters.traspaso;

        let visibleCount = 0;

        rows.forEach(row => {
            // Saltar filas especiales (saldo inicial, totales)
            if (row.style.background && (row.style.background.includes('rgba(59, 130, 246') || row.style.background.includes('rgba(16, 185, 129'))) {
                return;
            }

            const cells = row.cells;
            if (!cells || cells.length < 11) return;

            // Columnas: 0=Checkbox, 1=Fecha, 2=Cuenta, 3=Beneficiario, 4=Concepto, 5=Clase, 6=Categoría, 7=Inmueble, 8=Cliente, 9=Ingreso, 10=Egreso
            const cuenta = cells[2]?.textContent.toLowerCase() || '';
            const beneficiario = cells[3]?.textContent.toLowerCase() || '';
            const concepto = cells[4]?.textContent.toLowerCase() || '';
            const clase = cells[5]?.textContent.toLowerCase() || '';
            const categoria = cells[6]?.textContent.toLowerCase() || '';
            const inmueble = cells[7]?.textContent.toLowerCase() || '';
            const cliente = cells[8]?.textContent.toLowerCase() || '';

            // Determinar tipo de movimiento basado en las columnas Ingreso/Egreso
            const ingreso = cells[9]?.textContent.trim() || '';
            const egreso = cells[10]?.textContent.trim() || '';

            let tipoMovimiento = '';
            if (ingreso && ingreso !== '-' && !ingreso.includes('$0')) {
                tipoMovimiento = 'ingreso';
            } else if (egreso && egreso !== '-' && !egreso.includes('$0')) {
                tipoMovimiento = 'egreso';
            }

            // Verificar filtro de tipo
            let tipoMatch = true;
            if (anyTipoSelected) {
                tipoMatch = (tipoFilters.ingreso && tipoMovimiento === 'ingreso') ||
                           (tipoFilters.egreso && tipoMovimiento === 'egreso') ||
                           (tipoFilters.traspaso && tipoMovimiento === 'traspaso');
            }

            const match =
                tipoMatch &&
                cuenta.includes(filters.cuenta) &&
                beneficiario.includes(filters.beneficiario) &&
                concepto.includes(filters.concepto) &&
                clase.includes(filters.clase) &&
                categoria.includes(filters.categoria) &&
                inmueble.includes(filters.inmueble) &&
                cliente.includes(filters.cliente);

            if (match) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Actualizar contador de registros visibles
        const totalRegistros = document.getElementById('total_registros');
        if (totalRegistros) {
            totalRegistros.textContent = visibleCount;
        }

        // Actualizar botón de borrado masivo
        if (typeof updateBulkDeleteButton === 'function') {
            updateBulkDeleteButton();
        }
    }

    // Limpiar filtros
    function clearAllFilters() {
        // Limpiar filtros de tipo de movimiento
        document.querySelectorAll('.tipo-filter').forEach(filter => filter.checked = false);

        // Limpiar checkboxes de operación
        document.querySelectorAll('.operation-filter').forEach(filter => filter.checked = false);

        // Limpiar filtros de mes
        document.querySelectorAll('.month-filter').forEach(filter => filter.checked = false);

        // Limpiar IVA toggle
        const ivaToggle = document.getElementById('iva_toggle');
        if (ivaToggle.checked) {
            toggleIVAColumns(ivaToggle);
        }

        // Ocultar campos de renta
        toggleRentaFields({ checked: false });

        // Limpiar filtros de columna (input text - versión antigua)
        const oldFilters = ['filter_cuenta', 'filter_beneficiario', 'filter_concepto', 'filter_clase', 'filter_categoria', 'filter_inmueble', 'filter_cliente'];
        oldFilters.forEach(id => {
            const elem = document.getElementById(id);
            if (elem) elem.value = '';
        });

        // Limpiar filtros de columna (dropdowns - versión nueva)
        const dropdownFilters = ['filter-fecha', 'filter-cuenta', 'filter-beneficiario', 'filter-concepto', 'filter-clase', 'filter-categoria', 'filter-inmueble', 'filter-cliente'];
        dropdownFilters.forEach(id => {
            const elem = document.getElementById(id);
            if (elem) {
                if (elem.tagName === 'SELECT') {
                    elem.selectedIndex = 0;
                } else {
                    elem.value = '';
                }
            }
        });

        // Resetear tabla con todas las funciones
        filterTable();
        filterByColumn();
        filterByMonth();
    }

    // Función para ocultar/mostrar columnas
    function toggleColumn(columnName) {
        const checkbox = document.getElementById('toggle_' + columnName);
        const isVisible = checkbox.checked;

        if (columnName === 'iva') {
            // Para IVA, hay dos columnas: iva-desglosado e importe-iva
            const ivaDesglosadoCols = document.querySelectorAll('.columna-iva-desglosado');
            const importeIvaCols = document.querySelectorAll('.columna-importe-iva');

            ivaDesglosadoCols.forEach(col => {
                col.style.display = isVisible ? '' : 'none';
            });
            importeIvaCols.forEach(col => {
                col.style.display = isVisible ? '' : 'none';
            });
        } else {
            // Para las demás columnas
            const columns = document.querySelectorAll('.columna-' + columnName);
            columns.forEach(col => {
                col.style.display = isVisible ? '' : 'none';
            });
        }
    }

    // Almacenar filtros seleccionados
    const selectedFilters = {
        cuenta: new Set(),
        beneficiario: new Set(),
        concepto: new Set(),
        clase: new Set(),
        categoria: new Set(),
        inmueble: new Set(),
        cliente: new Set()
    };

    // Crear multiselect con checkboxes para cada columna
    function createMultiselect(container, columnName, values) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'multiselect-button';
        button.innerHTML = `
            <span class="multiselect-text">Todos</span>
            <i class="fas fa-chevron-down" style="font-size: 0.65rem; margin-left: 0.25rem;"></i>
        `;
        button.style.cssText = `
            width: 100%;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            border: 1px solid var(--border-primary);
            border-radius: 4px;
            background: var(--bg-primary);
            color: var(--text-primary);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s;
        `;

        const dropdown = document.createElement('div');
        dropdown.className = 'multiselect-dropdown';
        dropdown.style.cssText = `
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            z-index: 1000;
            background: var(--bg-primary);
            border: 1px solid var(--border-primary);
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            margin-top: 0.25rem;
            max-height: 300px;
            overflow-y: auto;
        `;

        // Botones de selección
        const selectAllBtn = document.createElement('div');
        selectAllBtn.innerHTML = `
            <div style="display: flex; gap: 0.5rem; padding: 0.5rem; border-bottom: 1px solid var(--border-primary);">
                <button type="button" onclick="selectAllItems('${columnName}')" style="flex: 1; padding: 0.25rem 0.5rem; background: var(--accent); color: white; border: none; border-radius: 4px; font-size: 0.7rem; cursor: pointer; font-weight: 600;">
                    Todos
                </button>
                <button type="button" onclick="clearAllItems('${columnName}')" style="flex: 1; padding: 0.25rem 0.5rem; background: var(--bg-secondary); color: var(--text-primary); border: 1px solid var(--border-primary); border-radius: 4px; font-size: 0.7rem; cursor: pointer; font-weight: 600;">
                    Ninguno
                </button>
            </div>
        `;
        dropdown.appendChild(selectAllBtn);

        // Crear checkboxes para cada valor
        values.forEach(value => {
            const option = document.createElement('label');
            option.style.cssText = `
                display: flex;
                align-items: center;
                padding: 0.5rem 0.75rem;
                cursor: pointer;
                transition: background 0.2s;
                font-size: 0.75rem;
                gap: 0.5rem;
            `;
            option.onmouseover = () => option.style.background = 'var(--bg-secondary)';
            option.onmouseout = () => option.style.background = 'transparent';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.value = value;
            checkbox.style.cssText = 'width: 14px; height: 14px; cursor: pointer;';
            checkbox.onchange = () => toggleFilter(columnName, value, checkbox.checked);

            const text = document.createElement('span');
            text.textContent = value;
            text.style.cssText = 'flex: 1; color: var(--text-primary); word-break: break-word;';

            option.appendChild(checkbox);
            option.appendChild(text);
            dropdown.appendChild(option);
        });

        // Toggle dropdown
        button.onclick = (e) => {
            e.preventDefault(); // Prevenir scroll
            e.stopPropagation();
            const isOpen = dropdown.style.display === 'block';

            // Cerrar todos los demás dropdowns
            document.querySelectorAll('.multiselect-dropdown').forEach(d => d.style.display = 'none');

            // Toggle este dropdown
            dropdown.style.display = isOpen ? 'none' : 'block';
        };

        container.style.position = 'relative';
        container.appendChild(button);
        container.appendChild(dropdown);

        // Guardar referencia al botón y dropdown
        container.multiselectButton = button;
        container.multiselectDropdown = dropdown;
    }

    // Poblar todos los multiselects
    function populateFilterDropdowns() {
        const table = document.getElementById('tablaMovimientos');
        if (!table) return;

        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));

        // Objeto para almacenar valores únicos por columna
        const uniqueValues = {
            cuenta: new Set(),
            beneficiario: new Set(),
            concepto: new Set(),
            clase: new Set(),
            categoria: new Set(),
            inmueble: new Set(),
            cliente: new Set()
        };

        // Recolectar valores únicos
        rows.forEach(row => {
            if (row.style.background && (row.style.background.includes('rgba(59, 130, 246') ||
                row.style.background.includes('rgba(16, 185, 129'))) {
                return;
            }

            const cells = row.cells;
            if (!cells || cells.length < 9) return;

            const cuenta = cells[2]?.textContent.trim() || '';
            const beneficiario = cells[3]?.textContent.trim() || '';
            const concepto = cells[4]?.textContent.trim() || '';
            const clase = cells[5]?.textContent.trim() || '';
            const categoria = cells[6]?.textContent.trim() || '';
            const inmueble = cells[7]?.textContent.trim() || '';
            const cliente = cells[8]?.textContent.trim() || '';

            if (cuenta && cuenta !== '-') uniqueValues.cuenta.add(cuenta);
            if (beneficiario && beneficiario !== '-') uniqueValues.beneficiario.add(beneficiario);
            if (concepto && concepto !== '-' && concepto !== 'Sin descripción') uniqueValues.concepto.add(concepto);
            if (clase && clase !== '-') uniqueValues.clase.add(clase);
            if (categoria && categoria !== '-') uniqueValues.categoria.add(categoria);
            if (inmueble && inmueble !== '-') uniqueValues.inmueble.add(inmueble);
            if (cliente && cliente !== '-') uniqueValues.cliente.add(cliente);
        });

        // Crear multiselects
        Object.keys(uniqueValues).forEach(key => {
            const container = document.querySelector(`.multiselect-container[data-column="${key}"]`);
            if (!container) return;

            // Limpiar contenido previo
            container.innerHTML = '';

            // Crear multiselect
            const sortedValues = Array.from(uniqueValues[key]).sort();
            if (sortedValues.length > 0) {
                createMultiselect(container, key, sortedValues);
            }
        });
    }

    // Toggle filter selection
    function toggleFilter(column, value, checked) {
        if (checked) {
            selectedFilters[column].add(value);
        } else {
            selectedFilters[column].delete(value);
        }
        updateMultiselectButtonText(column);
        filterByColumn();
    }

    // Seleccionar todos los items
    function selectAllItems(column) {
        const container = document.querySelector(`.multiselect-container[data-column="${column}"]`);
        if (!container) return;

        const checkboxes = container.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach(cb => {
            cb.checked = true;
            selectedFilters[column].add(cb.value);
        });
        updateMultiselectButtonText(column);
        filterByColumn();
    }

    // Limpiar todos los items
    function clearAllItems(column) {
        const container = document.querySelector(`.multiselect-container[data-column="${column}"]`);
        if (!container) return;

        const checkboxes = container.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach(cb => {
            cb.checked = false;
        });
        selectedFilters[column].clear();
        updateMultiselectButtonText(column);
        filterByColumn();
    }

    // Actualizar texto del botón
    function updateMultiselectButtonText(column) {
        const container = document.querySelector(`.multiselect-container[data-column="${column}"]`);
        if (!container || !container.multiselectButton) return;

        const textSpan = container.multiselectButton.querySelector('.multiselect-text');
        const count = selectedFilters[column].size;

        if (count === 0) {
            textSpan.textContent = 'Todos';
            textSpan.style.color = 'var(--text-primary)';
        } else {
            textSpan.textContent = `${count} seleccionado${count > 1 ? 's' : ''}`;
            textSpan.style.color = 'var(--accent)';
            textSpan.style.fontWeight = '600';
        }
    }

    // Filtrar por columnas usando checkboxes múltiples
    function filterByColumn() {
        const table = document.getElementById('tablaMovimientos');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));

        const fechaFilter = document.getElementById('filter-fecha')?.value || '';

        let visibleCount = 0;

        rows.forEach(row => {
            // Saltar filas especiales
            if (row.style.background && (row.style.background.includes('rgba(59, 130, 246') ||
                row.style.background.includes('rgba(16, 185, 129'))) {
                return;
            }

            const cells = row.cells;
            if (!cells || cells.length < 9) return;

            // Extraer valores de las celdas (teniendo en cuenta el checkbox en cells[0] y fecha en cells[1])
            const fecha = cells[1]?.textContent.trim() || '';
            const cuenta = cells[2]?.textContent.trim() || '';
            const beneficiario = cells[3]?.textContent.trim() || '';
            const concepto = cells[4]?.textContent.trim() || '';
            const clase = cells[5]?.textContent.trim() || '';
            const categoria = cells[6]?.textContent.trim() || '';
            const inmueble = cells[7]?.textContent.trim() || '';
            const cliente = cells[8]?.textContent.trim() || '';

            // Verificar fecha
            let fechaMatch = true;
            if (fechaFilter) {
                const filterDate = new Date(fechaFilter);
                const filterDateStr = filterDate.getDate().toString().padStart(2, '0') + '/' +
                                     (filterDate.getMonth() + 1).toString().padStart(2, '0') + '/' +
                                     filterDate.getFullYear();
                fechaMatch = fecha.includes(filterDateStr);
            }

            // Verificar cada columna con filtros múltiples
            const cuentaMatch = selectedFilters.cuenta.size === 0 || selectedFilters.cuenta.has(cuenta);
            const beneficiarioMatch = selectedFilters.beneficiario.size === 0 || selectedFilters.beneficiario.has(beneficiario);
            const conceptoMatch = selectedFilters.concepto.size === 0 || selectedFilters.concepto.has(concepto);
            const claseMatch = selectedFilters.clase.size === 0 || selectedFilters.clase.has(clase);
            const categoriaMatch = selectedFilters.categoria.size === 0 || selectedFilters.categoria.has(categoria);
            const inmuebleMatch = selectedFilters.inmueble.size === 0 || selectedFilters.inmueble.has(inmueble);
            const clienteMatch = selectedFilters.cliente.size === 0 || selectedFilters.cliente.has(cliente);

            const match = fechaMatch && cuentaMatch && beneficiarioMatch && conceptoMatch && claseMatch && categoriaMatch && inmuebleMatch && clienteMatch;

            if (match) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Actualizar contador de registros visibles
        const totalRegistros = document.getElementById('total_registros');
        if (totalRegistros) {
            totalRegistros.textContent = visibleCount;
        }

        // Actualizar botón de borrado masivo
        if (typeof updateBulkDeleteButton === 'function') {
            updateBulkDeleteButton();
        }
    }

    // Cerrar dropdowns al hacer clic fuera
    document.addEventListener('click', function() {
        document.querySelectorAll('.multiselect-dropdown').forEach(d => d.style.display = 'none');
    });

    // ==================== EDICIÓN INLINE CON DOBLE CLICK EN ÍCONO ====================

    /**
     * Hacer editable una celda al hacer doble click en el ícono de editar
     */
    async function makeEditableByIcon(icon) {
        const cell = icon.closest('.editable-cell');
        const originalValue = cell.querySelector('.cell-content')?.textContent.trim() || cell.textContent.trim();
        const dataType = cell.dataset.type || 'text';
        const field = cell.dataset.field;
        const movimientoId = cell.dataset.movimientoId;

        // Si ya está en modo edición, salir
        if (cell.querySelector('input, select, textarea')) return;

        // Ocultar el ícono
        icon.style.display = 'none';

        let input;

        // Detectar si el campo debe ser un dropdown
        const dropdownFields = {
            'clase': '/clases',
            'categoria': '/categorias',
            'inmueble': '/inmuebles',
            'cliente': '/clientes',
            'metodo_pago': '/metodos-pago'
        };

        // Crear el input apropiado según el tipo
        if (dataType === 'textarea') {
            input = document.createElement('textarea');
            input.value = originalValue;
            input.rows = 3;
            input.style.cssText = 'width: 100%; padding: 0.5rem; border: 2px solid var(--accent); border-radius: 4px; background: var(--bg-primary); color: var(--text-primary); font-family: inherit; resize: vertical;';
        } else if (dropdownFields[field]) {
            // Crear select para campos de dropdown
            input = document.createElement('select');
            input.style.cssText = 'width: 100%; padding: 0.5rem; border: 2px solid var(--accent); border-radius: 4px; background: var(--bg-primary); color: var(--text-primary);';
            input.innerHTML = '<option>Cargando...</option>';

            // Cargar opciones del servidor de forma asíncrona
            fetch(dropdownFields[field])
                .then(response => response.json())
                .then(data => {
                    input.innerHTML = '<option value="">-- Seleccionar --</option>';

                    if (data.success) {
                        const items = data[field + 's'] || data[field] || data.items || data.data || [];
                        items.forEach(item => {
                            const option = document.createElement('option');
                            const itemValue = item.nombre || item.name || item;
                            option.value = itemValue;
                            option.textContent = itemValue;
                            if (itemValue === originalValue) {
                                option.selected = true;
                            }
                            input.appendChild(option);
                        });
                    }
                })
                .catch(error => {
                    console.error('Error cargando opciones:', error);
                    input.innerHTML = `<option value="${originalValue}">${originalValue}</option>`;
                });
        } else {
            // Campo de texto normal
            input = document.createElement('input');
            input.type = 'text';
            input.value = originalValue;
            input.style.cssText = 'width: 100%; padding: 0.5rem; border: 2px solid var(--accent); border-radius: 4px; background: var(--bg-primary); color: var(--text-primary);';
        }

        // Guardar al presionar Enter (excepto textarea)
        if (dataType !== 'textarea') {
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    saveEdit();
                } else if (e.key === 'Escape') {
                    cancelEdit();
                }
            });
        }

        // Guardar al perder el foco
        input.addEventListener('blur', function() {
            setTimeout(saveEdit, 200);
        });

        function saveEdit() {
            const newValue = input.value.trim();
            if (newValue !== originalValue) {
                // Mostrar loading
                cell.innerHTML = '<i class="fas fa-spinner fa-spin" style="color: var(--accent);"></i>';

                // Llamar a la API para guardar
                fetch(`/movimientos/${movimientoId}/field`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        field: field,
                        value: newValue
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Restaurar contenido con el nuevo valor
                        cell.innerHTML = `
                            <span class="cell-content">${data.display_value || newValue}</span>
                            <i class="fas fa-edit edit-icon"
                               ondblclick="makeEditableByIcon(this)"
                               style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); opacity: 0.4; transition: all 0.2s; font-size: 0.75rem; color: var(--accent); cursor: pointer; padding: 0.25rem;"
                               onmouseover="this.style.opacity='1'; this.style.transform='translateY(-50%) scale(1.2)'"
                               onmouseout="this.style.opacity='0.4'; this.style.transform='translateY(-50%) scale(1)'"></i>
                        `;
                        showNotification('Guardado exitosamente', 'success');
                    } else {
                        cancelEdit();
                        showNotification(data.message || 'Error al guardar', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    cancelEdit();
                    showNotification('Error al guardar', 'error');
                });
            } else {
                cancelEdit();
            }
        }

        function cancelEdit() {
            cell.innerHTML = `
                <span class="cell-content">${originalValue}</span>
                <i class="fas fa-edit edit-icon"
                   ondblclick="makeEditableByIcon(this)"
                   style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); opacity: 0.4; transition: all 0.2s; font-size: 0.75rem; color: var(--accent); cursor: pointer; padding: 0.25rem;"
                   onmouseover="this.style.opacity='1'; this.style.transform='translateY(-50%) scale(1.2)'"
                   onmouseout="this.style.opacity='0.4'; this.style.transform='translateY(-50%) scale(1)'"></i>
            `;
        }

        // Limpiar celda y agregar input
        const content = cell.querySelector('.cell-content');
        if (content) {
            content.style.display = 'none';
        }
        cell.appendChild(input);
        input.focus();
        input.select();
    }

    // Notificación simple
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            background: ${type === 'success' ? '#22c55e' : '#ef4444'};
            color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 10000;
            font-weight: 600;
            animation: slideIn 0.3s ease;
        `;
        notification.textContent = message;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Cambiar tipo de movimiento (Ingreso/Egreso/Traspaso)
    function cambiarTipoMovimiento(movimientoId, tipoActual) {
        // Crear modal de selección
        const modal = document.createElement('div');
        modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 10000;';

        modal.innerHTML = `
            <div style="background: var(--bg-primary); border-radius: 12px; padding: 2rem; max-width: 400px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.5);">
                <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary); margin: 0 0 1.5rem 0; text-align: center;">
                    <i class="fas fa-exchange-alt mr-2" style="color: var(--accent);"></i>
                    Cambiar Tipo de Movimiento
                </h3>
                <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1.5rem;">
                    <button onclick="confirmarCambioTipo(${movimientoId}, 'ingreso')" class="tipo-option-btn" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: linear-gradient(135deg, #22c55e15, #22c55e08); border: 2px solid #22c55e; border-radius: 8px; color: #22c55e; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                            onmouseover="this.style.background='linear-gradient(135deg, #22c55e25, #22c55e15)'; this.style.transform='translateX(5px)'"
                            onmouseout="this.style.background='linear-gradient(135deg, #22c55e15, #22c55e08)'; this.style.transform='translateX(0)'">
                        <i class="fas fa-arrow-down" style="font-size: 1.25rem;"></i>
                        <div style="flex: 1; text-align: left;">
                            <div style="font-size: 1rem;">Ingreso</div>
                            <div style="font-size: 0.75rem; opacity: 0.8;">Dinero que entra a la cuenta</div>
                        </div>
                        ${tipoActual === 'ingreso' ? '<i class="fas fa-check-circle" style="font-size: 1.25rem;"></i>' : ''}
                    </button>
                    <button onclick="confirmarCambioTipo(${movimientoId}, 'egreso')" class="tipo-option-btn" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: linear-gradient(135deg, #ef444415, #ef444408); border: 2px solid #ef4444; border-radius: 8px; color: #ef4444; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                            onmouseover="this.style.background='linear-gradient(135deg, #ef444425, #ef444415)'; this.style.transform='translateX(5px)'"
                            onmouseout="this.style.background='linear-gradient(135deg, #ef444415, #ef444408)'; this.style.transform='translateX(0)'">
                        <i class="fas fa-arrow-up" style="font-size: 1.25rem;"></i>
                        <div style="flex: 1; text-align: left;">
                            <div style="font-size: 1rem;">Egreso / Gasto</div>
                            <div style="font-size: 0.75rem; opacity: 0.8;">Dinero que sale de la cuenta</div>
                        </div>
                        ${tipoActual === 'egreso' ? '<i class="fas fa-check-circle" style="font-size: 1.25rem;"></i>' : ''}
                    </button>
                    <button onclick="confirmarCambioTipo(${movimientoId}, 'traspaso')" class="tipo-option-btn" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: linear-gradient(135deg, #3b82f615, #3b82f608); border: 2px solid #3b82f6; border-radius: 8px; color: #3b82f6; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                            onmouseover="this.style.background='linear-gradient(135deg, #3b82f625, #3b82f615)'; this.style.transform='translateX(5px)'"
                            onmouseout="this.style.background='linear-gradient(135deg, #3b82f615, #3b82f608)'; this.style.transform='translateX(0)'">
                        <i class="fas fa-exchange-alt" style="font-size: 1.25rem;"></i>
                        <div style="flex: 1; text-align: left;">
                            <div style="font-size: 1rem;">Traspaso</div>
                            <div style="font-size: 0.75rem; opacity: 0.8;">Movimiento entre cuentas</div>
                        </div>
                        ${tipoActual === 'traspaso' ? '<i class="fas fa-check-circle" style="font-size: 1.25rem;"></i>' : ''}
                    </button>
                </div>
                <button onclick="cerrarModalTipo()" style="width: 100%; padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border-primary); border-radius: 8px; color: var(--text-primary); font-weight: 600; cursor: pointer; transition: all 0.2s;"
                        onmouseover="this.style.background='var(--bg-tertiary)'"
                        onmouseout="this.style.background='var(--bg-secondary)'">
                    Cancelar
                </button>
            </div>
        `;

        document.body.appendChild(modal);
        window.currentTipoModal = modal;
    }

    function confirmarCambioTipo(movimientoId, nuevoTipo) {
        // Cerrar modal
        cerrarModalTipo();

        // Mostrar loading en el badge
        const cell = document.querySelector(`td[data-movimiento-id="${movimientoId}"][data-current-tipo]`);
        if (cell) {
            cell.innerHTML = '<i class="fas fa-spinner fa-spin" style="color: var(--accent); font-size: 1.25rem;"></i>';
        }

        // Llamar al backend para cambiar el tipo
        fetch(`/movimientos/${movimientoId}/cambiar-tipo`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ tipo: nuevoTipo })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Tipo de movimiento actualizado', 'success');
                // Recargar la página para actualizar los saldos
                setTimeout(() => location.reload(), 1000);
            } else {
                showNotification(data.message || 'Error al cambiar el tipo', 'error');
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error al cambiar el tipo', 'error');
            location.reload();
        });
    }

    function cerrarModalTipo() {
        if (window.currentTipoModal) {
            window.currentTipoModal.remove();
            window.currentTipoModal = null;
        }
    }

    // Funciones de acciones
    function verDetalle(id) {
        window.location.href = `/movimientos/${id}`;
    }

    function editarMovimiento(id) {
        // Redirigir en la misma pestaña al formulario de edición
        window.location.href = `/movimientos/${id}/edit`;
    }

    function eliminarMovimiento(id) {
        if (confirm('¿Estás seguro de que deseas eliminar este movimiento? Podrá recuperarlo desde la sección de Movimientos Eliminados.')) {
            fetch(`/movimientos/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert(data.message || 'Error al eliminar el movimiento');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al eliminar el movimiento');
            });
        }
    }

    // Seleccionar/deseleccionar todos
    function toggleSelectAll(checkbox) {
        const checkboxes = document.querySelectorAll('.select-row');
        checkboxes.forEach(cb => {
            if (cb.closest('tr').style.display !== 'none') {
                cb.checked = checkbox.checked;
            }
        });
        updateBulkDeleteButton();
    }

    // Actualizar botón de borrado masivo
    function updateBulkDeleteButton() {
        const checkboxes = document.querySelectorAll('.select-row:checked');
        const count = checkboxes.length;
        const btn = document.getElementById('bulk-delete-btn');
        const countSpan = document.getElementById('selected-count');

        if (count > 0) {
            btn.style.display = 'inline-flex';
            countSpan.textContent = count;
        } else {
            btn.style.display = 'none';
        }

        // Actualizar checkbox de seleccionar todos
        const allCheckboxes = document.querySelectorAll('.select-row');
        const visibleCheckboxes = Array.from(allCheckboxes).filter(cb => cb.closest('tr').style.display !== 'none');
        const selectAllCheckbox = document.getElementById('select-all');

        if (visibleCheckboxes.length > 0) {
            const allChecked = visibleCheckboxes.every(cb => cb.checked);
            const someChecked = visibleCheckboxes.some(cb => cb.checked);
            selectAllCheckbox.checked = allChecked;
            selectAllCheckbox.indeterminate = someChecked && !allChecked;
        }
    }

    // Confirmar borrado masivo con texto "BORRAR"
    function confirmBulkDelete() {
        const checkboxes = document.querySelectorAll('.select-row:checked');
        const count = checkboxes.length;

        // Crear modal de confirmación
        const modal = document.createElement('div');
        modal.id = 'delete-confirm-modal';
        modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 9999;';

        modal.innerHTML = `
            <div style="background: var(--bg-primary); border-radius: 12px; padding: 2rem; max-width: 500px; width: 90%; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: #ef4444; margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin: 0 0 0.5rem 0;">
                        Confirmar Eliminación
                    </h3>
                    <p style="color: var(--text-muted); margin: 0;">
                        Estás a punto de eliminar <strong style="color: #ef4444;">${count}</strong> movimiento${count > 1 ? 's' : ''}.
                    </p>
                </div>

                <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 8px; padding: 1rem; margin-bottom: 1.5rem;">
                    <p style="color: var(--text-primary); margin: 0 0 1rem 0; font-size: 0.875rem;">
                        <i class="fas fa-info-circle" style="color: #ef4444; margin-right: 0.5rem;"></i>
                        Para confirmar, escribe la palabra <strong style="color: #ef4444;">BORRAR</strong> en el campo de abajo:
                    </p>
                    <input type="text" id="confirm-delete-input" placeholder="Escribe: BORRAR"
                           style="width: 100%; padding: 0.75rem; border: 2px solid var(--border-primary); border-radius: 6px; background: var(--bg-primary); color: var(--text-primary); font-size: 1rem; text-align: center; font-weight: 600;"
                           onkeyup="if(event.key === 'Enter' && this.value.toUpperCase() === 'BORRAR') document.getElementById('confirm-delete-btn').click();">
                </div>

                <div style="display: flex; gap: 0.75rem;">
                    <button onclick="document.getElementById('delete-confirm-modal').remove()"
                            style="flex: 1; padding: 0.75rem 1.5rem; background: var(--bg-secondary); color: var(--text-primary); border: 1px solid var(--border-primary); border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                        Cancelar
                    </button>
                    <button id="confirm-delete-btn" onclick="bulkDelete()" disabled
                            style="flex: 1; padding: 0.75rem 1.5rem; background: #ef4444; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: not-allowed; opacity: 0.5; transition: all 0.2s;">
                        <i class="fas fa-trash mr-2"></i>
                        Eliminar
                    </button>
                </div>
            </div>
        `;

        document.body.appendChild(modal);

        // Focus en el input
        const input = document.getElementById('confirm-delete-input');
        input.focus();

        // Habilitar/deshabilitar botón según el texto
        input.addEventListener('input', function() {
            const btn = document.getElementById('confirm-delete-btn');
            if (this.value.toUpperCase() === 'BORRAR') {
                btn.disabled = false;
                btn.style.cursor = 'pointer';
                btn.style.opacity = '1';
            } else {
                btn.disabled = true;
                btn.style.cursor = 'not-allowed';
                btn.style.opacity = '0.5';
            }
        });
    }

    // Ejecutar borrado masivo
    function bulkDelete() {
        const checkboxes = document.querySelectorAll('.select-row:checked');
        const ids = Array.from(checkboxes).map(cb => cb.value);

        // Cerrar modal
        document.getElementById('delete-confirm-modal').remove();

        // Mostrar indicador de carga
        const loadingMsg = document.createElement('div');
        loadingMsg.id = 'loading-msg';
        loadingMsg.style.cssText = 'position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: var(--bg-primary); padding: 2rem; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); z-index: 10000; text-align: center;';
        loadingMsg.innerHTML = `
            <i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: var(--accent); margin-bottom: 1rem;"></i>
            <p style="color: var(--text-primary); margin: 0; font-weight: 600;">Eliminando movimientos...</p>
        `;
        document.body.appendChild(loadingMsg);

        // Borrar cada movimiento
        let deletedCount = 0;
        let errorCount = 0;

        const deletePromises = ids.map(id =>
            fetch(`/movimientos/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    deletedCount++;
                } else {
                    errorCount++;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                errorCount++;
            })
        );

        Promise.all(deletePromises).then(() => {
            loadingMsg.remove();

            if (errorCount === 0) {
                alert(`Se eliminaron ${deletedCount} movimiento${deletedCount > 1 ? 's' : ''} exitosamente.`);
            } else {
                alert(`Se eliminaron ${deletedCount} movimiento${deletedCount > 1 ? 's' : ''}. ${errorCount} no pudieron ser eliminados.`);
            }

            location.reload();
        });
    }

    // =====================================================
    // GLOBAL SYSTEM CALLBACKS - Editing, Preview, Delete
    // =====================================================

    /**
     * Save edited cell field via AJAX
     */
    function saveMovimientoField(id, field, value) {
        return fetch(`/movimientos/${id}/update-field`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ field, value })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                return { success: true, display_value: data.display_value || value };
            } else {
                throw new Error(data.message || 'Error al guardar');
            }
        })
        .catch(error => {
            showNotification('Error al guardar: ' + error.message, 'error');
            throw error;
        });
    }

    /**
     * Show movement preview in modal with beautiful format and document
     */
    function previewMovimiento(movimiento) {
        // Create beautiful modal
        const modal = document.createElement('div');
        modal.id = 'preview-movimiento-modal';
        modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); display: flex; align-items: center; justify-content: center; z-index: 9999; padding: 2rem; overflow-y: auto;';

        const tipoColor = movimiento.tipo_movimiento?.tipo === 'ingreso' ? '#22c55e' : '#ef4444';
        const tipoIcon = movimiento.tipo_movimiento?.tipo === 'ingreso' ? 'arrow-down' : 'arrow-up';
        const tipoTexto = movimiento.tipo_movimiento?.nombre || 'N/A';

        const hasDocument = movimiento.documento_url && movimiento.documento_url.trim() !== '';
        const isUrl = hasDocument && movimiento.documento_url.startsWith('http');
        const documentUrl = hasDocument ? (isUrl ? movimiento.documento_url : '/storage/' + movimiento.documento_url) : null;
        const isPdf = documentUrl && documentUrl.toLowerCase().endsWith('.pdf');
        const isImage = documentUrl && (documentUrl.toLowerCase().endsWith('.jpg') || documentUrl.toLowerCase().endsWith('.jpeg') || documentUrl.toLowerCase().endsWith('.png'));

        modal.innerHTML = `
            <div style="background: var(--bg-primary); border-radius: 16px; max-width: 1000px; width: 100%; box-shadow: 0 20px 60px rgba(0,0,0,0.5); overflow: hidden;">
                <!-- Header -->
                <div style="background: linear-gradient(135deg, var(--accent), var(--primary)); padding: 2rem; color: white;">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div style="flex: 1;">
                            <h2 style="font-size: 1.75rem; font-weight: 700; margin: 0 0 0.5rem 0; display: flex; align-items: center; gap: 0.75rem;">
                                <i class="fas fa-file-invoice-dollar" style="font-size: 1.5rem;"></i>
                                Detalle del Movimiento
                            </h2>
                            <div style="display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(255,255,255,0.2); padding: 0.5rem 1rem; border-radius: 9999px; font-weight: 600; margin-top: 0.5rem;">
                                <i class="fas fa-${tipoIcon}" style="font-size: 1.125rem;"></i>
                                ${tipoTexto}
                            </div>
                        </div>
                        <button onclick="cerrarPreviewModal()" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; font-size: 1.25rem; display: flex; align-items: center; justify-content: center; transition: all 0.2s;"
                                onmouseover="this.style.background='rgba(255,255,255,0.3)'; this.style.transform='rotate(90deg)'"
                                onmouseout="this.style.background='rgba(255,255,255,0.2)'; this.style.transform='rotate(0deg)'">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>

                <!-- Content -->
                <div style="display: grid; grid-template-columns: ${hasDocument ? '1fr 400px' : '1fr'}; gap: 0;">
                    <!-- Left: Data -->
                    <div style="padding: 2rem; max-height: 70vh; overflow-y: auto;">
                        <!-- Monto destacado -->
                        <div style="background: linear-gradient(135deg, ${tipoColor}15, ${tipoColor}08); border: 2px solid ${tipoColor}; border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem; text-align: center;">
                            <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0 0 0.5rem 0; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Monto</p>
                            <p style="font-size: 3rem; font-weight: 700; color: ${tipoColor}; margin: 0; line-height: 1;">
                                $${parseFloat(movimiento.monto || 0).toLocaleString('es-MX', {minimumFractionDigits: 2, maximumFractionDigits: 2})}
                            </p>
                        </div>

                        <!-- Information Grid -->
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
                            ${createInfoCard('calendar', 'Fecha', movimiento.fecha_movimiento || 'N/A', '#3b82f6')}
                            ${createInfoCard('university', 'Cuenta', movimiento.cuenta_bancaria?.nombre || 'Sin cuenta', '#8b5cf6')}
                            ${createInfoCard('user', 'Beneficiario', movimiento.beneficiario || '-', '#10b981')}
                            ${createInfoCard('id-card', 'Cliente', movimiento.cliente || '-', '#f59e0b')}
                            ${createInfoCard('layer-group', 'Clase', movimiento.clase || '-', '#6366f1')}
                            ${createInfoCard('folder', 'Categoría', movimiento.categoria || '-', '#ec4899')}
                            ${createInfoCard('building', 'Inmueble', movimiento.inmueble || '-', '#14b8a6')}
                            ${createInfoCard('hashtag', 'Referencia', movimiento.referencia || '-', '#64748b')}
                        </div>

                        <!-- Concepto -->
                        <div style="margin-top: 1.5rem; padding: 1.25rem; background: var(--bg-secondary); border-radius: 12px; border-left: 4px solid var(--accent);">
                            <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); margin: 0 0 0.5rem 0; text-transform: uppercase; letter-spacing: 0.5px;">
                                <i class="fas fa-align-left mr-2"></i>Concepto
                            </p>
                            <p style="color: var(--text-primary); margin: 0; line-height: 1.6; font-size: 0.938rem;">
                                ${movimiento.concepto || 'Sin descripción'}
                            </p>
                        </div>

                        <!-- Opciones Especiales -->
                        <div style="margin-top: 1.5rem;">
                            <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); margin: 0 0 0.75rem 0; text-transform: uppercase; letter-spacing: 0.5px;">
                                <i class="fas fa-check-double mr-2"></i>Opciones Especiales
                            </p>
                            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem;">
                                ${createBadge('IVA Desglosado', movimiento.tiene_iva, '#3b82f6')}
                                ${createBadge('WWW', movimiento.www, '#8b5cf6')}
                                ${createBadge('Préstamo Socios', movimiento.prestamo, '#f59e0b')}
                                ${createBadge('Agua', movimiento.agua, '#14b8a6')}
                            </div>
                        </div>

                        <!-- Observaciones si existen -->
                        ${movimiento.observaciones ? `
                        <div style="margin-top: 1.5rem; padding: 1.25rem; background: var(--bg-tertiary); border-radius: 12px;">
                            <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); margin: 0 0 0.5rem 0; text-transform: uppercase; letter-spacing: 0.5px;">
                                <i class="fas fa-comment mr-2"></i>Observaciones
                            </p>
                            <p style="color: var(--text-primary); margin: 0; line-height: 1.6; font-size: 0.875rem; font-style: italic;">
                                ${movimiento.observaciones}
                            </p>
                        </div>
                        ` : ''}
                    </div>

                    <!-- Right: Document Viewer -->
                    ${hasDocument ? `
                    <div style="background: var(--bg-secondary); border-left: 1px solid var(--border-primary); padding: 2rem; display: flex; flex-direction: column; max-height: 70vh;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                            <h3 style="font-size: 1rem; font-weight: 700; color: var(--text-primary); margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-file-alt"></i>
                                Documento
                            </h3>
                            <a href="${documentUrl}" target="_blank" download
                               style="padding: 0.5rem 1rem; background: var(--accent); color: white; border-radius: 6px; text-decoration: none; font-size: 0.875rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.2s;"
                               onmouseover="this.style.background='var(--primary)'; this.style.transform='translateY(-2px)'"
                               onmouseout="this.style.background='var(--accent)'; this.style.transform='translateY(0)'">
                                <i class="fas fa-download"></i>
                                Descargar
                            </a>
                        </div>
                        <div style="flex: 1; background: var(--bg-primary); border-radius: 12px; overflow: hidden; display: flex; align-items: center; justify-content: center; box-shadow: inset 0 2px 8px rgba(0,0,0,0.1);">
                            ${isPdf ? `
                                <iframe src="${documentUrl}" style="width: 100%; height: 100%; border: none;"></iframe>
                            ` : isImage ? `
                                <img src="${documentUrl}" style="max-width: 100%; max-height: 100%; object-fit: contain; border-radius: 8px;" alt="Documento">
                            ` : `
                                <div style="text-align: center; padding: 2rem;">
                                    <i class="fas fa-file-download" style="font-size: 4rem; color: var(--text-muted); opacity: 0.3; margin-bottom: 1rem;"></i>
                                    <p style="color: var(--text-muted); margin: 0; font-size: 0.875rem;">
                                        Documento disponible<br>
                                        <a href="${documentUrl}" target="_blank" style="color: var(--accent); text-decoration: underline; font-weight: 600;">
                                            Abrir en nueva ventana
                                        </a>
                                    </p>
                                </div>
                            `}
                        </div>
                    </div>
                    ` : ''}
                </div>

                <!-- Footer -->
                <div style="background: var(--bg-secondary); padding: 1.5rem 2rem; border-top: 1px solid var(--border-primary); display: flex; justify-content: space-between; align-items: center;">
                    <div style="font-size: 0.75rem; color: var(--text-muted);">
                        <i class="fas fa-clock mr-1"></i>
                        Creado: ${new Date(movimiento.created_at).toLocaleString('es-MX')}
                    </div>
                    <div style="display: flex; gap: 0.75rem;">
                        <button onclick="editarMovimiento(${movimiento.id})" style="padding: 0.625rem 1.25rem; background: var(--accent); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.2s; font-size: 0.875rem;"
                                onmouseover="this.style.background='var(--primary)'; this.style.transform='translateY(-2px)'"
                                onmouseout="this.style.background='var(--accent)'; this.style.transform='translateY(0)'">
                            <i class="fas fa-edit"></i>
                            Editar
                        </button>
                        <button onclick="cerrarPreviewModal()" style="padding: 0.625rem 1.25rem; background: var(--bg-tertiary); color: var(--text-primary); border: 1px solid var(--border-primary); border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-size: 0.875rem;"
                                onmouseover="this.style.background='var(--bg-secondary)'"
                                onmouseout="this.style.background='var(--bg-tertiary)'">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        `;

        document.body.appendChild(modal);

        // Close on background click
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                cerrarPreviewModal();
            }
        });

        // Close on ESC key
        document.addEventListener('keydown', function escHandler(e) {
            if (e.key === 'Escape') {
                cerrarPreviewModal();
                document.removeEventListener('keydown', escHandler);
            }
        });
    }

    function createInfoCard(icon, label, value, color) {
        return `
            <div style="padding: 1rem; background: var(--bg-secondary); border-radius: 10px; border-left: 3px solid ${color};">
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                    <i class="fas fa-${icon}" style="color: ${color}; font-size: 0.875rem;"></i>
                    <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); margin: 0; text-transform: uppercase; letter-spacing: 0.3px;">
                        ${label}
                    </p>
                </div>
                <p style="font-size: 0.938rem; font-weight: 600; color: var(--text-primary); margin: 0; word-break: break-word;">
                    ${value}
                </p>
            </div>
        `;
    }

    function createBadge(label, active, color) {
        return `
            <div style="padding: 0.625rem 1rem; background: ${active ? color + '15' : 'var(--bg-tertiary)'}; border: 1px solid ${active ? color : 'var(--border-primary)'}; border-radius: 8px; display: flex; align-items: center; justify-content: space-between;">
                <span style="font-size: 0.813rem; font-weight: 600; color: var(--text-primary);">${label}</span>
                ${active
                    ? `<i class="fas fa-check-circle" style="color: ${color}; font-size: 1rem;"></i>`
                    : `<i class="fas fa-times-circle" style="color: var(--text-muted); opacity: 0.3; font-size: 1rem;"></i>`
                }
            </div>
        `;
    }

    function cerrarPreviewModal() {
        const modal = document.getElementById('preview-movimiento-modal');
        if (modal) {
            modal.style.opacity = '0';
            modal.style.transition = 'opacity 0.2s ease';
            setTimeout(() => modal.remove(), 200);
        }
    }

    /**
     * Delete single movement with confirmation
     */
    function deleteMovimientoSingle(id, name) {
        confirmDelete({
            id: id,
            type: 'movimiento',
            name: name,
            onConfirm: () => {
                return fetch(`/movimientos/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Movimiento eliminado exitosamente', 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showNotification('Error: ' + (data.message || 'No se pudo eliminar'), 'error');
                    }
                    return data;
                })
                .catch(error => {
                    showNotification('Error al eliminar: ' + error.message, 'error');
                    throw error;
                });
            }
        });
    }

    /**
     * Ver todos los documentos de un movimiento
     */
    function verDocumentos(movimientoId) {
        fetch(`/api/movimientos/${movimientoId}/documentos`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            const modal = document.createElement('div');
            modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 10000;';

            let documentosHTML = '';

            // Documento legacy si existe
            if (data.documento_url) {
                const isUrl = data.documento_url.startsWith('http');
                const url = isUrl ? data.documento_url : '/storage/' + data.documento_url;
                const icono = isUrl ? 'fa-link' : 'fa-file-pdf';

                documentosHTML += `
                    <a href="${url}" target="_blank"
                       style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: var(--bg-secondary); border: 1px solid var(--border-primary); border-radius: 8px; text-decoration: none; color: var(--text-primary); transition: all 0.2s;"
                       onmouseover="this.style.background='var(--bg-tertiary)'; this.style.borderColor='#8b5cf6';"
                       onmouseout="this.style.background='var(--bg-secondary)'; this.style.borderColor='var(--border-primary)';">
                        <i class="fas ${icono}" style="font-size: 1.5rem; color: #f59e0b;"></i>
                        <div style="flex: 1;">
                            <div style="font-weight: 600;">Documento Principal</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">${isUrl ? 'Link externo' : 'Archivo PDF'}</div>
                        </div>
                        <i class="fas fa-external-link-alt" style="color: var(--text-muted);"></i>
                    </a>
                `;
            }

            // Documentos nuevos
            data.documentos.forEach(doc => {
                const url = doc.tipo === 'link' ? doc.url : '/storage/' + doc.ruta;
                const icono = doc.icono || 'fa-file';
                const tipo = doc.tipo === 'link' ? 'Link externo' : doc.tipo_archivo?.toUpperCase() || 'Archivo';

                documentosHTML += `
                    <div style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: var(--bg-secondary); border: 1px solid var(--border-primary); border-radius: 8px;">
                        <i class="${icono}" style="font-size: 1.5rem; color: #8b5cf6;"></i>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; margin-bottom: 0.25rem;">${doc.nombre}</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">${tipo}</div>
                        </div>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="${url}" target="_blank"
                               style="padding: 0.5rem 0.75rem; background: #8b5cf6; color: white; border-radius: 6px; text-decoration: none; transition: all 0.2s;"
                               onmouseover="this.style.background='#7c3aed'"
                               onmouseout="this.style.background='#8b5cf6'">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                            <button onclick="eliminarDocumento(${doc.id}, ${movimientoId})"
                                    style="padding: 0.5rem 0.75rem; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; transition: all 0.2s;"
                                    onmouseover="this.style.background='#dc2626'"
                                    onmouseout="this.style.background='#ef4444'">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
            });

            if (!documentosHTML) {
                documentosHTML = '<p style="text-align: center; color: var(--text-muted); padding: 2rem;">No hay documentos adjuntos</p>';
            }

            modal.innerHTML = `
                <div style="background: var(--bg-primary); border-radius: 12px; padding: 2rem; max-width: 600px; width: 90%; max-height: 80vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.5);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin: 0;">
                            <i class="fas fa-paperclip mr-2" style="color: #f59e0b;"></i>
                            Documentos
                        </h3>
                        <button onclick="this.closest('div[style*=fixed]').remove()"
                                style="padding: 0.5rem 0.75rem; background: transparent; border: none; color: var(--text-muted); cursor: pointer; border-radius: 6px; transition: all 0.2s;"
                                onmouseover="this.style.background='var(--bg-secondary)'"
                                onmouseout="this.style.background='transparent'">
                            <i class="fas fa-times" style="font-size: 1.25rem;"></i>
                        </button>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        ${documentosHTML}
                    </div>
                    <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-primary); display: flex; justify-content: center;">
                        <button onclick="uploadDocumento(${movimientoId}); this.closest('div[style*=fixed]').remove();"
                                style="padding: 0.75rem 1.5rem; background: #8b5cf6; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                                onmouseover="this.style.background='#7c3aed'"
                                onmouseout="this.style.background='#8b5cf6'">
                            <i class="fas fa-plus mr-2"></i>
                            Agregar Documento
                        </button>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al cargar los documentos');
        });
    }

    function eliminarDocumento(documentoId, movimientoId) {
        if (!confirm('¿Estás seguro de eliminar este documento?')) {
            return;
        }

        fetch(`/api/movimientos/documentos/${documentoId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Cerrar modal actual y reabrir para refrescar
                document.querySelector('div[style*="z-index: 10000"]')?.remove();
                verDocumentos(movimientoId);
                // Recargar página para actualizar contador
                setTimeout(() => location.reload(), 1000);
            } else {
                alert('Error al eliminar el documento');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al eliminar el documento');
        });
    }

    /**
     * Upload document for movimiento
     */
    function uploadDocumento(movimientoId) {
        // Create modal
        const modal = document.createElement('div');
        modal.id = 'upload-documento-modal';
        modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 9999;';

        modal.innerHTML = `
            <div style="background: var(--bg-primary); border-radius: 12px; padding: 2rem; max-width: 500px; width: 90%; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 3rem; color: #8b5cf6; margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin: 0 0 0.5rem 0;">
                        Subir Documento
                    </h3>
                    <p style="color: var(--text-muted); margin: 0; font-size: 0.875rem;">
                        Sube un archivo PDF, imagen o documento relacionado
                    </p>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <input type="file" id="documento-file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                           style="width: 100%; padding: 0.75rem; border: 2px dashed var(--border-primary); border-radius: 8px; background: var(--bg-secondary); cursor: pointer;"
                           onchange="handleFileSelect(this)">
                    <p id="file-name" style="margin-top: 0.5rem; color: var(--text-muted); font-size: 0.813rem; text-align: center;"></p>
                </div>

                <div style="display: flex; gap: 0.75rem;">
                    <button onclick="cerrarUploadModal()"
                            style="flex: 1; padding: 0.75rem 1.5rem; background: var(--bg-secondary); color: var(--text-primary); border: 1px solid var(--border-primary); border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                        Cancelar
                    </button>
                    <button id="upload-btn" onclick="subirDocumento(${movimientoId})" disabled
                            style="flex: 1; padding: 0.75rem 1.5rem; background: #8b5cf6; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: not-allowed; opacity: 0.5; transition: all 0.2s;">
                        <i class="fas fa-upload mr-2"></i>
                        Subir
                    </button>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
    }

    function handleFileSelect(input) {
        const fileName = document.getElementById('file-name');
        const uploadBtn = document.getElementById('upload-btn');

        if (input.files && input.files[0]) {
            fileName.textContent = 'Archivo: ' + input.files[0].name;
            uploadBtn.disabled = false;
            uploadBtn.style.cursor = 'pointer';
            uploadBtn.style.opacity = '1';
        } else {
            fileName.textContent = '';
            uploadBtn.disabled = true;
            uploadBtn.style.cursor = 'not-allowed';
            uploadBtn.style.opacity = '0.5';
        }
    }

    function cerrarUploadModal() {
        const modal = document.getElementById('upload-documento-modal');
        if (modal) modal.remove();
    }

    function subirDocumento(movimientoId) {
        const fileInput = document.getElementById('documento-file');
        const file = fileInput.files[0];

        if (!file) {
            alert('Por favor selecciona un archivo');
            return;
        }

        // Show loading
        const uploadBtn = document.getElementById('upload-btn');
        uploadBtn.disabled = true;
        uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Subiendo...';

        const formData = new FormData();
        formData.append('documento', file);

        fetch(`/movimientos/${movimientoId}/upload-documento`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ Documento subido exitosamente');
                cerrarUploadModal();
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'No se pudo subir el documento'));
                uploadBtn.disabled = false;
                uploadBtn.innerHTML = '<i class="fas fa-upload mr-2"></i> Subir';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al subir el documento');
            uploadBtn.disabled = false;
            uploadBtn.innerHTML = '<i class="fas fa-upload mr-2"></i> Subir';
        });
    }

    // ==================== SISTEMA DE TEMAS DE COLORES ====================

    /**
     * Cambiar el tema de colores de la tabla
     */
    function cambiarTemaTabla(tema) {
        const tabla = document.getElementById('tablaMovimientos');
        if (!tabla) return;

        // Remover todas las clases de tema existentes
        tabla.classList.remove('theme-azul', 'theme-verde', 'theme-gris', 'theme-beige', 'theme-morado', 'theme-rosa');

        // Agregar la nueva clase de tema
        tabla.classList.add('theme-' + tema);

        // Actualizar el selector visual
        document.querySelectorAll('.theme-option').forEach(option => {
            option.classList.remove('active');
        });
        document.querySelector('.theme-option.' + tema)?.classList.add('active');

        // Guardar preferencia en localStorage
        localStorage.setItem('tableTheme', tema);
    }

    // Cargar tema guardado al iniciar
    window.addEventListener('DOMContentLoaded', () => {
        const temaGuardado = localStorage.getItem('tableTheme');
        if (temaGuardado) {
            cambiarTemaTabla(temaGuardado);
        }

        // ==================== MAYÚSCULAS AUTOMÁTICAS ====================
        // Aplicar mayúsculas automáticas a todos los inputs de texto y textareas
        const textInputs = document.querySelectorAll('input[type="text"], input[type="search"], textarea');

        textInputs.forEach(input => {
            // Convertir a mayúsculas al escribir
            input.addEventListener('input', function(e) {
                const start = this.selectionStart;
                const end = this.selectionEnd;
                this.value = this.value.toUpperCase();
                this.setSelectionRange(start, end);
            });

            // También convertir el valor inicial
            if (input.value) {
                input.value = input.value.toUpperCase();
            }
        });
    });

    // ========================================
    // SISTEMA AVANZADO DE TABLA
    // ========================================

    // Cargar librerías de jsPDF
    const jsPDFScript = document.createElement('script');
    jsPDFScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js';
    document.head.appendChild(jsPDFScript);

    const autoTableScript = document.createElement('script');
    autoTableScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js';
    document.head.appendChild(autoTableScript);

    // Cargar script de tabla avanzada
    const tableAdvancedScript = document.createElement('script');
    tableAdvancedScript.src = '/js/table-advanced.js';
    tableAdvancedScript.onload = function() {
        // Inicializar tabla avanzada
        window.tableAdvanced = new TableAdvanced('tablaMovimientos', {
            title: 'Auxiliar Bancario - Sistema Principal',
            showFilters: true,
            showColumnToggle: true,
            showExportButtons: true
        });
    };
    document.head.appendChild(tableAdvancedScript);

    // ========================================
    // BOTÓN DE ACCIONES RÁPIDAS
    // ========================================

    function toggleQuickActionsAuxiliar() {
        const menu = document.getElementById('quickActionsMenuAuxiliar');
        if (menu.style.display === 'none' || menu.style.display === '') {
            menu.style.display = 'block';
            // Animación de entrada
            menu.style.opacity = '0';
            menu.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                menu.style.transition = 'all 0.3s ease';
                menu.style.opacity = '1';
                menu.style.transform = 'translateY(0)';
            }, 10);
        } else {
            // Animación de salida
            menu.style.transition = 'all 0.2s ease';
            menu.style.opacity = '0';
            menu.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                menu.style.display = 'none';
            }, 200);
        }
    }

    // Cerrar el menú si se hace clic fuera de él
    document.addEventListener('click', function(event) {
        const menu = document.getElementById('quickActionsMenuAuxiliar');
        const button = document.getElementById('btnQuickActions');

        if (!button.contains(event.target) && !menu.contains(event.target) && menu.style.display === 'block') {
            toggleQuickActionsAuxiliar();
        }
    });
</script>
@endpush
