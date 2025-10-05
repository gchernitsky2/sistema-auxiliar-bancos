@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Movimientos Múltiples';
    @endphp

    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                    <i class="fas fa-layer-group mr-2" style="color: var(--accent);"></i>
                    Registrar Movimientos Múltiples
                </h2>
                <p style="color: var(--text-muted); margin-top: 0.25rem;">
                    Registre varios movimientos bancarios de forma simultánea
                </p>
            </div>
            <a href="{{ url('/auxiliar-gray') }}" class="btn-gray-outline">
                <i class="fas fa-arrow-left mr-2"></i>
                Regresar
            </a>
        </div>
    </div>

    <!-- Configuración General -->
    <div class="gray-card mb-6">
        <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-cog mr-2" style="color: var(--accent);"></i>
            Configuración General
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="form-label">
                    <i class="fas fa-wallet mr-1"></i>
                    Cuenta Bancaria Predeterminada
                </label>
                <select id="cuenta_default" class="input-gray" onchange="aplicarCuentaATodos()">
                    <option value="">Seleccione una cuenta</option>
                    @php
                        $cuentaPrincipal = \App\Models\CuentaBancaria::where('es_principal', true)->first();
                        $cuentas = \App\Models\CuentaBancaria::with('banco')->get();
                    @endphp
                    @foreach($cuentas as $cuenta)
                        <option value="{{ $cuenta->id }}" {{ $cuentaPrincipal && $cuentaPrincipal->id == $cuenta->id ? 'selected' : '' }}>
                            {{ $cuenta->nombre }} - {{ $cuenta->banco->nombre ?? 'Sin banco' }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="form-label">
                    <i class="fas fa-calendar mr-1"></i>
                    Fecha Predeterminada
                </label>
                <input type="date" id="fecha_default" class="input-gray" value="{{ date('Y-m-d') }}" onchange="aplicarFechaATodos()">
            </div>
            
            <div>
                <label class="form-label">
                    <i class="fas fa-layer-group mr-1"></i>
                    Clase Predeterminada
                </label>
                <select id="clase_default" class="input-gray" onchange="aplicarClaseATodos()">
                    <option value="operativo">Operativo</option>
                    <option value="administrativo">Administrativo</option>
                    <option value="financiero">Financiero</option>
                </select>
            </div>
            
            <div>
                <label class="form-label">
                    <i class="fas fa-plus mr-1"></i>
                    Número de Movimientos
                </label>
                <input type="number" id="num_movimientos" class="input-gray" value="3" min="1" max="20" onchange="actualizarFilas()">
            </div>
        </div>
    </div>

    <!-- Tabla de Movimientos -->
    <form action="{{ url('/movimientos/multiple') }}" method="POST">
        @csrf
        
        <div class="gray-card mb-6">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-list mr-2" style="color: var(--accent);"></i>
                Detalle de Movimientos
            </h3>
            
            <div class="overflow-x-auto">
                <table class="gray-table" id="tabla-movimientos">
                    <thead>
                        <tr>
                            <th width="30">#</th>
                            <th width="100">Fecha</th>
                            <th width="150">Cuenta</th>
                            <th width="120">Tipo</th>
                            <th width="200">Descripción</th>
                            <th width="100">Referencia</th>
                            <th width="100">Monto</th>
                            <th width="100">Categoría</th>
                            <th width="100">Cliente</th>
                            <th width="50">Acción</th>
                        </tr>
                    </thead>
                    <tbody id="movimientos-tbody">
                        <!-- Las filas se generarán dinámicamente -->
                    </tbody>
                    <tfoot>
                        <tr style="background: var(--bg-tertiary);">
                            <td colspan="6" style="text-align: right; font-weight: 600;">TOTALES:</td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <span style="color: #22c55e; font-weight: 600;">
                                        Ingresos: $<span id="total-ingresos">0.00</span>
                                    </span>
                                    <span style="color: #ef4444; font-weight: 600;">
                                        Egresos: $<span id="total-egresos">0.00</span>
                                    </span>
                                    <span style="color: var(--text-primary); font-weight: 700;">
                                        Balance: $<span id="total-balance">0.00</span>
                                    </span>
                                </div>
                            </td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="mt-4 flex justify-between">
                <button type="button" onclick="agregarFila()" class="btn-gray-outline">
                    <i class="fas fa-plus mr-2"></i>
                    Agregar Fila
                </button>
                
                <div class="flex gap-2">
                    <button type="button" onclick="limpiarTodo()" class="btn-gray-outline">
                        <i class="fas fa-trash mr-2"></i>
                        Limpiar Todo
                    </button>
                    <button type="button" onclick="importarCSV()" class="btn-gray-outline">
                        <i class="fas fa-file-csv mr-2"></i>
                        Importar CSV
                    </button>
                </div>
            </div>
        </div>

        <!-- Opciones Especiales -->
        <div class="gray-card mb-6" style="background: var(--bg-tertiary);">
            <h4 class="text-md font-semibold mb-3" style="color: var(--text-primary);">
                <i class="fas fa-check-square mr-2" style="color: var(--accent);"></i>
                Aplicar a Todos los Movimientos
            </h4>
            <div class="flex gap-6">
                <label class="flex items-center">
                    <input type="checkbox" name="todos_www" class="mr-2">
                    <span style="color: var(--text-primary);">Marcar todos como WWW</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="todos_requieren_factura" class="mr-2">
                    <span style="color: var(--text-primary);">Todos requieren factura</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="calcular_iva_automatico" class="mr-2" checked>
                    <span style="color: var(--text-primary);">Calcular IVA automáticamente</span>
                </label>
            </div>
        </div>

        <!-- Botones -->
        <div class="flex justify-end gap-3">
            <button type="button" onclick="window.history.back()" class="btn-gray-outline">
                <i class="fas fa-times mr-2"></i>
                Cancelar
            </button>
            <button type="button" onclick="validarYEnviar()" class="btn-gray">
                <i class="fas fa-save mr-2"></i>
                Guardar Todos los Movimientos
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    let numFilas = 0;
    const tiposMovimiento = @json(\App\Models\TipoMovimiento::all());
    const cuentas = @json($cuentas);
    
    function agregarFila() {
        numFilas++;
        const tbody = document.getElementById('movimientos-tbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${numFilas}</td>
            <td><input type="date" name="movimientos[${numFilas}][fecha]" class="input-gray input-sm" value="${document.getElementById('fecha_default').value}"></td>
            <td>
                <select name="movimientos[${numFilas}][cuenta_id]" class="input-gray input-sm">
                    ${cuentas.map(c => `<option value="${c.id}" ${c.id == document.getElementById('cuenta_default').value ? 'selected' : ''}>${c.nombre}</option>`).join('')}
                </select>
            </td>
            <td>
                <select name="movimientos[${numFilas}][tipo_id]" class="input-gray input-sm" onchange="actualizarTotales()">
                    <option value="">Seleccione</option>
                    ${tiposMovimiento.map(t => `<option value="${t.id}" data-tipo="${t.tipo}">${t.nombre}</option>`).join('')}
                </select>
            </td>
            <td><input type="text" name="movimientos[${numFilas}][descripcion]" class="input-gray input-sm" placeholder="Descripción"></td>
            <td><input type="text" name="movimientos[${numFilas}][referencia]" class="input-gray input-sm" placeholder="Ref"></td>
            <td><input type="number" name="movimientos[${numFilas}][monto]" class="input-gray input-sm monto-input" step="0.01" placeholder="0.00" onchange="actualizarTotales()"></td>
            <td>
                <select name="movimientos[${numFilas}][categoria]" class="input-gray input-sm">
                    <option value="general">General</option>
                    <option value="nomina">Nómina</option>
                    <option value="servicios">Servicios</option>
                    <option value="otros">Otros</option>
                </select>
            </td>
            <td><input type="text" name="movimientos[${numFilas}][cliente]" class="input-gray input-sm" placeholder="Cliente"></td>
            <td>
                <button type="button" onclick="eliminarFila(this)" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    }
    
    function eliminarFila(btn) {
        btn.closest('tr').remove();
        actualizarTotales();
        renumerarFilas();
    }
    
    function renumerarFilas() {
        const filas = document.querySelectorAll('#movimientos-tbody tr');
        filas.forEach((fila, index) => {
            fila.cells[0].textContent = index + 1;
        });
        numFilas = filas.length;
    }
    
    function actualizarTotales() {
        let totalIngresos = 0;
        let totalEgresos = 0;
        
        document.querySelectorAll('#movimientos-tbody tr').forEach(fila => {
            const tipoSelect = fila.querySelector('select[name*="[tipo_id]"]');
            const montoInput = fila.querySelector('input[name*="[monto]"]');
            
            if (tipoSelect && montoInput) {
                const tipo = tipoSelect.options[tipoSelect.selectedIndex]?.getAttribute('data-tipo');
                const monto = parseFloat(montoInput.value) || 0;
                
                if (tipo === 'ingreso') {
                    totalIngresos += monto;
                } else if (tipo === 'egreso') {
                    totalEgresos += monto;
                }
            }
        });
        
        document.getElementById('total-ingresos').textContent = totalIngresos.toFixed(2);
        document.getElementById('total-egresos').textContent = totalEgresos.toFixed(2);
        document.getElementById('total-balance').textContent = (totalIngresos - totalEgresos).toFixed(2);
    }
    
    function actualizarFilas() {
        const numDeseado = parseInt(document.getElementById('num_movimientos').value);
        const numActual = document.querySelectorAll('#movimientos-tbody tr').length;
        
        if (numDeseado > numActual) {
            for (let i = numActual; i < numDeseado; i++) {
                agregarFila();
            }
        } else if (numDeseado < numActual) {
            const filas = document.querySelectorAll('#movimientos-tbody tr');
            for (let i = numActual - 1; i >= numDeseado; i--) {
                filas[i].remove();
            }
            renumerarFilas();
        }
    }
    
    function aplicarCuentaATodos() {
        const cuenta = document.getElementById('cuenta_default').value;
        document.querySelectorAll('select[name*="[cuenta_id]"]').forEach(select => {
            select.value = cuenta;
        });
    }
    
    function aplicarFechaATodos() {
        const fecha = document.getElementById('fecha_default').value;
        document.querySelectorAll('input[name*="[fecha]"]').forEach(input => {
            input.value = fecha;
        });
    }
    
    function aplicarClaseATodos() {
        const clase = document.getElementById('clase_default').value;
        // Implementar si se agrega campo de clase a cada fila
    }
    
    function limpiarTodo() {
        if (confirm('¿Está seguro de limpiar todos los movimientos?')) {
            document.getElementById('movimientos-tbody').innerHTML = '';
            numFilas = 0;
            actualizarTotales();
        }
    }
    
    function validarYEnviar() {
        const filas = document.querySelectorAll('#movimientos-tbody tr');
        if (filas.length === 0) {
            alert('Debe agregar al menos un movimiento');
            return;
        }
        
        // Validar que todos los campos requeridos estén completos
        let valido = true;
        filas.forEach(fila => {
            const inputs = fila.querySelectorAll('input[required], select[required]');
            inputs.forEach(input => {
                if (!input.value) {
                    input.style.borderColor = '#ef4444';
                    valido = false;
                }
            });
        });
        
        if (!valido) {
            alert('Por favor complete todos los campos requeridos');
            return;
        }
        
        document.querySelector('form').submit();
    }
    
    // Inicializar con 3 filas
    document.addEventListener('DOMContentLoaded', () => {
        for (let i = 0; i < 3; i++) {
            agregarFila();
        }
    });
</script>

<style>
    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--text-secondary);
        font-size: 0.875rem;
        font-weight: 500;
    }
    
    .input-sm {
        padding: 0.375rem 0.75rem !important;
        font-size: 0.875rem !important;
    }
</style>
@endpush