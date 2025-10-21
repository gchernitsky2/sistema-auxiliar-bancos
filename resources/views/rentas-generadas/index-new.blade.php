@extends('layouts.app-gray')

@section('content')
<div class="content-header">
    <h1>Generación de Rentas Mensuales</h1>
    <p style="color: var(--text-muted); margin-top: 0.5rem;">Sistema simplificado para gestionar rentas</p>
</div>

<!-- Resumen -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
    <div class="gray-card" style="padding: 1.5rem; text-align: center; border-left: 4px solid #10b981;">
        <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.5rem;">GENERADAS</div>
        <div style="font-size: 2rem; font-weight: 700; color: #10b981;">${{ number_format($rentasGeneradas, 2) }}</div>
    </div>
    <div class="gray-card" style="padding: 1.5rem; text-align: center; border-left: 4px solid #2563eb;">
        <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.5rem;">PAGADAS</div>
        <div style="font-size: 2rem; font-weight: 700; color: #2563eb;">${{ number_format($rentasPagadas, 2) }}</div>
    </div>
    <div class="gray-card" style="padding: 1.5rem; text-align: center; border-left: 4px solid #f59e0b;">
        <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.5rem;">POR COBRAR</div>
        <div style="font-size: 2rem; font-weight: 700; color: #f59e0b;">${{ number_format($rentasPorPagar, 2) }}</div>
    </div>
</div>

