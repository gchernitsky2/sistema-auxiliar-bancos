@extends('layouts.app-gray')

@section('title', 'Reporte de Honorarios por Administración')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/table-resize.css') }}">
<link rel="stylesheet" href="{{ asset('css/floating-modal.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/table-resize.js') }}"></script>
<script src="{{ asset('js/floating-modal.js') }}"></script>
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

    .filters-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .filter-input {
        padding: 0.5rem;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 0.9rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        border: none;
        padding: 0.6rem 1.2rem;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
    }

    .table-container {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }

    thead {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        position: sticky;
        top: 0;
    }

    th {
        padding: 1rem;
        text-align: left;
        font-weight: 700;
        color: #1e293b;
        border-bottom: 2px solid #cbd5e1;
    }

    td {
        padding: 0.75rem 1rem;
        border-bottom: 1px solid #e2e8f0;
    }

    tbody tr:hover {
        background-color: #f8fafc;
    }

    .badge {
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-pendiente {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-cobrado {
        background: #dcfce7;
        color: #166534;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .stat-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        padding: 1.5rem 1rem;
        border-radius: 12px;
        color: white;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .stat-value {
        font-size: 2.25rem;
        font-weight: 700;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.85rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .chart-container {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 1rem;
    }

    .progress-bar {
        background: #e2e8f0;
        height: 20px;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 0.5rem;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #8b5cf6, #6366f1);
        transition: width 0.5s ease;
    }

    .btn-nav {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        color: #6b7280;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        font-size: 1rem;
    }

    .btn-nav:hover {
        background: #e5e7eb;
        color: #374151;
    }

    .btn-nav.back:hover {
        transform: translateX(-2px);
    }

    .btn-nav.forward:hover {
        transform: translateX(2px);
    }

    .nav-buttons {
        display: flex;
        gap: 0.5rem;
    }

    /* Tooltip para botones */
    .btn-nav {
        position: relative;
    }

    .btn-nav::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: -35px;
        left: 50%;
        transform: translateX(-50%) scale(0.9);
        background: rgba(0, 0, 0, 0.9);
        color: white;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: all 0.2s;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }

    .btn-nav:hover::after {
        opacity: 1;
        transform: translateX(-50%) scale(1);
    }

    .btn-nav::before {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 0;
        border-left: 6px solid transparent;
        border-right: 6px solid transparent;
        border-bottom: 6px solid rgba(0, 0, 0, 0.9);
        opacity: 0;
        pointer-events: none;
        transition: all 0.2s;
        z-index: 1001;
    }

    .btn-nav:hover::before {
        opacity: 1;
    }

    /* Controles de visibilidad de columnas */
    .column-visibility-controls {
        background: #f8fafc;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: center;
        border: 1px solid #e2e8f0;
    }

    .column-control {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.75rem;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
        user-select: none;
    }

    .column-control:hover {
        background: #eff6ff;
        border-color: #3b82f6;
    }

    .column-control input[type="checkbox"] {
        cursor: pointer;
        width: 16px;
        height: 16px;
        accent-color: #3b82f6;
    }

    .column-control label {
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 500;
        color: #475569;
        margin: 0;
    }

    .column-control:has(input:checked) {
        background: #eff6ff;
        border-color: #3b82f6;
    }

    .column-control:has(input:checked) label {
        color: #1e40af;
        font-weight: 600;
    }

    /* Ocultar columnas */
    .columna-fecha.hidden,
    .columna-periodo.hidden,
    .columna-cliente.hidden,
    .columna-inmueble.hidden,
    .columna-renta-neta.hidden,
    .columna-iva.hidden,
    .columna-total.hidden,
    .columna-iva-desglosado.hidden {
        display: none !important;
    }

    @media print {
        .column-visibility-controls {
            display: none;
        }

        .columna-fecha.hidden,
        .columna-periodo.hidden,
        .columna-cliente.hidden,
        .columna-inmueble.hidden,
        .columna-renta-neta.hidden,
        .columna-iva.hidden,
        .columna-total.hidden,
        .columna-iva-desglosado.hidden {
            display: none !important;
        }
    }
</style>

<div style="padding: 2rem;">
    <div class="header-section" style="margin-bottom: 1rem; padding-bottom: 0.75rem;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div>
                <h1 style="font-size: 2rem; font-weight: 700; color: #1e293b; margin: 0;">
                    <i class="fas fa-chart-line"></i> Reporte de Honorarios por Administración
                </h1>
                <p style="color: #64748b; margin-top: 0.5rem;">Análisis detallado de comisiones por administración de propiedades</p>
            </div>
        </div>
    </div>

    <!-- Estadísticas Principales -->
    <div class="stats-grid">
        <div class="stat-card" style="border-left: 4px solid #f59e0b; background: linear-gradient(135deg, #fffbeb, #fef3c7);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                <div class="stat-label">💰 A Cobrar (Pendientes)</div>
                <i class="fas fa-clock" style="color: #f59e0b; font-size: 1.5rem;"></i>
            </div>
            <div class="stat-value" style="color: #d97706;" id="totalPendiente">$0.00</div>
            <small style="color: #92400e; font-weight: 600;" id="cantidadPendiente">0 honorarios</small>
        </div>
        <div class="stat-card" style="border-left: 4px solid #10b981; background: linear-gradient(135deg, #f0fdf4, #dcfce7);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                <div class="stat-label">✅ Cobrados</div>
                <i class="fas fa-check-circle" style="color: #10b981; font-size: 1.5rem;"></i>
            </div>
            <div class="stat-value" style="color: #059669;" id="totalCobrado">$0.00</div>
            <small style="color: #166534; font-weight: 600;" id="cantidadCobrado">0 honorarios</small>
        </div>
        <div class="stat-card" style="border-left: 4px solid #3b82f6; background: linear-gradient(135deg, #eff6ff, #dbeafe);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                <div class="stat-label">📊 Total de Rentas Pagadas</div>
                <i class="fas fa-dollar-sign" style="color: #3b82f6; font-size: 1.5rem;"></i>
            </div>
            <div class="stat-value" style="color: #1d4ed8;" id="totalRentasPagadas">$0.00</div>
            <small style="color: #1e40af; font-weight: 600;" id="cantidadRentasPagadas">0 rentas cobradas</small>
        </div>
        <div class="stat-card" style="border-left: 4px solid #8b5cf6; background: linear-gradient(135deg, #faf5ff, #f3e8ff);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                <div class="stat-label">📈 Porcentaje Promedio</div>
                <i class="fas fa-percent" style="color: #8b5cf6; font-size: 1.5rem;"></i>
            </div>
            <div class="stat-value" style="color: #7c3aed;" id="promedioPorcentaje">10.00%</div>
            <small style="color: #6d28d9; font-weight: 600;">Comisión aplicada</small>
        </div>
    </div>

    <!-- Alerta de Total a Cobrar -->
    <div id="alertaTotalCobrar" style="display: none; background: linear-gradient(135deg, #fef3c7, #fde68a); border: 2px solid #f59e0b; border-radius: 12px; padding: 1.5rem; margin-bottom: 1rem;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <i class="fas fa-exclamation-triangle" style="font-size: 2rem; color: #d97706;"></i>
            <div style="flex: 1;">
                <h3 style="margin: 0 0 0.5rem 0; color: #92400e; font-weight: 700;">Honorarios por Cobrar</h3>
                <p style="margin: 0; color: #92400e; font-size: 1.1rem;">
                    Tienes <strong id="textoHonorariosPendientes">0 honorarios pendientes</strong> por un total de
                    <strong style="font-size: 1.3rem; color: #d97706;" id="textoMontoPendiente">$0.00</strong>
                </p>
            </div>
            <button onclick="verPendientes()" style="padding: 0.75rem 1.5rem; background: #f59e0b; color: white; border: none; border-radius: 6px; font-weight: 700; cursor: pointer;">
                Ver Detalles
            </button>
        </div>
    </div>

    <!-- Gráfica de Honorarios por Estado -->
    <div class="chart-container">
        <h3 style="margin-top: 0; margin-bottom: 1rem; font-weight: 600;">
            <i class="fas fa-pie-chart"></i> Distribución por Estado
        </h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
            <div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span style="font-weight: 600;">Pendientes</span>
                    <span id="porcentajePendiente" style="color: #f59e0b; font-weight: 700;">0%</span>
                </div>
                <div class="progress-bar">
                    <div id="barPendiente" class="progress-fill" style="width: 0%; background: linear-gradient(90deg, #f59e0b, #d97706);"></div>
                </div>
            </div>
            <div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span style="font-weight: 600;">Cobrados</span>
                    <span id="porcentajeCobrado" style="color: #10b981; font-weight: 700;">0%</span>
                </div>
                <div class="progress-bar">
                    <div id="barCobrado" class="progress-fill" style="width: 0%; background: linear-gradient(90deg, #10b981, #059669);"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Honorarios por Cliente -->
    <div class="chart-container">
        <h3 style="margin-top: 0; margin-bottom: 1rem; font-weight: 600;">
            <i class="fas fa-users"></i> Top 10 Clientes por Honorarios
        </h3>
        <div id="topClientes" style="font-size: 0.9rem;">
            <p style="color: #64748b; text-align: center;">Cargando datos...</p>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card-modern">
        <h3 style="margin-top: 0; margin-bottom: 1rem; font-weight: 600;">
            <i class="fas fa-filter"></i> Filtros
        </h3>
        <div class="filters-grid">
            <select class="filter-input" id="filtroEstado">
                <option value="">Todos los estados</option>
                <option value="pendiente">Pendiente</option>
                <option value="cobrado">Cobrado</option>
            </select>

            <input type="text" class="filter-input" id="filtroCliente" placeholder="Buscar cliente...">

            <select class="filter-input" id="filtroMes">
                <option value="">Todos los meses</option>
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

            <input type="number" class="filter-input" id="filtroAnio" placeholder="Año">

            <button class="btn-primary" onclick="cargarHonorarios()">
                <i class="fas fa-search"></i> Buscar
            </button>

            <button class="btn-primary" onclick="exportarPDF()" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                <i class="fas fa-file-pdf"></i> Exportar PDF
            </button>

            <button class="btn-primary" onclick="exportarExcel()" style="background: linear-gradient(135deg, #10b981, #059669);">
                <i class="fas fa-file-excel"></i> Exportar Excel
            </button>
        </div>
    </div>

    <!-- Controles de Visibilidad de Columnas -->
    <div class="card-modern column-visibility-controls">
        <div style="font-weight: 600; color: #1e293b; margin-right: 1rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-eye"></i>
            Mostrar Columnas:
        </div>
        <label class="column-control" onclick="toggleColumn(event, 'columna-fecha')">
            <input type="checkbox" checked id="check-fecha">
            <span>Fecha de Cobro</span>
        </label>
        <label class="column-control" onclick="toggleColumn(event, 'columna-periodo')">
            <input type="checkbox" checked id="check-periodo">
            <span>Periodo</span>
        </label>
        <label class="column-control" onclick="toggleColumn(event, 'columna-cliente')">
            <input type="checkbox" checked id="check-cliente">
            <span>Cliente</span>
        </label>
        <label class="column-control" onclick="toggleColumn(event, 'columna-inmueble')">
            <input type="checkbox" checked id="check-inmueble">
            <span>Inmueble</span>
        </label>
        <label class="column-control" onclick="toggleColumn(event, 'columna-renta-neta')">
            <input type="checkbox" checked id="check-renta-neta">
            <span>Renta NETA</span>
        </label>
        <label class="column-control" onclick="toggleColumn(event, 'columna-iva')">
            <input type="checkbox" checked id="check-iva">
            <span>IVA</span>
        </label>
        <label class="column-control" onclick="toggleColumn(event, 'columna-total')">
            <input type="checkbox" checked id="check-total">
            <span>TOTAL</span>
        </label>
        <label class="column-control" onclick="toggleColumn(event, 'columna-iva-desglosado')">
            <input type="checkbox" checked id="check-iva-desglosado">
            <span>IVA Desglosado</span>
        </label>
    </div>

    <!-- Controles de Tabla -->
    <div id="controlesTabla"></div>

    <!-- Tabla de honorarios detallada -->
    <div class="card-modern">
        <h3 style="margin-top: 0; margin-bottom: 1rem; font-weight: 600;">
            <i class="fas fa-table"></i> Honorarios por Administración
        </h3>
        <div class="table-container">
            <table id="tablaHonorarios" class="table-enhanced color-scheme-blue">
                <thead class="sticky-header">
                    <tr>
                        <th class="columna-fecha" style="text-align: center;">Fecha de Cobro</th>
                        <th class="columna-periodo" style="text-align: center;">Periodo</th>
                        <th class="columna-cliente" style="text-align: center;">Cliente</th>
                        <th class="columna-inmueble" style="text-align: center;">Inmueble</th>
                        <th class="columna-renta-neta" style="text-align: right;">Renta NETA</th>
                        <th class="columna-iva" style="text-align: right;">IVA</th>
                        <th class="columna-total" style="text-align: right;">TOTAL</th>
                        <th class="columna-iva-desglosado" style="text-align: center;">IVA Desglosado</th>
                    </tr>
                </thead>
                <tbody id="cuerpoTabla">
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 2rem; color: #64748b;">
                            <i class="fas fa-spinner fa-spin"></i> Cargando...
                        </td>
                    </tr>
                </tbody>
                <tfoot id="footerTabla">
                    <!-- Totales -->
                    <tr style="background: #f8fafc; border-top: 3px solid #cbd5e1; font-weight: 700;">
                        <td colspan="4" style="text-align: right; padding: 1rem; font-size: 1.1rem;">TOTALES:</td>
                        <td style="text-align: right; padding: 1rem; color: #1d4ed8; font-size: 1.1rem;">$<span id="totalNeto">0.00</span></td>
                        <td style="text-align: right; padding: 1rem; color: #8b5cf6; font-size: 1.1rem;">$<span id="totalIva">0.00</span></td>
                        <td style="text-align: right; padding: 1rem; color: #059669; font-size: 1.1rem;">$<span id="totalCobradoTabla">0.00</span></td>
                        <td></td>
                    </tr>
                    <!-- Honorarios por Administración -->
                    <tr style="background: #fffbeb; border-top: 2px solid #fbbf24;">
                        <td colspan="4" style="text-align: right; padding: 1rem; font-weight: 700; font-size: 1rem;">
                            <i class="fas fa-percent"></i> Honorarios por Administración:
                        </td>
                        <td colspan="2" style="text-align: center; padding: 1rem;">
                            <input type="number" id="porcentajeHonorarios" value="10" min="0" max="100" step="0.01"
                                   style="width: 80px; padding: 0.5rem; border: 2px solid #fbbf24; border-radius: 6px; text-align: center; font-weight: 700; font-size: 1rem;"
                                   oninput="calcularHonorarios()"> %
                        </td>
                        <td style="text-align: right; padding: 1rem; font-weight: 700; color: #f59e0b; font-size: 1.1rem;">$<span id="montoHonorarios">0.00</span></td>
                        <td></td>
                    </tr>
                    <!-- Pagos Realizados -->
                    <tr style="background: #dcfce7; border-top: 2px solid #10b981;">
                        <td colspan="4" style="text-align: right; padding: 1rem; font-weight: 700; font-size: 1rem;">
                            <i class="fas fa-money-check-alt"></i> Pagos Realizados de Honorarios:
                        </td>
                        <td colspan="2"></td>
                        <td style="text-align: right; padding: 1rem; font-weight: 700; color: #10b981; font-size: 1.1rem;">$<span id="pagosRealizados">0.00</span></td>
                        <td></td>
                    </tr>
                    <!-- Saldo por Pagar -->
                    <tr style="background: #fee2e2; border-top: 2px solid #ef4444; border-bottom: 3px solid #dc2626;">
                        <td colspan="4" style="text-align: right; padding: 1rem; font-weight: 800; font-size: 1.1rem;">
                            <i class="fas fa-hand-holding-usd"></i> SALDO POR PAGAR:
                        </td>
                        <td colspan="2"></td>
                        <td style="text-align: right; padding: 1rem; font-weight: 800; color: #dc2626; font-size: 1.2rem;">$<span id="saldoPorPagar">0.00</span></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</div>

<script>
let todosHonorarios = [];

function formatoContable(numero) {
    const num = parseFloat(numero);
    if (isNaN(num)) return '0.00';
    return num.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function formatoPorcentaje(numero) {
    const num = parseFloat(numero);
    if (isNaN(num)) return '0.00';
    return num.toFixed(2);
}

function getNombreMes(mes) {
    const meses = ['', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                   'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    return meses[parseInt(mes)] || '';
}

async function cargarHonorarios() {
    try {
        const estado = document.getElementById('filtroEstado').value;
        const cliente = document.getElementById('filtroCliente').value;
        const mes = document.getElementById('filtroMes').value;
        const anio = document.getElementById('filtroAnio').value;

        const params = new URLSearchParams();
        if (estado) params.append('estado', estado);
        if (cliente) params.append('cliente', cliente);
        if (mes) params.append('mes', mes);
        if (anio) params.append('anio', anio);

        const response = await fetch(`/honorarios-administracion/obtener?${params}`);
        const data = await response.json();

        if (!data.success) {
            alert('Error al cargar honorarios: ' + data.message);
            return;
        }

        todosHonorarios = data.honorarios;
        renderizarTabla();
        calcularEstadisticas();
        renderizarGraficas();
        renderizarTopClientes();

    } catch (error) {
        console.error('Error:', error);
        alert('Error al cargar los honorarios');
    }
}

function renderizarTabla() {
    const tbody = document.getElementById('cuerpoTabla');

    if (todosHonorarios.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 2rem; color: #64748b;">No hay rentas cobradas registradas</td></tr>';
        actualizarTotales();
        return;
    }

    tbody.innerHTML = todosHonorarios.map((hon, index) => `
        <tr>
            <td class="columna-fecha" style="font-weight: 600; text-align: center;">${hon.fecha_cobro ? new Date(hon.fecha_cobro).toLocaleDateString('es-MX') : '-'}</td>
            <td class="columna-periodo" style="text-align: center;">${hon.periodo || '-'}</td>
            <td class="columna-cliente" style="font-weight: 600; text-align: center;">${hon.cliente || ''}</td>
            <td class="columna-inmueble" style="text-align: center;">${hon.inmueble || ''}</td>
            <td class="columna-renta-neta monto-contable monto-positivo" style="text-align: right; font-weight: 600; color: #1d4ed8;">$${formatoContable(hon.renta_neta || 0)}</td>
            <td class="columna-iva monto-contable" style="text-align: right; font-weight: 600; color: ${hon.tiene_iva ? '#8b5cf6' : '#94a3b8'};">$${formatoContable(hon.iva || 0)}</td>
            <td class="columna-total monto-contable monto-positivo" style="text-align: right; font-weight: 700; color: #059669;">$${formatoContable(hon.total || 0)}</td>
            <td class="columna-iva-desglosado" style="text-align: center;">
                <input type="checkbox" ${hon.tiene_iva ? 'checked' : ''}
                       onchange="toggleIva(${index}, this.checked)"
                       style="width: 18px; height: 18px; cursor: pointer;">
            </td>
        </tr>
    `).join('');

    actualizarTotales();
}

function calcularEstadisticas() {
    // Calcular totales de rentas cobradas
    const totalNeto = todosHonorarios.reduce((sum, h) => sum + parseFloat(h.renta_neta || 0), 0);
    const totalIva = todosHonorarios.reduce((sum, h) => sum + parseFloat(h.iva || 0), 0);
    const totalCobrado = todosHonorarios.reduce((sum, h) => sum + parseFloat(h.total || 0), 0);

    const cantidadRentasCobradas = todosHonorarios.length;
    const rentasConIva = todosHonorarios.filter(h => h.tiene_iva).length;
    const rentasSinIva = todosHonorarios.filter(h => !h.tiene_iva).length;

    // Calcular porcentaje promedio de IVA
    const promedioIva = rentasConIva > 0
        ? (totalIva / todosHonorarios.filter(h => h.tiene_iva).reduce((sum, h) => sum + parseFloat(h.renta_neta || 0), 0) * 100)
        : 0;

    // Actualizar estadísticas (adaptando a las nuevas métricas)
    document.getElementById('totalPendiente').textContent = '$' + formatoContable(totalNeto);
    document.getElementById('cantidadPendiente').textContent = cantidadRentasCobradas + ' renta' + (cantidadRentasCobradas !== 1 ? 's' : '');
    document.querySelector('#totalPendiente').parentElement.parentElement.querySelector('.stat-label').textContent = '💵 Total NETO';

    document.getElementById('totalCobrado').textContent = '$' + formatoContable(totalIva);
    document.getElementById('cantidadCobrado').textContent = rentasConIva + ' con IVA';
    document.querySelector('#totalCobrado').parentElement.parentElement.querySelector('.stat-label').textContent = '📊 Total IVA';

    document.getElementById('totalRentasPagadas').textContent = '$' + formatoContable(totalCobrado);
    document.getElementById('cantidadRentasPagadas').textContent = cantidadRentasCobradas + ' renta' + (cantidadRentasCobradas !== 1 ? 's' : '');
    document.querySelector('#totalRentasPagadas').parentElement.parentElement.querySelector('.stat-label').textContent = '💰 Total Cobrado';

    document.getElementById('promedioPorcentaje').textContent = formatoPorcentaje(promedioIva) + '%';
    document.querySelector('#promedioPorcentaje').parentElement.parentElement.querySelector('.stat-label').textContent = '📈 % IVA Promedio';

    // Ocultar alerta de honorarios pendientes (ya no aplica)
    const alerta = document.getElementById('alertaTotalCobrar');
    if (alerta) {
        alerta.style.display = 'none';
    }
}

function renderizarGraficas() {
    const conIva = todosHonorarios.filter(h => h.tiene_iva).length;
    const sinIva = todosHonorarios.filter(h => !h.tiene_iva).length;
    const total = todosHonorarios.length;

    if (total === 0) return;

    const porcentajeConIva = (conIva / total * 100).toFixed(1);
    const porcentajeSinIva = (sinIva / total * 100).toFixed(1);

    // Actualizar etiquetas
    document.querySelector('#porcentajePendiente').parentElement.querySelector('span:first-child').textContent = 'Con IVA Desglosado';
    document.querySelector('#porcentajeCobrado').parentElement.querySelector('span:first-child').textContent = 'Sin IVA Desglosado';

    document.getElementById('porcentajePendiente').textContent = porcentajeConIva + '%';
    document.getElementById('porcentajeCobrado').textContent = porcentajeSinIva + '%';
    document.getElementById('barPendiente').style.width = porcentajeConIva + '%';
    document.getElementById('barCobrado').style.width = porcentajeSinIva + '%';
}

function renderizarTopClientes() {
    const clientesMap = {};

    todosHonorarios.forEach(h => {
        const cliente = h.cliente || 'Sin cliente';
        if (!clientesMap[cliente]) {
            clientesMap[cliente] = 0;
        }
        clientesMap[cliente] += parseFloat(h.total || 0);
    });

    const topClientes = Object.entries(clientesMap)
        .sort((a, b) => b[1] - a[1])
        .slice(0, 10);

    if (topClientes.length === 0) {
        document.getElementById('topClientes').innerHTML = '<p style="color: #64748b; text-align: center;">No hay datos disponibles</p>';
        return;
    }

    const maxMonto = topClientes[0][1];

    const html = topClientes.map(([cliente, monto], index) => {
        const porcentaje = (monto / maxMonto * 100).toFixed(1);
        return `
            <div style="margin-bottom: 1rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span style="font-weight: 600;">${index + 1}. ${cliente}</span>
                    <span style="color: #6366f1; font-weight: 700;">$${formatoContable(monto)}</span>
                </div>
                <div class="progress-bar" style="height: 10px;">
                    <div class="progress-fill" style="width: ${porcentaje}%;"></div>
                </div>
            </div>
        `;
    }).join('');

    document.getElementById('topClientes').innerHTML = html;
}

// Función para actualizar totales en el footer
function actualizarTotales() {
    const totalNeto = todosHonorarios.reduce((sum, h) => sum + parseFloat(h.renta_neta || 0), 0);
    const totalIva = todosHonorarios.reduce((sum, h) => sum + parseFloat(h.iva || 0), 0);
    const totalCobrado = todosHonorarios.reduce((sum, h) => sum + parseFloat(h.total || 0), 0);

    document.getElementById('totalNeto').textContent = formatoContable(totalNeto);
    document.getElementById('totalIva').textContent = formatoContable(totalIva);
    document.getElementById('totalCobradoTabla').textContent = formatoContable(totalCobrado);

    calcularHonorarios();
}

// Función para calcular honorarios basado en el porcentaje
function calcularHonorarios() {
    const totalCobrado = todosHonorarios.reduce((sum, h) => sum + parseFloat(h.total || 0), 0);
    const porcentaje = parseFloat(document.getElementById('porcentajeHonorarios').value) || 0;
    const montoHonorarios = totalCobrado * (porcentaje / 100);

    document.getElementById('montoHonorarios').textContent = formatoContable(montoHonorarios);

    // Calcular saldo por pagar
    calcularSaldo();
}

// Función para calcular saldo por pagar
async function calcularSaldo() {
    const montoHonorarios = parseFloat(document.getElementById('montoHonorarios').textContent.replace(/,/g, '')) || 0;

    // Por ahora, pagos realizados será 0 (se puede implementar para traer datos reales)
    const pagosRealizados = 0;

    document.getElementById('pagosRealizados').textContent = formatoContable(pagosRealizados);

    const saldo = montoHonorarios - pagosRealizados;
    document.getElementById('saldoPorPagar').textContent = formatoContable(saldo);
}

// Función para cambiar el estado de IVA de una renta (con persistencia en DB)
async function toggleIva(index, tieneIva) {
    const honorario = todosHonorarios[index];

    try {
        // Guardar en la base de datos
        const response = await fetch(`/honorarios-administracion/${honorario.id}/actualizar-iva`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                tiene_iva: tieneIva
            })
        });

        const data = await response.json();

        if (data.success) {
            // Actualizar datos locales con la respuesta del servidor
            todosHonorarios[index].tiene_iva = data.movimiento.tiene_iva;
            todosHonorarios[index].renta_neta = parseFloat(data.movimiento.monto_neto || 0);
            todosHonorarios[index].iva = parseFloat(data.movimiento.monto_iva || 0);
            todosHonorarios[index].total = parseFloat(data.movimiento.monto || 0);

            // Re-renderizar tabla
            renderizarTabla();
        } else {
            alert('Error al actualizar IVA: ' + data.message);
            // Revertir checkbox
            document.querySelectorAll('input[type="checkbox"]')[index].checked = !tieneIva;
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al actualizar IVA');
        // Revertir checkbox
        document.querySelectorAll('input[type="checkbox"]')[index].checked = !tieneIva;
    }
}

function exportarPDF() {
    const cliente = document.getElementById('filtroCliente').value;
    const mes = document.getElementById('filtroMes').value;
    const anio = document.getElementById('filtroAnio').value;
    const porcentaje = document.getElementById('porcentajeHonorarios').value || 10;

    // Obtener columnas visibles
    const columnasVisibles = {
        fecha: document.getElementById('check-fecha').checked,
        periodo: document.getElementById('check-periodo').checked,
        cliente: document.getElementById('check-cliente').checked,
        inmueble: document.getElementById('check-inmueble').checked,
        rentaNeta: document.getElementById('check-renta-neta').checked,
        iva: document.getElementById('check-iva').checked,
        total: document.getElementById('check-total').checked,
        ivaDesglosado: document.getElementById('check-iva-desglosado').checked
    };

    const params = new URLSearchParams();
    if (cliente) params.append('cliente', cliente);
    if (mes) params.append('mes', mes);
    if (anio) params.append('anio', anio);
    params.append('porcentaje', porcentaje);
    params.append('columnas', JSON.stringify(columnasVisibles));

    window.open(`/honorarios-administracion/exportar-pdf?${params}`, '_blank');
}

function exportarExcel() {
    const cliente = document.getElementById('filtroCliente').value;
    const mes = document.getElementById('filtroMes').value;
    const anio = document.getElementById('filtroAnio').value;
    const porcentaje = document.getElementById('porcentajeHonorarios').value || 10;

    const params = new URLSearchParams();
    if (cliente) params.append('cliente', cliente);
    if (mes) params.append('mes', mes);
    if (anio) params.append('anio', anio);
    params.append('porcentaje', porcentaje);

    window.location.href = `/honorarios-administracion/exportar-excel?${params}`;
}

function verPendientes() {
    // Filtrar solo pendientes
    document.getElementById('filtroEstado').value = 'pendiente';
    cargarHonorarios();

    // Hacer scroll a la tabla
    document.getElementById('tablaHonorarios').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// Función para toggle visibilidad de columnas
function toggleColumn(event, columnClass) {
    event.stopPropagation();
    const checkbox = event.currentTarget.querySelector('input[type="checkbox"]');
    const elementos = document.querySelectorAll('.' + columnClass);

    if (checkbox.checked) {
        elementos.forEach(el => el.classList.remove('hidden'));
    } else {
        elementos.forEach(el => el.classList.add('hidden'));
    }

    // Guardar preferencias en localStorage
    saveColumnPreferences();
}

// Guardar preferencias de columnas
function saveColumnPreferences() {
    const preferences = {
        fecha: document.getElementById('check-fecha').checked,
        periodo: document.getElementById('check-periodo').checked,
        cliente: document.getElementById('check-cliente').checked,
        inmueble: document.getElementById('check-inmueble').checked,
        rentaNeta: document.getElementById('check-renta-neta').checked,
        iva: document.getElementById('check-iva').checked,
        total: document.getElementById('check-total').checked,
        ivaDesglosado: document.getElementById('check-iva-desglosado').checked
    };
    localStorage.setItem('columnPreferences', JSON.stringify(preferences));
}

// Cargar preferencias de columnas
function loadColumnPreferences() {
    const savedPreferences = localStorage.getItem('columnPreferences');
    if (savedPreferences) {
        const preferences = JSON.parse(savedPreferences);

        // Aplicar preferencias
        if (!preferences.fecha) {
            document.getElementById('check-fecha').checked = false;
            document.querySelectorAll('.columna-fecha').forEach(el => el.classList.add('hidden'));
        }
        if (!preferences.periodo) {
            document.getElementById('check-periodo').checked = false;
            document.querySelectorAll('.columna-periodo').forEach(el => el.classList.add('hidden'));
        }
        if (!preferences.cliente) {
            document.getElementById('check-cliente').checked = false;
            document.querySelectorAll('.columna-cliente').forEach(el => el.classList.add('hidden'));
        }
        if (!preferences.inmueble) {
            document.getElementById('check-inmueble').checked = false;
            document.querySelectorAll('.columna-inmueble').forEach(el => el.classList.add('hidden'));
        }
        if (!preferences.rentaNeta) {
            document.getElementById('check-renta-neta').checked = false;
            document.querySelectorAll('.columna-renta-neta').forEach(el => el.classList.add('hidden'));
        }
        if (!preferences.iva) {
            document.getElementById('check-iva').checked = false;
            document.querySelectorAll('.columna-iva').forEach(el => el.classList.add('hidden'));
        }
        if (!preferences.total) {
            document.getElementById('check-total').checked = false;
            document.querySelectorAll('.columna-total').forEach(el => el.classList.add('hidden'));
        }
        if (!preferences.ivaDesglosado) {
            document.getElementById('check-iva-desglosado').checked = false;
            document.querySelectorAll('.columna-iva-desglosado').forEach(el => el.classList.add('hidden'));
        }
    }
}

// Función global para toggle del panel de columnas (llamada desde menú lateral)
function toggleColumnsPanel() {
    const panel = document.querySelector('.column-visibility-controls');
    if (panel) {
        panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        // Agregar efecto de highlight
        panel.style.animation = 'none';
        setTimeout(() => {
            panel.style.animation = 'pulse 0.5s ease-in-out';
        }, 10);
    }
}

// Cargar al inicio
window.addEventListener('DOMContentLoaded', () => {
    // Cargar preferencias de columnas guardadas
    loadColumnPreferences();

    // Crear controles de tabla
    const controlesHTML = crearControlesTabla({
        mostrarVisibilidad: false, // Deshabilitado porque ahora usamos el sistema personalizado arriba
        mostrarAjuste: true,
        mostrarTexto: true,
        columnas: [
            { id: 'fecha', label: 'Fecha de Cobro' },
            { id: 'periodo', label: 'Periodo' },
            { id: 'cliente', label: 'Cliente' },
            { id: 'inmueble', label: 'Inmueble' },
            { id: 'renta-neta', label: 'Renta NETA' },
            { id: 'iva', label: 'IVA' },
            { id: 'total', label: 'TOTAL' },
            { id: 'iva-desglosado', label: 'IVA Desglosado' }
        ]
    });
    document.getElementById('controlesTabla').innerHTML = controlesHTML;

    // Inicializar sistema de resize
    window.tableResize = new TableResizeSystem('tablaHonorarios', {
        minWidth: 50,
        maxWidth: 600
    });

    cargarHonorarios();

    // Aplicar ajuste automático después de cargar datos
    setTimeout(() => {
        if (window.tableResize) {
            window.tableResize.ajustarAutomaticamente();
        }
    }, 1000);
});

// Event listeners para filtros
['filtroEstado', 'filtroMes', 'filtroAnio'].forEach(id => {
    document.getElementById(id)?.addEventListener('change', cargarHonorarios);
});

document.getElementById('filtroCliente')?.addEventListener('keyup', (e) => {
    if (e.key === 'Enter') cargarHonorarios();
});
</script>

@endsection
