@extends('layouts.app-gray')

@section('title', 'Reporte de Préstamos a Socios')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/table-resize.css') }}">
<link rel="stylesheet" href="{{ asset('css/report-actions-menu.css') }}">
<link rel="stylesheet" href="{{ asset('css/floating-modal.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/table-resize.js') }}"></script>
<script src="{{ asset('js/report-actions-menu.js') }}"></script>
<script src="{{ asset('js/floating-modal.js') }}"></script>
@endpush

@section('content')
<style>
    .card-modern {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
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

    .badge-ingreso {
        background: #dcfce7;
        color: #166534;
    }

    .badge-egreso {
        background: #fee2e2;
        color: #991b1b;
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
        font-size: 0.7rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
</style>

<div style="padding: 2rem;">
    <div class="header-section" style="margin-bottom: 1rem; padding-bottom: 0.75rem;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div>
                <h1 style="font-size: 2rem; font-weight: 700; color: #1e293b; margin: 0;">
                    <i class="fas fa-handshake"></i> Reporte de Préstamos a Socios
                </h1>
                <p style="color: #64748b; margin-top: 0.5rem;">Relación de pagos a socios y movimientos marcados como préstamo a socios</p>
            </div>
        </div>
    </div>

    <!-- Estadísticas Principales -->
    <div class="stats-grid">
        <div class="stat-card" style="border-left: 3px solid #10b981; background: linear-gradient(135deg, #f0fdf420, #dcfce710);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.25rem;">
                <div class="stat-label">Préstamo Socios</div>
                <i class="fas fa-arrow-down" style="color: #10b981; font-size: 1rem;"></i>
            </div>
            <div class="stat-value" style="color: #059669;" id="totalIngresos">$0.00</div>
            <small style="color: #166534; font-weight: 500; font-size: 0.7rem;" id="cantidadIngresos">0 mov.</small>
        </div>
        <div class="stat-card" style="border-left: 3px solid #ef4444; background: linear-gradient(135deg, #fef2f220, #fee2e210);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.25rem;">
                <div class="stat-label">Pago Préstamo Socios</div>
                <i class="fas fa-arrow-up" style="color: #ef4444; font-size: 1rem;"></i>
            </div>
            <div class="stat-value" style="color: #dc2626;" id="totalEgresos">$0.00</div>
            <small style="color: #991b1b; font-weight: 500; font-size: 0.7rem;" id="cantidadEgresos">0 mov.</small>
        </div>
        <div class="stat-card" style="border-left: 3px solid #3b82f6; background: linear-gradient(135deg, #eff6ff20, #dbeafe10);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.25rem;">
                <div class="stat-label">Total Préstamo Socios</div>
                <i class="fas fa-balance-scale" style="color: #3b82f6; font-size: 1rem;"></i>
            </div>
            <div class="stat-value" style="color: #1d4ed8;" id="balance">$0.00</div>
            <small style="color: #1e40af; font-weight: 500; font-size: 0.7rem;">Balance</small>
        </div>
        <div class="stat-card" style="border-left: 3px solid #8b5cf6; background: linear-gradient(135deg, #faf5ff20, #f3e8ff10);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.25rem;">
                <div class="stat-label">Total Movimientos</div>
                <i class="fas fa-list" style="color: #8b5cf6; font-size: 1rem;"></i>
            </div>
            <div class="stat-value" style="color: #7c3aed;" id="totalMovimientos">0</div>
            <small style="color: #6d28d9; font-weight: 500; font-size: 0.7rem;">Registrados</small>
        </div>
    </div>

    <!-- Filtro de Socio -->
    <div class="card-modern" style="padding: 1rem 1.5rem; margin-bottom: 1rem;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <label for="filtroSocioDropdown" style="font-weight: 600; color: #1e293b; white-space: nowrap; font-size: 0.9rem;">
                <i class="fas fa-user" style="margin-right: 0.5rem; color: #3b82f6;"></i>Filtrar por Socio:
            </label>
            <select id="filtroSocioDropdown" class="filter-input" style="flex: 1; max-width: 400px;">
                <option value="">Todos los Socios</option>
            </select>
        </div>
    </div>

    <!-- Controles de Tabla -->
    <div id="controlesTabla"></div>

    <!-- Tabla de préstamos detallada -->
    <div class="card-modern">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding: 1rem; background: linear-gradient(135deg, #f0f9ff, #e0f2fe); border-radius: 8px; border-left: 4px solid #3b82f6;">
            <div>
                <h3 style="margin: 0; font-weight: 700; font-size: 1.125rem; color: #1e293b;">
                    <i class="fas fa-table"></i> Detalle de Préstamos a Socios
                </h3>
                <p id="socioSeleccionado" style="margin: 0.25rem 0 0 0; font-size: 0.875rem; color: #475569; font-weight: 500;">
                    Mostrando: Todos los Socios
                </p>
            </div>
            <div style="text-align: right;">
                <p style="margin: 0; font-size: 0.75rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Importe Total</p>
                <p id="importeTotal" style="margin: 0.25rem 0 0 0; font-size: 1.75rem; font-weight: 700; color: #3b82f6;">$0.00</p>
                <p id="tipoBalance" style="margin: 0.25rem 0 0 0; font-size: 0.875rem; font-weight: 600; color: #64748b;"></p>
            </div>
        </div>
        <div class="table-container">
            <table id="tablaPrestamos" class="table-enhanced color-scheme-blue">
                <thead class="sticky-header">
                    <tr>
                        <th class="columna-fecha" style="text-align: center;">Fecha</th>
                        <th class="columna-cliente" style="text-align: center;">Cliente/Beneficiario</th>
                        <th class="columna-concepto" style="text-align: left;">Concepto</th>
                        <th class="columna-prestamo" style="text-align: right; background: rgba(16, 185, 129, 0.08);">Préstamo Socios</th>
                        <th class="columna-pago" style="text-align: right; background: rgba(239, 68, 68, 0.08);">Pago Préstamo Socios</th>
                        <th class="columna-saldo" style="text-align: right; background: rgba(59, 130, 246, 0.08);">Saldo</th>
                    </tr>
                    <tr>
                        <th><input type="date" id="filtroFecha" class="column-filter" style="width: 100%; padding: 0.25rem; font-size: 0.75rem; border: 1px solid #cbd5e1; border-radius: 4px;"></th>
                        <th><input type="text" id="filtroSocio" placeholder="Buscar..." class="column-filter" style="width: 100%; padding: 0.25rem; font-size: 0.75rem; border: 1px solid #cbd5e1; border-radius: 4px;"></th>
                        <th><input type="text" id="filtroConcepto" placeholder="Buscar..." class="column-filter" style="width: 100%; padding: 0.25rem; font-size: 0.75rem; border: 1px solid #cbd5e1; border-radius: 4px;"></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="cuerpoTabla">
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem; color: #64748b;">
                            <i class="fas fa-spinner fa-spin"></i> Cargando...
                        </td>
                    </tr>
                </tbody>
                <tfoot id="pieTotales" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); font-weight: 700;">
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
let todosPrestamos = [];
let prestamosFiltrados = [];

function formatoContable(numero) {
    const num = parseFloat(numero);
    if (isNaN(num)) return '0.00';
    return num.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

async function cargarPrestamos() {
    try {
        const response = await fetch(`/reportes/prestamo-socios/obtener`);
        const data = await response.json();

        if (!data.success) {
            alert('Error al cargar préstamos: ' + data.message);
            return;
        }

        todosPrestamos = data.prestamos;
        prestamosFiltrados = todosPrestamos;

        await poblarDropdownSocios();
        aplicarFiltros();

    } catch (error) {
        console.error('Error:', error);
        alert('Error al cargar los préstamos');
    }
}

async function poblarDropdownSocios() {
    const dropdown = document.getElementById('filtroSocioDropdown');

    try {
        const response = await fetch('/socios');
        const data = await response.json();

        if (data.success && data.socios) {
            dropdown.innerHTML = '<option value="">Todos los Socios</option>';
            data.socios.forEach(socio => {
                dropdown.innerHTML += `<option value="${socio.nombre}">${socio.nombre} (${parseFloat(socio.porcentaje).toFixed(2)}%)</option>`;
            });
        }
    } catch (error) {
        console.error('Error al cargar socios:', error);
        // Fallback: extraer socios de los movimientos
        const sociosUnicos = new Set();
        todosPrestamos.forEach(p => {
            const socio = p.cliente || p.beneficiario;
            if (socio && socio.trim() !== '') {
                sociosUnicos.add(socio);
            }
        });

        const sociosArray = Array.from(sociosUnicos).sort();
        dropdown.innerHTML = '<option value="">Todos los Socios</option>';
        sociosArray.forEach(socio => {
            dropdown.innerHTML += `<option value="${socio}">${socio}</option>`;
        });
    }
}

function aplicarFiltros() {
    const fecha = document.getElementById('filtroFecha')?.value || '';
    const tipo = document.getElementById('filtroTipo')?.value || '';
    const socioDropdown = document.getElementById('filtroSocioDropdown')?.value || '';
    const socioInput = document.getElementById('filtroSocio')?.value.toLowerCase() || '';
    const concepto = document.getElementById('filtroConcepto')?.value.toLowerCase() || '';

    prestamosFiltrados = todosPrestamos.filter(p => {
        // Filtro por fecha
        if (fecha) {
            const fechaMovimiento = new Date(p.fecha_movimiento).toISOString().split('T')[0];
            if (fechaMovimiento !== fecha) return false;
        }

        // Filtro por tipo
        if (tipo && p.tipo !== tipo) return false;

        // Filtro por socio desde dropdown (exacto)
        if (socioDropdown) {
            const socioMovimiento = p.cliente || p.beneficiario || '';
            if (socioMovimiento !== socioDropdown) return false;
        }

        // Filtro por socio desde input de columna (búsqueda parcial)
        if (socioInput) {
            const socioMovimiento = (p.cliente || p.beneficiario || '').toLowerCase();
            if (!socioMovimiento.includes(socioInput)) return false;
        }

        // Filtro por concepto
        if (concepto) {
            const conceptoMov = (p.concepto || '').toLowerCase();
            if (!conceptoMov.includes(concepto)) return false;
        }

        return true;
    });

    renderizarTabla();
    calcularEstadisticas();
    actualizarHeaderTabla();
}

function actualizarHeaderTabla() {
    // Calcular totales por tipo
    const ingresos = prestamosFiltrados.filter(p => p.tipo === 'ingreso');
    const egresos = prestamosFiltrados.filter(p => p.tipo === 'egreso');

    const montoIngresos = ingresos.reduce((sum, p) => sum + parseFloat(p.monto || 0), 0);
    const montoEgresos = egresos.reduce((sum, p) => sum + parseFloat(p.monto || 0), 0);
    const balance = montoIngresos - montoEgresos;

    const socioDropdown = document.getElementById('filtroSocioDropdown')?.value || '';
    const textoSocio = socioDropdown ? socioDropdown : 'Todos los Socios';
    document.getElementById('socioSeleccionado').textContent = `Mostrando: ${textoSocio} (${prestamosFiltrados.length} movimiento(s))`;

    document.getElementById('importeTotal').textContent = '$' + formatoContable(Math.abs(balance));
    document.getElementById('importeTotal').style.color = balance >= 0 ? '#10b981' : '#ef4444';

    if (balance > 0) {
        document.getElementById('tipoBalance').textContent = 'Ingresos netos';
        document.getElementById('tipoBalance').style.color = '#10b981';
    } else if (balance < 0) {
        document.getElementById('tipoBalance').textContent = 'Egresos netos';
        document.getElementById('tipoBalance').style.color = '#ef4444';
    } else {
        document.getElementById('tipoBalance').textContent = 'Balance equilibrado';
        document.getElementById('tipoBalance').style.color = '#64748b';
    }
}

function renderizarTabla() {
    const tbody = document.getElementById('cuerpoTabla');
    const tfoot = document.getElementById('pieTotales');

    if (prestamosFiltrados.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem; color: #64748b;">No hay préstamos a socios registrados con los filtros seleccionados</td></tr>';
        tfoot.innerHTML = '';
        return;
    }

    // Ordenar por fecha para calcular saldo correctamente
    const prestamosSorted = [...prestamosFiltrados].sort((a, b) => {
        return new Date(a.fecha_movimiento) - new Date(b.fecha_movimiento);
    });

    // Calcular saldo acumulado
    let saldoAcumulado = 0;
    let totalPrestamos = 0;
    let totalPagos = 0;

    tbody.innerHTML = prestamosSorted.map(prest => {
        const fecha = new Date(prest.fecha_movimiento).toLocaleDateString('es-MX');
        const monto = parseFloat(prest.monto || 0);

        // Calcular saldo: ingresos suman, egresos restan
        if (prest.tipo === 'ingreso') {
            saldoAcumulado += monto;
            totalPrestamos += monto;
        } else {
            saldoAcumulado -= monto;
            totalPagos += monto;
        }

        const montoPrestamo = prest.tipo === 'ingreso' ? `$${formatoContable(monto)}` : '';
        const montoPago = prest.tipo === 'egreso' ? `$${formatoContable(monto)}` : '';
        const colorSaldo = saldoAcumulado >= 0 ? '#10b981' : '#ef4444';

        return `
        <tr>
            <td class="columna-fecha" style="text-align: center;">${fecha}</td>
            <td class="columna-cliente" style="font-weight: 600; text-align: center;">${prest.cliente || prest.beneficiario || '-'}</td>
            <td class="columna-concepto" style="text-align: left;">${prest.concepto || '-'}</td>
            <td class="columna-prestamo monto-contable monto-positivo" style="text-align: right; font-weight: 700; color: #10b981; background: ${prest.tipo === 'ingreso' ? 'rgba(16, 185, 129, 0.03)' : 'transparent'};">
                ${montoPrestamo}
            </td>
            <td class="columna-pago monto-contable monto-negativo" style="text-align: right; font-weight: 700; color: #ef4444; background: ${prest.tipo === 'egreso' ? 'rgba(239, 68, 68, 0.03)' : 'transparent'};">
                ${montoPago}
            </td>
            <td class="columna-saldo monto-contable" style="text-align: right; font-weight: 700; color: ${colorSaldo}; background: rgba(59, 130, 246, 0.03);">
                $${formatoContable(saldoAcumulado)}
            </td>
        </tr>
        `;
    }).join('');

    // Agregar fila de totales
    const saldoFinal = totalPrestamos - totalPagos;
    const colorSaldoFinal = saldoFinal >= 0 ? '#10b981' : '#ef4444';

    tfoot.innerHTML = `
        <tr>
            <td colspan="3" style="text-align: right; padding: 1rem; font-size: 0.95rem; color: #1e293b;">
                <i class="fas fa-calculator"></i> TOTALES
            </td>
            <td style="text-align: right; padding: 1rem; font-size: 1rem; color: #10b981; background: rgba(16, 185, 129, 0.08);">
                $${formatoContable(totalPrestamos)}
            </td>
            <td style="text-align: right; padding: 1rem; font-size: 1rem; color: #ef4444; background: rgba(239, 68, 68, 0.08);">
                $${formatoContable(totalPagos)}
            </td>
            <td style="text-align: right; padding: 1rem; font-size: 1rem; color: ${colorSaldoFinal}; background: rgba(59, 130, 246, 0.08);">
                $${formatoContable(saldoFinal)}
            </td>
        </tr>
    `;
}

function calcularEstadisticas() {
    // Calcular totales
    const ingresos = prestamosFiltrados.filter(p => p.tipo === 'ingreso');
    const egresos = prestamosFiltrados.filter(p => p.tipo === 'egreso');

    const montoIngresos = ingresos.reduce((sum, p) => sum + parseFloat(p.monto || 0), 0);
    const montoEgresos = egresos.reduce((sum, p) => sum + parseFloat(p.monto || 0), 0);

    const cantidadIngresos = ingresos.length;
    const cantidadEgresos = egresos.length;
    const balance = montoIngresos - montoEgresos;

    // Actualizar estadísticas
    document.getElementById('totalIngresos').textContent = '$' + formatoContable(montoIngresos);
    document.getElementById('cantidadIngresos').textContent = cantidadIngresos + ' mov.';

    document.getElementById('totalEgresos').textContent = '$' + formatoContable(montoEgresos);
    document.getElementById('cantidadEgresos').textContent = cantidadEgresos + ' mov.';

    document.getElementById('balance').textContent = '$' + formatoContable(balance);
    document.getElementById('totalMovimientos').textContent = prestamosFiltrados.length;
}

function exportarReporte() {
    alert('Función de exportación en desarrollo.\n\nPróximamente podrás exportar este reporte a PDF y Excel.');
}

// Cargar al inicio
window.addEventListener('DOMContentLoaded', () => {
    // Crear controles de tabla
    const controlesHTML = crearControlesTabla({
        mostrarVisibilidad: true,
        mostrarAjuste: true,
        mostrarTexto: true,
        columnas: [
            { id: 'fecha', label: 'Fecha' },
            { id: 'cliente', label: 'Cliente/Beneficiario' },
            { id: 'concepto', label: 'Concepto' },
            { id: 'prestamo', label: 'Préstamo Socios' },
            { id: 'pago', label: 'Pago Préstamo Socios' },
            { id: 'saldo', label: 'Saldo' }
        ]
    });
    document.getElementById('controlesTabla').innerHTML = controlesHTML;

    // Inicializar sistema de resize
    window.tableResize = new TableResizeSystem('tablaPrestamos', {
        minWidth: 50,
        maxWidth: 600
    });

    // Inicializar menú de acciones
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

    cargarPrestamos();

    // Aplicar ajuste automático después de cargar datos
    setTimeout(() => {
        if (window.tableResize) {
            window.tableResize.ajustarAutomaticamente();
        }
    }, 1000);
});

// Event listeners para filtros de columna
document.querySelectorAll('.column-filter').forEach(input => {
    if (input.tagName === 'SELECT') {
        input.addEventListener('change', aplicarFiltros);
    } else if (input.type === 'date') {
        input.addEventListener('change', aplicarFiltros);
    } else {
        input.addEventListener('input', aplicarFiltros);
    }
});

// Event listener para dropdown de socio
document.getElementById('filtroSocioDropdown')?.addEventListener('change', aplicarFiltros);
</script>

@endsection