<!-- Formulario para Nueva Renta -->
<div class="gray-card" style="margin-bottom: 1.5rem;">
    <div style="padding: 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1); background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0.05));">
        <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">
            <i class="fas fa-plus-circle"></i> Nueva Configuración de Renta
        </h3>
        <p style="font-size: 0.875rem; color: var(--text-muted); margin-top: 0.5rem;">Completa los datos y haz clic en "Agregar a la Lista"</p>
    </div>

    <div style="padding: 2rem;">
        <form id="formNuevaRenta" onsubmit="event.preventDefault(); return false;" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
            @csrf

            <!-- Inquilino -->
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-primary);">
                    Inquilino *
                </label>
                <input type="text" list="inquilinos-list" id="inquilino" name="inquilino" required
                       placeholder="Selecciona o escribe un inquilino"
                       style="width: 100%; padding: 0.75rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.5rem; color: #000000; font-size: 1rem;">
                <datalist id="inquilinos-list">
                    @foreach($inquilinos as $inq)
                        <option value="{{ $inq->nombre }}">
                    @endforeach
                </datalist>
            </div>

            <!-- Propiedad -->
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-primary);">
                    Propiedad *
                </label>
                <input type="text" list="propiedades-list" id="propiedad" name="propiedad" required
                       placeholder="Selecciona o escribe una propiedad"
                       style="width: 100%; padding: 0.75rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.5rem; color: #000000; font-size: 1rem;">
                <datalist id="propiedades-list">
                    @foreach($propiedades as $prop)
                        <option value="{{ $prop->nombre }}">
                    @endforeach
                </datalist>
            </div>

            <!-- Renta Neto -->
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-primary);">
                    Renta Neto
                </label>
                <div style="position: relative;">
                    <input type="number" step="0.01" id="rentaNeto" name="renta_neto" placeholder="0.00"
                           style="width: 100%; padding: 0.75rem; padding-right: 4rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.5rem; color: #000000; font-size: 1rem; font-weight: 600;">
                    <button type="button" onclick="calcularTotal()"
                            style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); padding: 0.5rem 0.75rem; background: #10b981; color: white; border: none; border-radius: 0.375rem; font-size: 0.75rem; cursor: pointer;">
                        <i class="fas fa-calculator"></i>
                    </button>
                </div>
            </div>

            <!-- IVA Checkbox -->
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-primary);">
                    ¿Incluye IVA?
                </label>
                <label style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: rgba(255,255,255,0.05); border-radius: 0.5rem; cursor: pointer;">
                    <input type="checkbox" id="incluyeIva" name="incluye_iva" checked
                           style="width: 24px; height: 24px; cursor: pointer; accent-color: #10b981; border-radius: 2px;">
                    <span style="font-size: 0.875rem; color: var(--text-muted);">Sí, incluir IVA</span>
                </label>
            </div>

            <!-- IVA % -->
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-primary);">
                    IVA %
                </label>
                <input type="number" step="0.01" id="ivaPorcentaje" name="iva_porcentaje" value="16"
                       style="width: 100%; padding: 0.75rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.5rem; color: #000000; font-size: 1rem; text-align: center; font-weight: 600;">
            </div>

            <!-- IVA Monto -->
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-primary);">
                    IVA $
                </label>
                <div id="ivaMonto" style="padding: 0.75rem; background: rgba(245, 158, 11, 0.1); border: 2px solid #f59e0b; border-radius: 0.5rem; color: #f59e0b; font-size: 1.25rem; font-weight: 700; text-align: center;">
                    $0.00
                </div>
            </div>

            <!-- Renta Total -->
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-primary);">
                    Renta Total
                </label>
                <div style="position: relative;">
                    <input type="number" step="0.01" id="rentaTotal" name="renta_total" placeholder="0.00"
                           style="width: 100%; padding: 0.75rem; padding-right: 4rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.5rem; color: #000000; font-size: 1rem; font-weight: 700;">
                    <button type="button" onclick="calcularNeto()"
                            style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); padding: 0.5rem 0.75rem; background: #8b5cf6; color: white; border: none; border-radius: 0.375rem; font-size: 0.75rem; cursor: pointer;">
                        <i class="fas fa-calculator"></i>
                    </button>
                </div>
            </div>

            <!-- Día de Pago -->
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-primary);">
                    Día de Pago
                </label>
                <input type="number" min="1" max="31" id="diaPago" name="dia_pago" value="10"
                       style="width: 100%; padding: 0.75rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.5rem; color: #000000; font-size: 1rem; text-align: center; font-weight: 600;">
            </div>

            <!-- Próxima Fecha de Pago -->
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-primary);">
                    Próxima Fecha de Pago
                </label>
                <input type="date" id="proximaFecha" name="proxima_fecha_pago"
                       style="width: 100%; padding: 0.75rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.5rem; color: #000000; font-size: 1rem; color-scheme: light;">
            </div>

            <!-- Botones -->
            <div style="grid-column: 1 / -1; display: flex; gap: 1rem; justify-content: flex-end; margin-top: 1rem;">
                <button type="button" onclick="limpiarFormulario()"
                        style="padding: 0.75rem 2rem; background: rgba(255,255,255,0.1); color: var(--text-primary); border: 2px solid rgba(255,255,255,0.2); border-radius: 0.5rem; font-weight: 600; cursor: pointer; font-size: 1rem;">
                    <i class="fas fa-eraser"></i> Limpiar
                </button>
                <button type="button" onclick="agregarRenta()"
                        style="padding: 0.75rem 2rem; background: #10b981; color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; font-size: 1rem; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.3);">
                    <i class="fas fa-plus-circle"></i> Agregar a la Lista
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Rentas Configuradas -->
<div class="gray-card">
    <div style="padding: 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1); display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">
                <i class="fas fa-list"></i> Rentas Configuradas
            </h3>
            <p style="font-size: 0.875rem; color: var(--text-muted); margin-top: 0.5rem;">
                Configuraciones guardadas que se generarán automáticamente
            </p>
        </div>
        <form action="{{ route('rentas.generar') }}" method="POST" style="display: inline;">
            @csrf
            <input type="hidden" name="mes" value="{{ now()->addMonth()->month }}">
            <input type="hidden" name="año" value="{{ now()->addMonth()->year }}">
            <button type="submit" style="padding: 0.75rem 2rem; background: #2563eb; color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; font-size: 1rem; box-shadow: 0 4px 6px rgba(37, 99, 235, 0.3);">
                <i class="fas fa-calendar-plus"></i> Generar Rentas del Siguiente Mes
            </button>
        </form>
    </div>

    <div class="table-container">
        <table class="gray-table">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Inquilino</th>
                    <th>Propiedad</th>
                    <th style="text-align: right;">Neto</th>
                    <th style="text-align: center; width: 80px;">IVA</th>
                    <th style="text-align: right;">IVA %</th>
                    <th style="text-align: right;">IVA $</th>
                    <th style="text-align: right;">Total</th>
                    <th style="text-align: center;">Día Pago</th>
                    <th>Próx. Fecha</th>
                    <th style="width: 100px;">Acciones</th>
                </tr>
            </thead>
            <tbody id="listaRentas">
                @php
                    $propiedadesOcupadas = App\Models\Propiedad::where('estado_ocupacion', 'ocupada')
                        ->with('inquilino')
                        ->get();
                @endphp
                @foreach($propiedadesOcupadas as $index => $propiedad)
                @php
                    $inquilino = $propiedad->inquilino;
                    $incluyeIva = $propiedad->incluye_iva ?? true;
                    $rentaNeto = $propiedad->renta_neto ?? $propiedad->precio_renta ?? 0;
                    $ivaPorcentaje = $propiedad->iva_porcentaje ?? 16;
                    $ivaMonto = $incluyeIva ? ($rentaNeto * $ivaPorcentaje) / 100 : 0;
                    $rentaTotal = $incluyeIva ? $rentaNeto + $ivaMonto : $rentaNeto;
                    $diaPago = $propiedad->dia_pago ?? 10;
                    $proximaFecha = $propiedad->proxima_fecha_pago ?? now()->addMonth()->setDay($diaPago);
                @endphp
                <tr>
                    <td style="text-align: center; font-weight: 600;">{{ $index + 1 }}</td>
                    <td style="font-weight: 600;">{{ $inquilino->nombre ?? 'Sin inquilino' }}</td>
                    <td>{{ $propiedad->nombre }}</td>
                    <td style="text-align: right; font-weight: 600;">${{ number_format($rentaNeto, 2) }}</td>
                    <td style="text-align: center;">
                        @if($incluyeIva)
                            <span style="color: #10b981; font-size: 1.25rem;"><i class="fas fa-check-circle"></i></span>
                        @else
                            <span style="color: var(--text-muted); font-size: 1.25rem;"><i class="fas fa-times-circle"></i></span>
                        @endif
                    </td>
                    <td style="text-align: right;">{{ number_format($ivaPorcentaje, 0) }}%</td>
                    <td style="text-align: right; color: #f59e0b; font-weight: 600;">${{ number_format($ivaMonto, 2) }}</td>
                    <td style="text-align: right; font-weight: 700; font-size: 1.1rem;">${{ number_format($rentaTotal, 2) }}</td>
                    <td style="text-align: center; font-weight: 600;">{{ $diaPago }}</td>
                    <td>{{ \Carbon\Carbon::parse($proximaFecha)->format('d-M-Y') }}</td>
                    <td style="text-align: center;">
                        <button onclick="eliminarRenta({{ $propiedad->id }})"
                                style="padding: 0.5rem; background: #ef4444; color: white; border: none; border-radius: 0.375rem; cursor: pointer;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Rentas Generadas del Mes Actual -->
