@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Auxiliar Bancario';
    @endphp

    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
            <i class="fas fa-book mr-2" style="color: var(--accent);"></i>
            Auxiliar Bancario
        </h2>
        <p style="color: var(--text-muted); margin-top: 0.25rem;">
            Registra y administra todos los movimientos bancarios
        </p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
        @php
            $totalIngresos = \App\Models\Movimiento::whereHas('tipoMovimiento', function($q) {
                $q->where('tipo', 'ingreso');
            })->sum('monto');
            $totalEgresos = \App\Models\Movimiento::whereHas('tipoMovimiento', function($q) {
                $q->where('tipo', 'egreso');
            })->sum('monto');
            $balance = $totalIngresos - $totalEgresos;
            $movimientosHoy = \App\Models\Movimiento::whereDate('fecha', today())->count();
        @endphp
        
        <div class="gray-card" style="border-left: 4px solid #22c55e; padding: 1rem;">
            <div class="text-center">
                <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 0.5rem;">
                    <i class="fas fa-arrow-up" style="color: #22c55e; font-size: 1.25rem; margin-right: 0.5rem;"></i>
                    <span style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500; text-transform: uppercase;">Ingresos</span>
                </div>
                <p style="color: #22c55e; font-size: 1.75rem; font-weight: 700; margin: 0;">${{ number_format($totalIngresos, 0) }}</p>
            </div>
        </div>
        
        <div class="gray-card" style="border-left: 4px solid #ef4444; padding: 1rem;">
            <div class="text-center">
                <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 0.5rem;">
                    <i class="fas fa-arrow-down" style="color: #ef4444; font-size: 1.25rem; margin-right: 0.5rem;"></i>
                    <span style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500; text-transform: uppercase;">Egresos</span>
                </div>
                <p style="color: #ef4444; font-size: 1.75rem; font-weight: 700; margin: 0;">${{ number_format($totalEgresos, 0) }}</p>
            </div>
        </div>
        
        <div class="gray-card" style="border-left: 4px solid var(--accent); padding: 1rem;">
            <div class="text-center">
                <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 0.5rem;">
                    <i class="fas fa-balance-scale" style="color: var(--accent); font-size: 1.25rem; margin-right: 0.5rem;"></i>
                    <span style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500; text-transform: uppercase;">Balance</span>
                </div>
                <p style="color: var(--text-primary); font-size: 1.75rem; font-weight: 700; margin: 0;">${{ number_format($balance, 0) }}</p>
            </div>
        </div>
        
        <div class="gray-card" style="border-left: 4px solid var(--primary); padding: 1rem;">
            <div class="text-center">
                <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 0.5rem;">
                    <i class="fas fa-calendar-day" style="color: var(--primary); font-size: 1.25rem; margin-right: 0.5rem;"></i>
                    <span style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500; text-transform: uppercase;">Hoy</span>
                </div>
                <p style="color: var(--text-primary); font-size: 1.75rem; font-weight: 700; margin: 0;">{{ $movimientosHoy }}</p>
            </div>
        </div>
    </div>

    <!-- Acciones -->
    <div class="flex justify-between items-center mb-4">
        <div class="flex gap-2">
            <a href="{{ url('/movimientos/create') }}" class="btn-gray">
                <i class="fas fa-plus mr-2"></i>
                Nuevo Movimiento
            </a>
            <a href="{{ url('/movimientos-multiple/create') }}" class="btn-gray-outline">
                <i class="fas fa-layer-group mr-2"></i>
                Múltiples
            </a>
        </div>
    </div>

    <!-- Opciones de Vista -->
    <div class="gray-card mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h3 style="color: var(--text-primary); font-weight: 600; margin-bottom: 0.5rem;">
                    <i class="fas fa-cog mr-2"></i>Opciones de Vista
                </h3>
                <p style="color: var(--text-muted); font-size: 0.875rem;">
                    Configura cómo deseas visualizar los datos en la tabla
                </p>
            </div>
            <div style="display: flex; gap: 2rem; align-items: center;">
                <label class="flex items-center" style="font-size: 0.875rem;">
                    <input type="checkbox" id="iva_desglosado" class="mr-2" style="width: 16px; height: 16px;" onchange="toggleIVAColumns(this)">
                    <span style="color: var(--text-primary);">IVA Desglosado</span>
                </label>
                <button onclick="clearAllFilters()" class="btn-gray-outline" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                    <i class="fas fa-times mr-1"></i>
                    Limpiar Filtros
                </button>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="gray-card">
        @php
            $movimientos = \App\Models\Movimiento::with(['cuentaBancaria', 'tipoMovimiento'])
                ->orderBy('fecha', 'desc')
                ->paginate(15);
        @endphp

        @if($movimientos->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table" id="tablaMovimientos">
                    <thead>
                        <tr>
                            <th class="sortable" onclick="sortTable(0)" style="cursor: pointer; position: relative;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>ID</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="0" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable(1)" style="cursor: pointer;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>Fecha</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="1" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable(2)" style="cursor: pointer;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>Cuenta</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="2" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable(3)" style="cursor: pointer;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>Clase</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="3" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable(4)" style="cursor: pointer;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>Categoría</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="4" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable(5)" style="cursor: pointer;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>Tipo</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="5" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable(6)" style="cursor: pointer;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>Descripción</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="6" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable(7)" style="cursor: pointer;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>Cliente</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="7" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable(8)" style="cursor: pointer;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>Inmueble</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="8" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable(9)" style="cursor: pointer;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>Referencia</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="9" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th class="columna-monto sortable" onclick="sortTable(10)" style="cursor: pointer;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>Monto</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="10" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th class="columna-neto sortable" onclick="sortTable(11)" style="display: none; cursor: pointer;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>Neto</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="11" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th class="columna-iva sortable" onclick="sortTable(12)" style="display: none; cursor: pointer;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>IVA</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="12" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th class="columna-total sortable" onclick="sortTable(13)" style="display: none; cursor: pointer;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>Total</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="13" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable(14)" style="cursor: pointer;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span>Saldo</span>
                                        <i class="fas fa-sort" style="opacity: 0.5; font-size: 0.75rem;"></i>
                                    </div>
                                    <input type="text" placeholder="Filtrar..." class="column-filter" data-column="14" style="font-size: 0.75rem; padding: 0.25rem; border: 1px solid var(--border-primary); border-radius: 4px; background: var(--bg-secondary);" onclick="event.stopPropagation()">
                                </div>
                            </th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($movimientos as $movimiento)
                            @php
                                // Cálculo de IVA (16%)
                                $montoTotal = $movimiento->monto ?? 0;
                                $montoNeto = $montoTotal / 1.16;
                                $montoIVA = $montoTotal - $montoNeto;
                            @endphp
                            <tr>
                                <td>{{ $movimiento->id }}</td>
                                <td>{{ $movimiento->fecha ? \Carbon\Carbon::parse($movimiento->fecha)->format('d/m/Y') : 'N/A' }}</td>
                                <td>
                                    <span class="badge-gray">
                                        {{ $movimiento->cuentaBancaria->nombre ?? 'Sin cuenta' }}
                                    </span>
                                </td>
                                <td>
                                    <span style="font-size: 0.813rem; color: var(--text-muted);">
                                        {{ $movimiento->clase ?? 'Operativo' }}
                                    </span>
                                </td>
                                <td>
                                    <span style="font-size: 0.813rem; color: var(--text-muted);">
                                        {{ $movimiento->categoria ?? 'General' }}
                                    </span>
                                </td>
                                <td>
                                    @if(optional($movimiento->tipoMovimiento)->tipo == 'ingreso')
                                        <span style="color: #22c55e; font-weight: 500;">
                                            <i class="fas fa-arrow-up mr-1"></i>
                                            {{ $movimiento->tipoMovimiento->nombre ?? 'N/A' }}
                                        </span>
                                    @else
                                        <span style="color: #ef4444; font-weight: 500;">
                                            <i class="fas fa-arrow-down mr-1"></i>
                                            {{ $movimiento->tipoMovimiento->nombre ?? 'N/A' }}
                                        </span>
                                    @endif
                                </td>
                                <td>{{ Str::limit($movimiento->descripcion ?? 'Sin descripción', 25) }}</td>
                                <td>
                                    <span style="font-size: 0.813rem;">
                                        {{ $movimiento->cliente ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <span style="font-size: 0.813rem;">
                                        {{ $movimiento->inmueble ?? '-' }}
                                    </span>
                                </td>
                                <td>{{ $movimiento->numero_referencia ?? '-' }}</td>
                                <td class="columna-monto" style="font-weight: 600; color: {{ optional($movimiento->tipoMovimiento)->tipo == 'ingreso' ? '#22c55e' : '#ef4444' }};">
                                    ${{ number_format($montoTotal, 2) }}
                                </td>
                                <td class="columna-neto" style="display: none; font-weight: 500; color: var(--text-primary);">
                                    ${{ number_format($montoNeto, 2) }}
                                </td>
                                <td class="columna-iva" style="display: none; font-weight: 500; color: #f59e0b;">
                                    ${{ number_format($montoIVA, 2) }}
                                </td>
                                <td class="columna-total" style="display: none; font-weight: 600; color: {{ optional($movimiento->tipoMovimiento)->tipo == 'ingreso' ? '#22c55e' : '#ef4444' }};">
                                    ${{ number_format($montoTotal, 2) }}
                                </td>
                                <td style="font-weight: 600; color: var(--text-primary);">
                                    ${{ number_format($movimiento->saldo_posterior ?? 0, 2) }}
                                </td>
                                <td class="actions">
                                    <div class="flex gap-2">
                                        <button onclick="crudManager.showDetails('movimiento', '{{ $movimiento->id }}')" 
                                                class="text-blue-600 hover:text-blue-800"
                                                title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="crudManager.showDetails('movimiento', '{{ $movimiento->id }}'); setTimeout(() => crudManager.enableEdit(), 100);" 
                                                class="text-green-600 hover:text-green-800"
                                                title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="crudManager.confirmDelete('movimiento', '{{ $movimiento->id }}')"
                                                class="delete-btn text-red-600 hover:text-red-800"
                                                data-id="{{ $movimiento->id }}"
                                                title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-primary);">
                {{ $movimientos->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 4rem 0; color: var(--text-muted);">
                <i class="fas fa-inbox" style="font-size: 4rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                <p style="font-size: 1.125rem;">No hay movimientos registrados</p>
                <a href="{{ url('/movimientos/create') }}" class="btn-gray" style="margin-top: 1rem; display: inline-block;">
                    <i class="fas fa-plus mr-2"></i>
                    Crear Primer Movimiento
                </a>
            </div>
        @endif
    </div>

    <!-- Botón Flotante -->
    <div style="position: fixed; bottom: 30px; right: 30px; z-index: 1000;">
        <a href="{{ url('/movimientos/create') }}" 
           style="display: flex; align-items: center; justify-content: center; width: 60px; height: 60px; background: linear-gradient(135deg, var(--accent), var(--primary)); color: white; border-radius: 50%; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); text-decoration: none; transition: all 0.3s ease; border: none;"
           onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 6px 20px rgba(0, 0, 0, 0.25)'"
           onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 12px rgba(0, 0, 0, 0.15)'"
           title="Nuevo Movimiento">
            <i class="fas fa-plus" style="font-size: 1.5rem;"></i>
        </a>
    </div>
@endsection

@push('scripts')
<script>
    // Función para alternar columnas de IVA
    function toggleIVAColumns(checkbox) {
        const columnaMonto = document.querySelectorAll('.columna-monto');
        const columnaNeto = document.querySelectorAll('.columna-neto');
        const columnaIVA = document.querySelectorAll('.columna-iva');
        const columnaTotal = document.querySelectorAll('.columna-total');
        
        if (checkbox.checked) {
            // Ocultar columna de monto simple
            columnaMonto.forEach(col => col.style.display = 'none');
            // Mostrar columnas de IVA desglosado
            columnaNeto.forEach(col => col.style.display = '');
            columnaIVA.forEach(col => col.style.display = '');
            columnaTotal.forEach(col => col.style.display = '');
        } else {
            // Mostrar columna de monto simple
            columnaMonto.forEach(col => col.style.display = '');
            // Ocultar columnas de IVA desglosado
            columnaNeto.forEach(col => col.style.display = 'none');
            columnaIVA.forEach(col => col.style.display = 'none');
            columnaTotal.forEach(col => col.style.display = 'none');
        }
    }
    
    // Función para ordenar la tabla
    let sortDirection = {};
    
    function sortTable(columnIndex) {
        const table = document.getElementById('tablaMovimientos');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const header = table.querySelectorAll('th')[columnIndex];
        
        // Cambiar dirección de ordenamiento
        if (!sortDirection[columnIndex]) {
            sortDirection[columnIndex] = 'asc';
        } else {
            sortDirection[columnIndex] = sortDirection[columnIndex] === 'asc' ? 'desc' : 'asc';
        }
        
        // Actualizar iconos
        table.querySelectorAll('th i').forEach(icon => {
            icon.className = 'fas fa-sort';
            icon.style.opacity = '0.5';
        });
        
        const icon = header.querySelector('i');
        if (sortDirection[columnIndex] === 'asc') {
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
            
            // Manejar valores numéricos
            if (columnIndex === 0) { // ID
                aValue = parseInt(aValue) || 0;
                bValue = parseInt(bValue) || 0;
            } else if (columnIndex === 1) { // Fecha
                // Convertir fecha dd/mm/yyyy a objeto Date
                const [aDay, aMonth, aYear] = aValue.split('/');
                const [bDay, bMonth, bYear] = bValue.split('/');
                aValue = new Date(aYear, aMonth - 1, aDay);
                bValue = new Date(bYear, bMonth - 1, bDay);
            } else if (columnIndex >= 10 && columnIndex <= 14) { // Montos
                aValue = parseFloat(aValue.replace(/[$,]/g, '')) || 0;
                bValue = parseFloat(bValue.replace(/[$,]/g, '')) || 0;
            }
            
            if (sortDirection[columnIndex] === 'asc') {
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
    
    // Función para filtrar la tabla por columna
    function filterByColumn(columnIndex, value) {
        const table = document.getElementById('tablaMovimientos');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        rows.forEach(row => {
            const cellText = row.cells[columnIndex].textContent.toLowerCase();
            const searchValue = value.toLowerCase();
            
            if (searchValue === '' || cellText.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    // Aplicar filtros por columna en tiempo real
    document.addEventListener('DOMContentLoaded', function() {
        const ivaCheckbox = document.getElementById('iva_desglosado');
        if (ivaCheckbox && ivaCheckbox.checked) {
            toggleIVAColumns(ivaCheckbox);
        }
        
        // Agregar event listeners a todos los filtros de columna
        const columnFilters = document.querySelectorAll('.column-filter');
        columnFilters.forEach(filter => {
            filter.addEventListener('input', function() {
                const columnIndex = parseInt(this.dataset.column);
                const filterValue = this.value.toLowerCase();
                filterTableByColumn(columnIndex, filterValue);
            });
        });
    });
    
    // Función mejorada para filtrar por columna
    function filterTableByColumn(columnIndex, filterValue) {
        const table = document.getElementById('tablaMovimientos');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        rows.forEach(row => {
            if (row.cells[columnIndex]) {
                const cellText = row.cells[columnIndex].textContent.toLowerCase().trim();
                
                if (filterValue === '' || cellText.includes(filterValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
        
        // Actualizar contador de filas visibles
        const visibleRows = rows.filter(row => row.style.display !== 'none');
        updateRowCounter(visibleRows.length, rows.length);
    }
    
    // Función para mostrar contador de filas
    function updateRowCounter(visible, total) {
        let counter = document.getElementById('row-counter');
        if (!counter) {
            counter = document.createElement('div');
            counter.id = 'row-counter';
            counter.style.cssText = `
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: var(--accent);
                color: white;
                padding: 0.5rem 1rem;
                border-radius: 8px;
                font-size: 0.875rem;
                font-weight: 500;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                z-index: 1000;
            `;
            document.body.appendChild(counter);
        }
        counter.textContent = `${visible} de ${total} registros`;
        
        // Auto-ocultar después de 3 segundos si no hay filtros activos
        if (visible === total) {
            setTimeout(() => {
                if (counter && visible === total) {
                    counter.remove();
                }
            }, 3000);
        }
    }
    
    // Limpiar todos los filtros
    function clearAllFilters() {
        const columnFilters = document.querySelectorAll('.column-filter');
        columnFilters.forEach(filter => {
            filter.value = '';
        });
        
        const table = document.getElementById('tablaMovimientos');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        rows.forEach(row => {
            row.style.display = '';
        });
        
        const counter = document.getElementById('row-counter');
        if (counter) {
            counter.remove();
        }
    }
</script>
@endpush