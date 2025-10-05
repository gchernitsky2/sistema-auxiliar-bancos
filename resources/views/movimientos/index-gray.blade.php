@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Gestión de Movimientos';
    @endphp

    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
            <i class="fas fa-exchange-alt mr-2" style="color: var(--accent);"></i>
            Movimientos Bancarios
        </h2>
        <p style="color: var(--text-muted); margin-top: 0.25rem;">
            Genera reportes detallados de movimientos bancarios por período
        </p>
    </div>

    <!-- Report Generator Form -->
    <div class="gray-card mb-6">
        <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-file-invoice mr-2" style="color: var(--accent);"></i>
            Generar Reporte Auxiliar
        </h3>
        
        <form action="{{ url('/auxiliar/exportar') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-wallet mr-1"></i>
                        Cuenta Bancaria
                    </label>
                    <select name="cuenta_id" class="input-gray" required>
                        <option value="">Seleccione una cuenta</option>
                        @foreach(\App\Models\CuentaBancaria::with('banco')->get() as $cuenta)
                            <option value="{{ $cuenta->id }}">
                                {{ $cuenta->nombre }} - {{ $cuenta->banco->nombre ?? 'Sin banco' }} ({{ $cuenta->numero_cuenta }})
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Fecha Inicial
                    </label>
                    <input type="date" name="fecha_inicio" class="input-gray" required value="{{ date('Y-m-d') }}">
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-calendar-check mr-1"></i>
                        Fecha Final
                    </label>
                    <input type="date" name="fecha_fin" class="input-gray" required value="{{ date('Y-m-d') }}">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-file-export mr-1"></i>
                        Formato de Exportación
                    </label>
                    <select name="formato" class="input-gray">
                        <option value="pdf">PDF</option>
                        <option value="excel">Excel</option>
                        <option value="csv">CSV</option>
                    </select>
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-sort mr-1"></i>
                        Ordenar Por
                    </label>
                    <select name="orden" class="input-gray">
                        <option value="fecha_asc">Fecha (Más antigua primero)</option>
                        <option value="fecha_desc">Fecha (Más reciente primero)</option>
                        <option value="monto_asc">Monto (Menor a mayor)</option>
                        <option value="monto_desc">Monto (Mayor a menor)</option>
                    </select>
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-filter mr-1"></i>
                        Tipo de Movimiento
                    </label>
                    <select name="tipo_movimiento" class="input-gray">
                        <option value="todos">Todos los movimientos</option>
                        <optgroup label="Por Naturaleza">
                            <option value="ingreso">Solo Ingresos</option>
                            <option value="egreso">Solo Egresos</option>
                        </optgroup>
                        <optgroup label="Por Tipo Específico">
                            <option value="transferencia">Transferencias</option>
                            <option value="efectivo">Efectivo</option>
                            <option value="cheque">Cheques</option>
                            <option value="deposito">Depósitos</option>
                            <option value="retiro">Retiros</option>
                            <option value="comision">Comisiones</option>
                            <option value="interes">Intereses</option>
                            <option value="pago_servicio">Pagos de Servicio</option>
                            <option value="pago_proveedor">Pagos a Proveedores</option>
                            <option value="cobro_cliente">Cobros de Clientes</option>
                        </optgroup>
                    </select>
                </div>
            </div>
            
            <!-- Additional Filters Row -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-credit-card mr-1"></i>
                        Método de Pago
                    </label>
                    <select name="metodo_pago" class="input-gray">
                        <option value="todos">Todos los métodos</option>
                        <option value="transferencia_electronica">Transferencia Electrónica</option>
                        <option value="efectivo">Efectivo</option>
                        <option value="cheque">Cheque</option>
                        <option value="tarjeta_debito">Tarjeta de Débito</option>
                        <option value="tarjeta_credito">Tarjeta de Crédito</option>
                        <option value="spei">SPEI</option>
                        <option value="deposito_ventanilla">Depósito en Ventanilla</option>
                        <option value="domiciliacion">Domiciliación</option>
                    </select>
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-dollar-sign mr-1"></i>
                        Rango de Montos
                    </label>
                    <div class="flex gap-2">
                        <input type="number" name="monto_min" class="input-gray" placeholder="Mínimo" step="0.01">
                        <input type="number" name="monto_max" class="input-gray" placeholder="Máximo" step="0.01">
                    </div>
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-search mr-1"></i>
                        Buscar en Concepto
                    </label>
                    <input type="text" name="concepto" class="input-gray" placeholder="Ej: Nómina, Renta, etc.">
                </div>
            </div>
            
            <!-- Options Checkboxes -->
            <div class="mb-4 p-3" style="background: var(--bg-tertiary); border-radius: 6px;">
                <p style="color: var(--text-secondary); font-size: 0.875rem; font-weight: 500; margin-bottom: 0.75rem;">
                    <i class="fas fa-cog mr-1"></i>
                    Opciones adicionales:
                </p>
                <div class="flex flex-wrap gap-4">
                    <label class="flex items-center" style="color: var(--text-primary); font-size: 0.875rem;">
                        <input type="checkbox" name="incluir_cancelados" class="mr-2">
                        Incluir movimientos cancelados
                    </label>
                    <label class="flex items-center" style="color: var(--text-primary); font-size: 0.875rem;">
                        <input type="checkbox" name="solo_conciliados" class="mr-2">
                        Solo movimientos conciliados
                    </label>
                    <label class="flex items-center" style="color: var(--text-primary); font-size: 0.875rem;">
                        <input type="checkbox" name="agrupar_dia" class="mr-2">
                        Agrupar por día
                    </label>
                    <label class="flex items-center" style="color: var(--text-primary); font-size: 0.875rem;">
                        <input type="checkbox" name="incluir_graficas" class="mr-2" checked>
                        Incluir gráficas
                    </label>
                </div>
            </div>
            
            <div class="flex justify-end gap-2">
                <button type="button" class="btn-gray-outline" onclick="this.form.reset()">
                    <i class="fas fa-undo mr-2"></i>
                    Limpiar
                </button>
                <button type="submit" class="btn-gray">
                    <i class="fas fa-download mr-2"></i>
                    Generar Auxiliar
                </button>
            </div>
        </form>
    </div>

    <!-- Recent Reports -->
    <div class="gray-card mb-6">
        <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-history mr-2" style="color: var(--accent);"></i>
            Reportes Recientes
        </h3>
        
        @php
            // Simulación de reportes recientes
            $reportesRecientes = [
                ['fecha' => '2025-01-15', 'cuenta' => 'Cuenta Principal', 'periodo' => 'Enero 2025', 'formato' => 'PDF'],
                ['fecha' => '2025-01-10', 'cuenta' => 'Cuenta Secundaria', 'periodo' => 'Diciembre 2024', 'formato' => 'Excel'],
                ['fecha' => '2025-01-05', 'cuenta' => 'Cuenta Ahorros', 'periodo' => 'Q4 2024', 'formato' => 'CSV'],
            ];
        @endphp
        
        <div class="overflow-x-auto">
            <table class="gray-table" id="tablaReportes">
                <thead>
                    <tr>
                        <th class="sortable" onclick="sortTableReportes(0)" style="cursor: pointer;">
                            Fecha Generación <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                        </th>
                        <th class="sortable" onclick="sortTableReportes(1)" style="cursor: pointer;">
                            Cuenta <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                        </th>
                        <th class="sortable" onclick="sortTableReportes(2)" style="cursor: pointer;">
                            Período <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                        </th>
                        <th class="sortable" onclick="sortTableReportes(3)" style="cursor: pointer;">
                            Formato <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                        </th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportesRecientes as $reporte)
                        <tr>
                            <td>{{ $reporte['fecha'] }}</td>
                            <td>{{ $reporte['cuenta'] }}</td>
                            <td>{{ $reporte['periodo'] }}</td>
                            <td>
                                <span class="badge-gray">
                                    <i class="fas fa-file-{{ $reporte['formato'] == 'PDF' ? 'pdf' : ($reporte['formato'] == 'Excel' ? 'excel' : 'csv') }} mr-1"></i>
                                    {{ $reporte['formato'] }}
                                </span>
                            </td>
                            <td>
                                <button class="text-blue-600 hover:text-blue-800" title="Descargar">
                                    <i class="fas fa-download"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Reportes este mes</p>
                    <p style="color: var(--text-primary); font-size: 2rem; font-weight: 600;">12</p>
                </div>
                <i class="fas fa-chart-line" style="color: var(--accent); font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
        
        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Formato más usado</p>
                    <p style="color: var(--text-primary); font-size: 1.5rem; font-weight: 600;">PDF</p>
                </div>
                <i class="fas fa-file-pdf" style="color: #ef4444; font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
        
        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Último reporte</p>
                    <p style="color: var(--text-primary); font-size: 1rem; font-weight: 500;">Hace 2 días</p>
                </div>
                <i class="fas fa-clock" style="color: var(--primary); font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>

    <!-- Help Section -->
    <div class="gray-card mt-6" style="background: var(--bg-tertiary); border-left: 4px solid var(--accent);">
        <h4 class="text-lg font-semibold mb-2" style="color: var(--text-primary);">
            <i class="fas fa-info-circle mr-2" style="color: var(--accent);"></i>
            Información sobre el Auxiliar Bancario
        </h4>
        <p style="color: var(--text-secondary); line-height: 1.6;">
            El Auxiliar Bancario es un reporte detallado que muestra todos los movimientos de una cuenta bancaria en un período específico. 
            Incluye información como fecha, descripción, referencia, montos de ingreso y egreso, y saldo acumulado. 
            Este reporte es esencial para la contabilidad y auditoría de las transacciones bancarias.
        </p>
        <div class="mt-3">
            <p style="color: var(--text-secondary); font-size: 0.875rem;">
                <strong>Formatos disponibles:</strong>
            </p>
            <ul style="color: var(--text-muted); font-size: 0.875rem; margin-top: 0.5rem; list-style: none;">
                <li><i class="fas fa-file-pdf mr-2" style="color: #ef4444;"></i> PDF - Ideal para impresión y archivo</li>
                <li><i class="fas fa-file-excel mr-2" style="color: #22c55e;"></i> Excel - Para análisis y manipulación de datos</li>
                <li><i class="fas fa-file-csv mr-2" style="color: #3b82f6;"></i> CSV - Compatible con múltiples aplicaciones</li>
            </ul>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Función para ordenar la tabla de reportes
    let sortDirectionReportes = {};
    
    function sortTableReportes(columnIndex) {
        const table = document.getElementById('tablaReportes');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const header = table.querySelectorAll('th')[columnIndex];
        
        // Cambiar dirección de ordenamiento
        if (!sortDirectionReportes[columnIndex]) {
            sortDirectionReportes[columnIndex] = 'asc';
        } else {
            sortDirectionReportes[columnIndex] = sortDirectionReportes[columnIndex] === 'asc' ? 'desc' : 'asc';
        }
        
        // Actualizar iconos
        table.querySelectorAll('th i').forEach(icon => {
            icon.className = 'fas fa-sort';
            icon.style.opacity = '0.5';
        });
        
        const icon = header.querySelector('i');
        if (sortDirectionReportes[columnIndex] === 'asc') {
            icon.className = 'fas fa-sort-up';
            icon.style.opacity = '1';
        } else {
            icon.className = 'fas fa-sort-down';
            icon.style.opacity = '1';
        }
        
        // Ordenar filas
        rows.sort((a, b) => {
            let aValue = a.cells[columnIndex].textContent.trim();
            let bValue = b.cells[columnIndex].textContent.trim();
            
            // Manejar fechas
            if (columnIndex === 0) {
                // Convertir fecha yyyy-mm-dd o dd-mm-yyyy a objeto Date
                if (aValue.includes('-')) {
                    if (aValue.split('-')[0].length === 4) {
                        // Formato yyyy-mm-dd
                        aValue = new Date(aValue);
                        bValue = new Date(bValue);
                    } else {
                        // Formato dd-mm-yyyy
                        const [aDay, aMonth, aYear] = aValue.split('-');
                        const [bDay, bMonth, bYear] = bValue.split('-');
                        aValue = new Date(aYear, aMonth - 1, aDay);
                        bValue = new Date(bYear, bMonth - 1, bDay);
                    }
                }
            }
            
            if (sortDirectionReportes[columnIndex] === 'asc') {
                if (aValue < bValue) return -1;
                if (aValue > bValue) return 1;
                return 0;
            } else {
                if (aValue < bValue) return 1;
                if (aValue > bValue) return -1;
                return 0;
            }
        });
        
        // Actualizar la tabla
        tbody.innerHTML = '';
        rows.forEach(row => tbody.appendChild(row));
    }
</script>
@endpush