<div class="gray-card" style="margin-top: 1.5rem;">
    <div style="padding: 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
        <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">
            <i class="fas fa-calendar-check"></i> Rentas Generadas del Mes Actual
        </h3>
    </div>
    <div class="table-container">
        <table class="gray-table">
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th style="text-align: right;">Monto</th>
                    <th>Vencimiento</th>
                    <th style="text-align: center;">Estado</th>
                    <th style="text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rentasMes as $renta)
                <tr>
                    <td>{{ $renta->descripcion }}</td>
                    <td style="text-align: right; font-weight: 700; font-size: 1.1rem;">${{ number_format($renta->monto, 2) }}</td>
                    <td>{{ $renta->fecha_vencimiento->format('d-M-Y') }}</td>
                    <td style="text-align: center;">
                        <span class="status-badge {{ $renta->estado == 'pagado' ? 'success' : ($renta->estado == 'vencido' ? 'danger' : 'warning') }}">
                            {{ ucfirst($renta->estado) }}
                        </span>
                    </td>
                    <td style="text-align: center;">
                        @if($renta->estado != 'pagado')
                        <button onclick="marcarPagada({{ $renta->id }})"
                                style="padding: 0.5rem 1rem; background: #10b981; color: white; border: none; border-radius: 0.375rem; cursor: pointer;">
                            <i class="fas fa-check"></i> Marcar Pagada
                        </button>
                        @else
                        <span style="color: #10b981; font-weight: 600;"><i class="fas fa-check-circle"></i> Pagada</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                        No hay rentas generadas para este mes
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal para Marcar Pagada -->
<div id="pagoModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 1000; justify-content: center; align-items: center;">
    <div class="gray-card" style="width: 500px; max-width: 90%; padding: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem;">Marcar Renta como Pagada</h3>
        <form id="pagoForm" method="POST">
            @csrf
            @method('POST')
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--text-muted);">Cuenta Bancaria</label>
                <select name="cuenta_bancaria_id" required style="width: 100%; padding: 0.75rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-size: 0.875rem;">
                    @foreach($cuentasBancarias as $cuenta)
                    <option value="{{ $cuenta->id }}">{{ $cuenta->nombre }} - {{ $cuenta->numero_cuenta }}</option>
                    @endforeach
                </select>
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--text-muted);">Fecha de Pago</label>
                <input type="date" name="fecha_pago" required value="{{ date('Y-m-d') }}" style="width: 100%; padding: 0.75rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-size: 0.875rem; color-scheme: light;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--text-muted);">Notas (opcional)</label>
                <textarea name="notas" rows="3" style="width: 100%; padding: 0.75rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-size: 0.875rem;"></textarea>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="button" onclick="cerrarModal()" style="flex: 1; padding: 0.75rem; background: rgba(255,255,255,0.1); color: var(--text-primary); border: none; border-radius: 0.375rem; cursor: pointer;">
                    Cancelar
                </button>
                <button type="submit" style="flex: 1; padding: 0.75rem; background: #10b981; color: white; border: none; border-radius: 0.375rem; font-weight: 600; cursor: pointer;">
                    Guardar Pago
                </button>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
