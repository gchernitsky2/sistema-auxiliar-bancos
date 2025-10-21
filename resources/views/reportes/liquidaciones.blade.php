@extends('layouts.app-gray')

@section('title', 'Reporte de Liquidaciones')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/report-actions-menu.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/report-actions-menu.js') }}"></script>
@endpush

@section('content')
<style>
    .card-modern {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 1.5rem;
        margin-bottom: 1rem;
    }

    .table-container {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
    }

    thead {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        position: sticky;
        top: 0;
        z-index: 10;
    }

    th {
        padding: 0.5rem;
        text-align: left;
        font-weight: 600;
        color: #1e293b;
        border-bottom: 2px solid #cbd5e1;
        font-size: 0.75rem;
    }

    td {
        padding: 0.5rem;
        border-bottom: 1px solid #e2e8f0;
        font-size: 0.813rem;
    }

    tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Filas de totales */
    .fila-totales {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0) !important;
        font-weight: 700 !important;
        border-top: 2px solid #cbd5e1;
        border-bottom: 2px solid #cbd5e1;
    }

    .fila-totales td {
        padding: 0.75rem 0.5rem !important;
        font-size: 0.875rem !important;
    }

    /* Colores alternados para filas */
    .color-scheme-blue tbody tr:nth-child(even):not(.fila-totales) {
        background-color: #eff6ff;
    }
    .color-scheme-blue tbody tr:nth-child(odd):not(.fila-totales) {
        background-color: #dbeafe;
    }

    .color-scheme-green tbody tr:nth-child(even):not(.fila-totales) {
        background-color: #f0fdf4;
    }
    .color-scheme-green tbody tr:nth-child(odd):not(.fila-totales) {
        background-color: #dcfce7;
    }

    .color-scheme-gray tbody tr:nth-child(even):not(.fila-totales) {
        background-color: #f8fafc;
    }
    .color-scheme-gray tbody tr:nth-child(odd):not(.fila-totales) {
        background-color: #f1f5f9;
    }

    .color-scheme-orange tbody tr:nth-child(even):not(.fila-totales) {
        background-color: #fff7ed;
    }
    .color-scheme-orange tbody tr:nth-child(odd):not(.fila-totales) {
        background-color: #ffedd5;
    }

    .color-scheme-purple tbody tr:nth-child(even):not(.fila-totales) {
        background-color: #faf5ff;
    }
    .color-scheme-purple tbody tr:nth-child(odd):not(.fila-totales) {
        background-color: #f3e8ff;
    }

    .color-scheme-pink tbody tr:nth-child(even):not(.fila-totales) {
        background-color: #fdf2f8;
    }
    .color-scheme-pink tbody tr:nth-child(odd):not(.fila-totales) {
        background-color: #fce7f3;
    }

    .badge {
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-block;
    }

    .badge-ingreso {
        background: #dcfce7;
        color: #166534;
    }

    .badge-egreso {
        background: #fee2e2;
        color: #991b1b;
    }

    .stat-card-compact {
        background: white;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border-left: 3px solid;
    }

    .stat-value-compact {
        font-size: 2.25rem;
        font-weight: 700;
        margin: 0;
    }

    .stat-label-compact {
        font-size: 0.75rem;
        color: #64748b;
        margin: 0;
        font-weight: 500;
    }

    .multiselect-container {
        position: relative;
    }

    .multiselect-button {
        width: 100%;
        padding: 0.25rem 0.5rem;
        font-size: 0.7rem;
        border: 1px solid var(--border-primary);
        border-radius: 4px;
        background: var(--bg-primary);
        color: var(--text-primary);
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .multiselect-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        max-height: 200px;
        overflow-y: auto;
        background: var(--bg-primary);
        border: 1px solid var(--border-primary);
        border-radius: 4px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 1000;
        display: none;
    }

    .multiselect-option {
        padding: 0.5rem;
        cursor: pointer;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .multiselect-option:hover {
        background: rgba(59, 130, 246, 0.1);
    }

    .multiselect-option input[type="checkbox"] {
        width: 14px;
        height: 14px;
    }

    /* Sistema de Resize de Columnas */
    th {
        position: relative;
        user-select: none;
    }

    .resize-handle {
        position: absolute;
        top: 0;
        right: 0;
        width: 5px;
        height: 100%;
        cursor: col-resize;
        background: transparent;
        z-index: 1;
    }

    .resize-handle:hover {
        background: rgba(59, 130, 246, 0.3);
    }

    .resizing {
        background: rgba(59, 130, 246, 0.1) !important;
    }

    /* Opciones de ajuste de texto */
    .text-wrap {
        white-space: normal !important;
        word-wrap: break-word;
    }

    .text-shrink {
        white-space: nowrap !important;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 0.7rem !important;
    }

    .control-btn {
        padding: 0.375rem 0.75rem;
        font-size: 0.75rem;
        border: 1px solid #cbd5e1;
        background: white;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .control-btn:hover {
        background: #f8fafc;
        border-color: #3b82f6;
    }

    .control-btn.active {
        background: #3b82f6;
        color: white;
        border-color: #3b82f6;
    }

    /* Context Menu */
    .context-menu {
        position: fixed;
        background: white;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        display: none;
        min-width: 200px;
        overflow: hidden;
    }

    .context-menu-item {
        padding: 0.75rem 1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.875rem;
        color: #1e293b;
        transition: all 0.15s;
        border-bottom: 1px solid #f1f5f9;
    }

    .context-menu-item:last-child {
        border-bottom: none;
    }

    .context-menu-item:hover {
        background: #f8fafc;
        color: #3b82f6;
    }

    .context-menu-item i {
        width: 16px;
        text-align: center;
        color: #64748b;
    }

    .context-menu-item:hover i {
        color: #3b82f6;
    }
</style>

<div style="padding: 2rem;">
    <div class="header-section" style="margin-bottom: 1rem; padding-bottom: 0.75rem;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div>
                <h1 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin: 0;">
                    <i class="fas fa-file-invoice-dollar"></i> Reporte de Liquidaciones
                </h1>
                <p style="color: #64748b; margin-top: 0.5rem; font-size: 0.875rem;">Auxiliar bancario excluyendo préstamos a socios, traspasos entre cuentas propias, y WWW (excepto comisiones)</p>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div style="display: flex; gap: 1rem; margin-bottom: 1rem; flex-wrap: wrap;">
        <!-- Filtro de Mes -->
        <div style="background: white; border-radius: 8px; padding: 0.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); min-width: 200px;">
            <label style="font-size: 0.75rem; color: #64748b; font-weight: 500; display: block; margin-bottom: 0.5rem;">
                <i class="fas fa-calendar-alt mr-1"></i> Mes
            </label>
            <select id="filtroMes" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 6px; font-size: 0.875rem;" onchange="cargarLiquidaciones()">
                <option value="">Todos</option>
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

        <!-- Selector de Colores GLOBAL -->
        <div class="color-scheme-selector" style="background: white; border-radius: 8px; padding: 0.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); min-width: 200px;">
            <label style="font-size: 0.75rem; color: #64748b; font-weight: 500; display: block; margin-bottom: 0.5rem;">
                <i class="fas fa-palette mr-1"></i> Colores de Filas
            </label>
            <select class="color-scheme-select" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 6px; font-size: 0.875rem; cursor: pointer;">
                <option value="blue">Azul</option>
                <option value="green">Verde</option>
                <option value="purple">Púrpura</option>
                <option value="orange">Naranja</option>
                <option value="red">Rojo</option>
                <option value="gray">Gris</option>
            </select>
        </div>
    </div>

    <!-- Estadísticas Compactas -->
    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
        <!-- Total Ingresos -->
        <div class="stat-card-compact" style="border-left-color: #10b981;">
            <p class="stat-label-compact">Total Ingresos</p>
            <p class="stat-value-compact" style="color: #059669;" id="totalIngresos">$0.00</p>
        </div>

        <!-- Total Egresos -->
        <div class="stat-card-compact" style="border-left-color: #ef4444;">
            <p class="stat-label-compact">Total Egresos</p>
            <p class="stat-value-compact" style="color: #dc2626;" id="totalEgresos">$0.00</p>
        </div>

        <!-- Liquidación Mensual -->
        <div class="stat-card-compact" style="border-left-color: #3b82f6;">
            <p class="stat-label-compact">Liquidación Mensual</p>
            <p class="stat-value-compact" style="color: #1d4ed8;" id="liquidacionMensual">$0.00</p>
        </div>

        <!-- Total Movimientos -->
        <div class="stat-card-compact" style="border-left-color: #8b5cf6;">
            <p class="stat-label-compact">Movimientos</p>
            <p class="stat-value-compact" style="color: #7c3aed;" id="totalMovimientos">0</p>
        </div>
    </div>

    <!-- Controles de Tabla -->
    <div class="card-modern" style="padding: 1rem;">
        <!-- Visibilidad de Columnas -->
        <h3 style="margin: 0 0 0.75rem 0; font-weight: 600; font-size: 0.875rem;">
            <i class="fas fa-eye"></i> Mostrar/Ocultar Columnas
        </h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 0.5rem; margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; cursor: pointer; padding: 0.375rem 0.5rem; border-radius: 4px; background: rgba(59, 130, 246, 0.05); font-size: 0.813rem;">
                <input type="checkbox" id="toggle_tipo" checked style="margin-right: 0.5rem; width: 14px; height: 14px;" onchange="toggleColumn('tipo')">
                <span>Tipo</span>
            </label>
            <label style="display: flex; align-items: center; cursor: pointer; padding: 0.375rem 0.5rem; border-radius: 4px; background: rgba(59, 130, 246, 0.05); font-size: 0.813rem;">
                <input type="checkbox" id="toggle_cuenta" checked style="margin-right: 0.5rem; width: 14px; height: 14px;" onchange="toggleColumn('cuenta')">
                <span>Cuenta</span>
            </label>
            <label style="display: flex; align-items: center; cursor: pointer; padding: 0.375rem 0.5rem; border-radius: 4px; background: rgba(59, 130, 246, 0.05); font-size: 0.813rem;">
                <input type="checkbox" id="toggle_clase" checked style="margin-right: 0.5rem; width: 14px; height: 14px;" onchange="toggleColumn('clase')">
                <span>Clase</span>
            </label>
            <label style="display: flex; align-items: center; cursor: pointer; padding: 0.375rem 0.5rem; border-radius: 4px; background: rgba(59, 130, 246, 0.05); font-size: 0.813rem;">
                <input type="checkbox" id="toggle_categoria" checked style="margin-right: 0.5rem; width: 14px; height: 14px;" onchange="toggleColumn('categoria')">
                <span>Categoría</span>
            </label>
            <label style="display: flex; align-items: center; cursor: pointer; padding: 0.375rem 0.5rem; border-radius: 4px; background: rgba(59, 130, 246, 0.05); font-size: 0.813rem;">
                <input type="checkbox" id="toggle_metodo_pago" checked style="margin-right: 0.5rem; width: 14px; height: 14px;" onchange="toggleColumn('metodo_pago')">
                <span>Método Pago</span>
            </label>
            <label style="display: flex; align-items: center; cursor: pointer; padding: 0.375rem 0.5rem; border-radius: 4px; background: rgba(59, 130, 246, 0.05); font-size: 0.813rem;">
                <input type="checkbox" id="toggle_cliente" checked style="margin-right: 0.5rem; width: 14px; height: 14px;" onchange="toggleColumn('cliente')">
                <span>Cliente</span>
            </label>
            <label style="display: flex; align-items: center; cursor: pointer; padding: 0.375rem 0.5rem; border-radius: 4px; background: rgba(59, 130, 246, 0.05); font-size: 0.813rem;">
                <input type="checkbox" id="toggle_inmueble" checked style="margin-right: 0.5rem; width: 14px; height: 14px;" onchange="toggleColumn('inmueble')">
                <span>Inmueble</span>
            </label>
            <label style="display: flex; align-items: center; cursor: pointer; padding: 0.375rem 0.5rem; border-radius: 4px; background: rgba(59, 130, 246, 0.05); font-size: 0.813rem;">
                <input type="checkbox" id="toggle_acciones" checked style="margin-right: 0.5rem; width: 14px; height: 14px;" onchange="toggleColumn('acciones')">
                <span>Acciones</span>
            </label>
        </div>

        <!-- Controles de Ancho de Columnas -->
        <h3 style="margin: 0 0 0.75rem 0; font-weight: 600; font-size: 0.875rem;">
            <i class="fas fa-arrows-alt-h"></i> Ajuste de Ancho de Columnas
        </h3>
        <div style="display: flex; gap: 0.5rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
            <button class="control-btn" onclick="ajustarColumnasAutomaticamente()" title="Ajustar automáticamente al contenido">
                <i class="fas fa-compress-alt"></i> Ajuste Automático
            </button>
            <button class="control-btn" onclick="resetearAnchoColumnas()" title="Restaurar anchos predeterminados">
                <i class="fas fa-undo"></i> Restaurar Anchos
            </button>
            <span style="font-size: 0.75rem; color: #64748b; display: flex; align-items: center;">
                <i class="fas fa-info-circle" style="margin-right: 0.375rem;"></i>
                Arrastra el borde derecho de las columnas para ajustar manualmente
            </span>
        </div>

        <!-- Controles de Ajuste de Texto -->
        <h3 style="margin: 0 0 0.75rem 0; font-weight: 600; font-size: 0.875rem;">
            <i class="fas fa-text-width"></i> Ajuste de Texto
        </h3>
        <div style="display: flex; gap: 0.5rem;">
            <button class="control-btn active" id="btnTextNormal" onclick="setTextMode('normal')">
                <i class="fas fa-font"></i> Normal
            </button>
            <button class="control-btn" id="btnTextWrap" onclick="setTextMode('wrap')">
                <i class="fas fa-align-left"></i> Múltiples Líneas
            </button>
            <button class="control-btn" id="btnTextShrink" onclick="setTextMode('shrink')">
                <i class="fas fa-compress"></i> Encoger Texto
            </button>
        </div>
    </div>

    <!-- Context Menu -->
    <div id="contextMenu" class="context-menu">
        <div class="context-menu-item" onclick="irAMovimientoOriginal()">
            <i class="fas fa-external-link-alt"></i>
            <span>Ir al movimiento original</span>
        </div>
        <div class="context-menu-item" onclick="editarMovimientoDirecto()">
            <i class="fas fa-edit"></i>
            <span>Editar movimiento</span>
        </div>
    </div>

    <!-- Tabla de liquidaciones -->
    <div class="card-modern">
        <div class="table-container">
            <table id="tablaLiquidaciones">
                <thead>
                    <tr>
                        <th style="width: 80px; text-align: center;">
                            <div>Fecha</div>
                            <input type="date" id="filter-fecha" style="width: 100%; padding: 0.25rem; font-size: 0.7rem; margin-top: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px;" onchange="filterByColumn()">
                        </th>
                        <th class="columna-tipo" style="width: 100px; text-align: center;">
                            <div>Tipo</div>
                            <div class="multiselect-container" data-column="tipo"></div>
                        </th>
                        <th class="columna-cuenta" style="text-align: center;">
                            <div>Cuenta</div>
                            <div class="multiselect-container" data-column="cuenta"></div>
                        </th>
                        <th style="text-align: left;">
                            <div>Beneficiario</div>
                            <div class="multiselect-container" data-column="beneficiario"></div>
                        </th>
                        <th class="columna-cliente" style="text-align: center;">
                            <div>Cliente</div>
                            <div class="multiselect-container" data-column="cliente"></div>
                        </th>
                        <th class="columna-inmueble" style="text-align: center;">
                            <div>Inmueble</div>
                            <div class="multiselect-container" data-column="inmueble"></div>
                        </th>
                        <th style="text-align: left;">
                            <div>Concepto</div>
                            <div class="multiselect-container" data-column="concepto"></div>
                        </th>
                        <th class="columna-clase" style="text-align: center;">
                            <div>Clase</div>
                            <div class="multiselect-container" data-column="clase"></div>
                        </th>
                        <th class="columna-categoria" style="text-align: center;">
                            <div>Categoría</div>
                            <div class="multiselect-container" data-column="categoria"></div>
                        </th>
                        <th class="columna-metodo_pago" style="text-align: center;">
                            <div>Método Pago</div>
                            <div class="multiselect-container" data-column="metodo_pago"></div>
                        </th>
                        <th style="text-align: right; width: 100px; background: rgba(34, 197, 94, 0.05);">
                            <div>Ingresos</div>
                        </th>
                        <th style="text-align: right; width: 100px; background: rgba(239, 68, 68, 0.05);">
                            <div>Egresos</div>
                        </th>
                        <th style="text-align: right; width: 100px; background: rgba(59, 130, 246, 0.05);">
                            <div>Flujo</div>
                        </th>
                        <th class="columna-acciones" style="text-align: center; width: 100px;">
                            <div>Acciones</div>
                        </th>
                    </tr>
                </thead>
                <tbody id="cuerpoTabla">
                    <tr>
                        <td colspan="14" style="text-align: center; padding: 2rem; color: #64748b;">
                            <i class="fas fa-spinner fa-spin"></i> Cargando...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let todosMovimientos = [];
let selectedFilters = {
    tipo: new Set(),
    cuenta: new Set(),
    beneficiario: new Set(),
    cliente: new Set(),
    inmueble: new Set(),
    concepto: new Set(),
    clase: new Set(),
    categoria: new Set(),
    metodo_pago: new Set()
};

function formatoContable(numero) {
    const num = parseFloat(numero);
    if (isNaN(num)) return '0.00';
    return num.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

async function cargarLiquidaciones() {
    try {
        const mes = document.getElementById('filtroMes').value;

        const params = new URLSearchParams();
        if (mes) {
            // Si hay mes seleccionado, calcular rango de fechas
            const currentYear = new Date().getFullYear();
            const fechaInicio = `${currentYear}-${mes.padStart(2, '0')}-01`;
            const lastDay = new Date(currentYear, mes, 0).getDate();
            const fechaFin = `${currentYear}-${mes.padStart(2, '0')}-${lastDay}`;
            params.append('fecha_inicio', fechaInicio);
            params.append('fecha_fin', fechaFin);
        }

        const response = await fetch(`/reportes/liquidaciones/obtener?${params}`);
        const data = await response.json();

        if (!data.success) {
            alert('Error al cargar liquidaciones: ' + data.message);
            return;
        }

        todosMovimientos = data.movimientos;
        initializeMultiselects();
        renderizarTabla();
        actualizarEstadisticas(data.totales);

    } catch (error) {
        console.error('Error:', error);
        alert('Error al cargar las liquidaciones');
    }
}

function renderizarTabla() {
    const tbody = document.getElementById('cuerpoTabla');

    if (todosMovimientos.length === 0) {
        tbody.innerHTML = '<tr><td colspan="14" style="text-align: center; padding: 2rem; color: #64748b;">No hay movimientos para liquidaciones</td></tr>';
        return;
    }

    // Filtrar movimientos
    const movimientosFiltrados = todosMovimientos.filter(mov => {
        // Aplicar filtros de multiselect
        if (selectedFilters.tipo.size > 0 && !selectedFilters.tipo.has(mov.tipo_display)) return false;
        if (selectedFilters.cuenta.size > 0 && !selectedFilters.cuenta.has(mov.cuenta_bancaria?.nombre_cuenta || '-')) return false;
        if (selectedFilters.beneficiario.size > 0 && !selectedFilters.beneficiario.has(mov.beneficiario || '-')) return false;
        if (selectedFilters.cliente.size > 0 && !selectedFilters.cliente.has(mov.cliente || '-')) return false;
        if (selectedFilters.inmueble.size > 0 && !selectedFilters.inmueble.has(mov.inmueble || '-')) return false;
        if (selectedFilters.concepto.size > 0 && !selectedFilters.concepto.has(mov.concepto || '-')) return false;
        if (selectedFilters.clase.size > 0 && !selectedFilters.clase.has(mov.clase || '-')) return false;
        if (selectedFilters.categoria.size > 0 && !selectedFilters.categoria.has(mov.categoria || '-')) return false;
        if (selectedFilters.metodo_pago.size > 0 && !selectedFilters.metodo_pago.has(mov.metodo_pago || '-')) return false;

        return true;
    });

    // Calcular totales
    let totalIngresos = 0;
    let totalEgresos = 0;
    let flujoAcumulado = 0;

    // Fila de totales superior
    const filaTotalSuperior = `
        <tr class="fila-totales">
            <td colspan="10" style="text-align: right; text-transform: uppercase; letter-spacing: 0.5px;">
                <i class="fas fa-calculator"></i> TOTALES:
            </td>
            <td id="totalIngresosTop" style="text-align: right; color: #10b981;">-</td>
            <td id="totalEgresosTop" style="text-align: right; color: #ef4444;">-</td>
            <td id="flujoFinalTop" style="text-align: right; color: #3b82f6;">-</td>
            <td class="columna-acciones"></td>
        </tr>
    `;

    // Generar filas de datos
    const filasHTML = movimientosFiltrados.map(mov => {
        const fecha = new Date(mov.fecha_movimiento).toLocaleDateString('es-MX', { day: '2-digit', month: '2-digit', year: 'numeric' });
        const tipoClass = mov.tipo_display === 'ingreso' ? 'badge-ingreso' : 'badge-egreso';
        const tipoIcon = mov.tipo_display === 'ingreso' ? '↓' : '↑';

        const monto = parseFloat(mov.monto) || 0;
        const montoIngreso = mov.tipo_display === 'ingreso' ? monto : 0;
        const montoEgreso = mov.tipo_display === 'egreso' ? monto : 0;

        // Acumular totales
        totalIngresos += montoIngreso;
        totalEgresos += montoEgreso;
        flujoAcumulado += (montoIngreso - montoEgreso);

        return `
        <tr data-movimiento-id="${mov.id}" style="cursor: context-menu;">
            <td style="white-space: nowrap; text-align: center;">${fecha}</td>
            <td class="columna-tipo" style="text-align: center;">
                <span class="badge ${tipoClass}">${tipoIcon} ${mov.tipo_display || '-'}</span>
            </td>
            <td class="columna-cuenta" style="font-weight: 600; font-size: 0.75rem; text-align: center;">${mov.cuenta_bancaria ? mov.cuenta_bancaria.nombre_cuenta : '-'}</td>
            <td style="text-align: left;">${mov.beneficiario || '-'}</td>
            <td class="columna-cliente" style="font-weight: 500; text-align: center;">${mov.cliente || '-'}</td>
            <td class="columna-inmueble" style="font-size: 0.75rem; text-align: center;">${mov.inmueble || '-'}</td>
            <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; text-align: left;">${mov.concepto || '-'}</td>
            <td class="columna-clase" style="text-transform: uppercase; font-size: 0.75rem; text-align: center;">${mov.clase || '-'}</td>
            <td class="columna-categoria" style="text-transform: uppercase; font-size: 0.75rem; text-align: center;">${mov.categoria || '-'}</td>
            <td class="columna-metodo_pago" style="font-size: 0.75rem; text-align: center;">${mov.metodo_pago || '-'}</td>
            <td style="text-align: right; font-weight: 700; color: #10b981;">
                ${montoIngreso > 0 ? '$' + formatoContable(montoIngreso) : '-'}
            </td>
            <td style="text-align: right; font-weight: 700; color: #ef4444;">
                ${montoEgreso > 0 ? '$' + formatoContable(montoEgreso) : '-'}
            </td>
            <td style="text-align: right; font-weight: 700; color: ${flujoAcumulado >= 0 ? '#3b82f6' : '#ef4444'};">
                $${formatoContable(flujoAcumulado)}
            </td>
            <td class="columna-acciones" style="text-align: center;">
                <button onclick="verDetalle(${mov.id})" style="padding: 0.25rem 0.5rem; font-size: 0.75rem; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer;" title="Ver detalle">
                    <i class="fas fa-eye"></i>
                </button>
            </td>
        </tr>
        `;
    }).join('');

    // Fila de totales inferior
    const filaTotalInferior = `
        <tr class="fila-totales">
            <td colspan="10" style="text-align: right; text-transform: uppercase; letter-spacing: 0.5px;">
                <i class="fas fa-calculator"></i> TOTALES:
            </td>
            <td style="text-align: right; color: #10b981;">$${formatoContable(totalIngresos)}</td>
            <td style="text-align: right; color: #ef4444;">$${formatoContable(totalEgresos)}</td>
            <td style="text-align: right; color: ${flujoAcumulado >= 0 ? '#3b82f6' : '#ef4444'};">$${formatoContable(flujoAcumulado)}</td>
            <td class="columna-acciones"></td>
        </tr>
    `;

    // Ensamblar tabla
    tbody.innerHTML = filaTotalSuperior + filasHTML + filaTotalInferior;

    // Actualizar totales superiores
    document.getElementById('totalIngresosTop').textContent = '$' + formatoContable(totalIngresos);
    document.getElementById('totalEgresosTop').textContent = '$' + formatoContable(totalEgresos);
    document.getElementById('flujoFinalTop').textContent = '$' + formatoContable(flujoAcumulado);
    document.getElementById('flujoFinalTop').style.color = flujoAcumulado >= 0 ? '#3b82f6' : '#ef4444';
}

function actualizarEstadisticas(totales) {
    document.getElementById('totalIngresos').textContent = '$' + formatoContable(totales.ingresos);
    document.getElementById('totalEgresos').textContent = '$' + formatoContable(totales.egresos);
    document.getElementById('liquidacionMensual').textContent = '$' + formatoContable(totales.balance);
    document.getElementById('totalMovimientos').textContent = totales.cantidad;
}

function toggleColumn(columnName) {
    const checkbox = document.getElementById('toggle_' + columnName);
    const isVisible = checkbox.checked;
    const columns = document.querySelectorAll('.columna-' + columnName);

    columns.forEach(col => {
        col.style.display = isVisible ? '' : 'none';
    });
}

function exportarReporte() {
    alert('Función de exportación en desarrollo.\n\nPróximamente podrás exportar este reporte a PDF y Excel.');
}

// Inicializar multiselects
function initializeMultiselects() {
    const columns = ['tipo', 'cuenta', 'beneficiario', 'cliente', 'inmueble', 'concepto', 'clase', 'categoria', 'metodo_pago'];

    columns.forEach(columnName => {
        const container = document.querySelector(`.multiselect-container[data-column="${columnName}"]`);
        if (!container) return;

        // Obtener valores únicos
        const valores = new Set();
        todosMovimientos.forEach(mov => {
            let valor;
            if (columnName === 'cuenta') {
                valor = mov.cuenta_bancaria?.nombre_cuenta || '-';
            } else if (columnName === 'tipo') {
                valor = mov.tipo_display || '-';
            } else {
                valor = mov[columnName] || '-';
            }
            valores.add(valor);
        });

        createMultiselect(container, columnName, Array.from(valores).sort());
    });
}

function verDetalle(movimientoId) {
    window.location.href = `/movimientos/${movimientoId}`;
}

function createMultiselect(container, columnName, values) {
    container.innerHTML = '';

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'multiselect-button';
    button.innerHTML = `
        <span class="multiselect-text">Todos</span>
        <i class="fas fa-chevron-down" style="font-size: 0.65rem;"></i>
    `;

    const dropdown = document.createElement('div');
    dropdown.className = 'multiselect-dropdown';

    values.forEach(value => {
        const option = document.createElement('div');
        option.className = 'multiselect-option';

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.value = value;
        checkbox.onchange = () => {
            if (checkbox.checked) {
                selectedFilters[columnName].add(value);
            } else {
                selectedFilters[columnName].delete(value);
            }
            updateMultiselectText(button, selectedFilters[columnName]);
            renderizarTabla();
        };

        const label = document.createElement('span');
        label.textContent = value;

        option.appendChild(checkbox);
        option.appendChild(label);
        dropdown.appendChild(option);
    });

    button.onclick = (e) => {
        e.stopPropagation();
        // Cerrar otros dropdowns
        document.querySelectorAll('.multiselect-dropdown').forEach(d => {
            if (d !== dropdown) d.style.display = 'none';
        });
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    };

    container.appendChild(button);
    container.appendChild(dropdown);
}

function updateMultiselectText(button, selectedSet) {
    const textSpan = button.querySelector('.multiselect-text');
    if (selectedSet.size === 0) {
        textSpan.textContent = 'Todos';
    } else if (selectedSet.size === 1) {
        textSpan.textContent = Array.from(selectedSet)[0];
    } else {
        textSpan.textContent = `${selectedSet.size} seleccionados`;
    }
}

// Cerrar dropdowns al hacer clic fuera
document.addEventListener('click', () => {
    document.querySelectorAll('.multiselect-dropdown').forEach(d => {
        d.style.display = 'none';
    });
});

// ============ Sistema de Resize de Columnas ============
let resizeData = {
    isResizing: false,
    currentTh: null,
    startX: 0,
    startWidth: 0
};

function initColumnResize() {
    const table = document.getElementById('tablaLiquidaciones');
    if (!table) return;

    const ths = table.querySelectorAll('th');
    ths.forEach(th => {
        // Crear handle de resize si no existe
        if (!th.querySelector('.resize-handle')) {
            const resizeHandle = document.createElement('div');
            resizeHandle.className = 'resize-handle';
            th.appendChild(resizeHandle);

            resizeHandle.addEventListener('mousedown', (e) => {
                e.preventDefault();
                resizeData.isResizing = true;
                resizeData.currentTh = th;
                resizeData.startX = e.pageX;
                resizeData.startWidth = th.offsetWidth;
                th.classList.add('resizing');
                document.body.style.cursor = 'col-resize';
            });
        }
    });
}

document.addEventListener('mousemove', (e) => {
    if (!resizeData.isResizing) return;

    const diff = e.pageX - resizeData.startX;
    const newWidth = resizeData.startWidth + diff;

    if (newWidth > 50) { // Ancho mínimo de 50px
        resizeData.currentTh.style.width = newWidth + 'px';
        resizeData.currentTh.style.minWidth = newWidth + 'px';
    }
});

document.addEventListener('mouseup', () => {
    if (resizeData.isResizing) {
        resizeData.isResizing = false;
        if (resizeData.currentTh) {
            resizeData.currentTh.classList.remove('resizing');
        }
        resizeData.currentTh = null;
        document.body.style.cursor = '';
    }
});

function ajustarColumnasAutomaticamente() {
    const table = document.getElementById('tablaLiquidaciones');
    if (!table) return;

    // Remover estilos de ancho fijo
    const ths = table.querySelectorAll('th');
    const tds = table.querySelectorAll('td');

    [...ths, ...tds].forEach(cell => {
        cell.style.width = 'auto';
        cell.style.minWidth = 'auto';
    });

    // Calcular ancho óptimo basado en contenido
    ths.forEach((th, index) => {
        let maxWidth = 0;

        // Obtener ancho del header
        const headerWidth = th.scrollWidth;
        maxWidth = Math.max(maxWidth, headerWidth);

        // Obtener ancho del contenido de las celdas
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const cell = row.cells[index];
            if (cell) {
                const cellWidth = cell.scrollWidth;
                maxWidth = Math.max(maxWidth, cellWidth);
            }
        });

        // Aplicar ancho con padding adicional
        const finalWidth = Math.min(maxWidth + 20, 400); // Máximo 400px
        th.style.width = finalWidth + 'px';
        th.style.minWidth = finalWidth + 'px';
    });
}

function resetearAnchoColumnas() {
    const table = document.getElementById('tablaLiquidaciones');
    if (!table) return;

    const ths = table.querySelectorAll('th');
    const tds = table.querySelectorAll('td');

    [...ths, ...tds].forEach(cell => {
        cell.style.width = '';
        cell.style.minWidth = '';
    });
}

// ============ Sistema de Ajuste de Texto ============
let currentTextMode = 'normal';

function setTextMode(mode) {
    const table = document.getElementById('tablaLiquidaciones');
    if (!table) return;

    const cells = table.querySelectorAll('td');

    // Remover clases anteriores
    cells.forEach(cell => {
        cell.classList.remove('text-wrap', 'text-shrink');
    });

    // Aplicar nueva clase según el modo
    if (mode === 'wrap') {
        cells.forEach(cell => cell.classList.add('text-wrap'));
    } else if (mode === 'shrink') {
        cells.forEach(cell => cell.classList.add('text-shrink'));
    }

    // Actualizar botones activos
    document.querySelectorAll('.control-btn').forEach(btn => {
        if (btn.id && btn.id.startsWith('btnText')) {
            btn.classList.remove('active');
        }
    });

    const activeBtn = document.getElementById(`btnText${mode.charAt(0).toUpperCase() + mode.slice(1)}`);
    if (activeBtn) {
        activeBtn.classList.add('active');
    }

    currentTextMode = mode;
}

// ============ Sistema de Context Menu ============
let selectedMovimientoId = null;

// Mostrar context menu en right-click
document.addEventListener('contextmenu', (e) => {
    const row = e.target.closest('tr[data-movimiento-id]');
    if (row) {
        e.preventDefault();
        const movimientoId = row.getAttribute('data-movimiento-id');
        selectedMovimientoId = movimientoId;

        const contextMenu = document.getElementById('contextMenu');
        contextMenu.style.display = 'block';
        contextMenu.style.left = e.pageX + 'px';
        contextMenu.style.top = e.pageY + 'px';
    }
});

// Ocultar context menu al hacer clic en cualquier parte
document.addEventListener('click', () => {
    const contextMenu = document.getElementById('contextMenu');
    contextMenu.style.display = 'none';
});

// Prevenir que el context menu se cierre al hacer clic en él
document.getElementById('contextMenu')?.addEventListener('click', (e) => {
    e.stopPropagation();
});

function irAMovimientoOriginal() {
    if (selectedMovimientoId) {
        // Navegar al auxiliar bancario con el movimiento resaltado
        window.location.href = `/auxiliar?movimiento=${selectedMovimientoId}`;
    }
    document.getElementById('contextMenu').style.display = 'none';
}

function editarMovimientoDirecto() {
    if (selectedMovimientoId) {
        // Navegar directamente a la página de edición del movimiento
        window.location.href = `/movimientos/${selectedMovimientoId}/edit`;
    }
    document.getElementById('contextMenu').style.display = 'none';
}

// Cargar al inicio
window.addEventListener('DOMContentLoaded', () => {
    // Seleccionar mes actual por defecto
    const mesActual = new Date().getMonth() + 1;
    document.getElementById('filtroMes').value = mesActual.toString();

    cargarLiquidaciones();

    // Inicializar resize de columnas
    setTimeout(() => {
        initColumnResize();
    }, 500);

    // Inicializar report actions menu
    window.reportMenu = initReportActionsMenu({
        position: 'top-left',
        includeExportOptions: true,
        includeShareOptions: true,
        customActions: [
            {
                label: 'Configuración',
                icon: 'fas fa-cog',
                onclick: 'window.location.href="/configuracion"'
            }
        ]
    });
});
</script>

@endsection