<div style="position: fixed; top: 20px; right: 20px; background: #10b981; color: white; padding: 1rem 1.5rem; border-radius: 0.5rem; z-index: 1001; box-shadow: 0 4px 6px rgba(0,0,0,0.3);">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

<script>
// Prevenir que Enter envíe el formulario en CUALQUIER input
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formNuevaRenta');
    const inputs = form.querySelectorAll('input');

    inputs.forEach(input => {
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
        });
    });
});

// Función para calcular el Total desde el Neto
function calcularTotal() {
    const inputNeto = document.getElementById('rentaNeto');
    const inputTotal = document.getElementById('rentaTotal');

    const neto = parseFloat(inputNeto.value) || 0;
    const ivaPorcentaje = parseFloat(document.getElementById('ivaPorcentaje').value) || 0;
    const incluyeIva = document.getElementById('incluyeIva').checked;

    console.log('Calculando Total desde Neto:', neto);

    if (neto > 0) {
        if (incluyeIva) {
            const ivaMonto = (neto * ivaPorcentaje) / 100;
            const total = neto + ivaMonto;

            document.getElementById('ivaMonto').textContent = '$' + ivaMonto.toFixed(2);
            inputTotal.value = total.toFixed(2);
        } else {
            document.getElementById('ivaMonto').textContent = '$0.00';
            inputTotal.value = neto.toFixed(2);
        }
        console.log('Total calculado:', inputTotal.value);
    }
}

// Función para calcular el Neto desde el Total
function calcularNeto() {
    const inputNeto = document.getElementById('rentaNeto');
    const inputTotal = document.getElementById('rentaTotal');

    const total = parseFloat(inputTotal.value) || 0;
    const ivaPorcentaje = parseFloat(document.getElementById('ivaPorcentaje').value) || 0;
    const incluyeIva = document.getElementById('incluyeIva').checked;

    console.log('Calculando Neto desde Total:', total);

    if (total > 0) {
        if (incluyeIva) {
            const neto = total / (1 + (ivaPorcentaje / 100));
            const ivaMonto = total - neto;

            inputNeto.value = neto.toFixed(2);
            document.getElementById('ivaMonto').textContent = '$' + ivaMonto.toFixed(2);
        } else {
            inputNeto.value = total.toFixed(2);
            document.getElementById('ivaMonto').textContent = '$0.00';
        }
        console.log('Neto calculado:', inputNeto.value);
    }
}

// Función para agregar renta
async function agregarRenta() {
    const inquilino = document.getElementById('inquilino').value;
    const propiedad = document.getElementById('propiedad').value;
    const rentaNeto = parseFloat(document.getElementById('rentaNeto').value) || 0;
    const rentaTotal = parseFloat(document.getElementById('rentaTotal').value) || 0;
    const ivaPorcentaje = parseFloat(document.getElementById('ivaPorcentaje').value) || 16;
    const incluyeIva = document.getElementById('incluyeIva').checked;
    const diaPago = parseInt(document.getElementById('diaPago').value) || 10;
    const proximaFecha = document.getElementById('proximaFecha').value;

    if (!inquilino || !propiedad) {
        alert('Por favor completa Inquilino y Propiedad');
        return;
    }

    if (rentaNeto <= 0 && rentaTotal <= 0) {
        alert('Por favor ingresa un monto válido');
        return;
    }

    try {
        const response = await fetch('{{ route("rentas.crear-cliente-propiedad") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                cliente_nombre: inquilino,
                propiedad_nombre: propiedad,
                renta_neto: rentaNeto,
                iva_porcentaje: ivaPorcentaje,
                incluye_iva: incluyeIva,
                renta_total: rentaTotal,
                dia_pago: diaPago,
                proxima_fecha_pago: proximaFecha
            })
        });

        const data = await response.json();

        if (data.success) {
            mostrarMensaje('Renta agregada exitosamente', 'success');
            limpiarFormulario();
            setTimeout(() => location.reload(), 1500);
        } else {
            alert(data.message || 'Error al agregar la renta');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error de conexión');
    }
}

// Función para limpiar formulario
function limpiarFormulario() {
    document.getElementById('formNuevaRenta').reset();
    document.getElementById('ivaMonto').textContent = '$0.00';
    document.getElementById('ivaPorcentaje').value = '16';
    document.getElementById('diaPago').value = '10';
}

// Función para eliminar renta
async function eliminarRenta(id) {
    if (!confirm('¿Estás seguro de eliminar esta configuración de renta?')) return;

    // Aquí puedes implementar la eliminación
    alert('Función de eliminación pendiente de implementar');
}

// Modal functions
function marcarPagada(id) {
    document.getElementById('pagoForm').action = `/rentas/${id}/marcar-pagada`;
    document.getElementById('pagoModal').style.display = 'flex';
}

function cerrarModal() {
    document.getElementById('pagoModal').style.display = 'none';
}

function mostrarMensaje(mensaje, tipo) {
    const div = document.createElement('div');
    div.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #10b981; color: white; padding: 1rem 1.5rem; border-radius: 0.5rem; z-index: 1001; box-shadow: 0 4px 6px rgba(0,0,0,0.3);';
    div.innerHTML = '<i class="fas fa-check-circle"></i> ' + mensaje;
    document.body.appendChild(div);
    setTimeout(() => {
        div.style.opacity = '0';
        div.style.transition = 'opacity 0.5s';
        setTimeout(() => div.remove(), 500);
    }, 3000);
}

// Auto-cerrar mensaje de éxito
setTimeout(() => {
    const successMsg = document.querySelector('[style*="position: fixed"]');
    if (successMsg && successMsg.textContent.includes('éxito')) {
        successMsg.style.opacity = '0';
        successMsg.style.transition = 'opacity 0.5s';
        setTimeout(() => successMsg.style.display = 'none', 500);
    }
}, 3000);

// Actualizar fecha automáticamente al cambiar día de pago
document.getElementById('diaPago').addEventListener('change', function() {
    const dia = parseInt(this.value);
    if (dia >= 1 && dia <= 31) {
        const siguienteMes = new Date();
        siguienteMes.setMonth(siguienteMes.getMonth() + 1);
        siguienteMes.setDate(dia);
        document.getElementById('proximaFecha').valueAsDate = siguienteMes;
    }
});

// Inicializar fecha
document.addEventListener('DOMContentLoaded', function() {
    const siguienteMes = new Date();
    siguienteMes.setMonth(siguienteMes.getMonth() + 1);
    siguienteMes.setDate(10);
    document.getElementById('proximaFecha').valueAsDate = siguienteMes;
});
</script>
@endsection
