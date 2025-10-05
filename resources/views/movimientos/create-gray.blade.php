@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Nuevo Movimiento';
    @endphp

    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                    <i class="fas fa-plus-circle mr-2" style="color: var(--accent);"></i>
                    Registrar Nuevo Movimiento
                </h2>
                <p style="color: var(--text-muted); margin-top: 0.25rem;">
                    Complete el formulario para registrar un nuevo movimiento bancario
                </p>
            </div>
            <a href="{{ url('/auxiliar-gray') }}" class="btn-gray-outline">
                <i class="fas fa-arrow-left mr-2"></i>
                Regresar
            </a>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ route('movimientos.store') }}" method="POST">
        @csrf
        
        <!-- Información Principal -->
        <div class="gray-card mb-6">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-info-circle mr-2" style="color: var(--accent);"></i>
                Información Principal
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">
                        <i class="fas fa-calendar mr-1"></i>
                        Fecha del Movimiento <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="date" name="fecha_movimiento" class="input-gray" required value="{{ date('Y-m-d') }}">
                </div>
                
                <div>
                    <label class="form-label">
                        <i class="fas fa-wallet mr-1"></i>
                        Cuenta Bancaria <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="cuenta_bancaria_id" class="input-gray" required>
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
                        <i class="fas fa-exchange-alt mr-1"></i>
                        Tipo de Movimiento <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="tipo_movimiento_id" class="input-gray" required onchange="updateMontoColor(this)">
                        <option value="">Seleccione tipo</option>
                        @foreach(\App\Models\TipoMovimiento::all() as $tipo)
                            <option value="{{ $tipo->id }}" data-tipo="{{ $tipo->tipo }}">
                                {{ $tipo->nombre }} ({{ ucfirst($tipo->tipo) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Detalles del Movimiento -->
        <div class="gray-card mb-6">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-file-alt mr-2" style="color: var(--accent);"></i>
                Detalles del Movimiento
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="form-label">
                        <i class="fas fa-edit mr-1"></i>
                        Descripción <span style="color: #ef4444;">*</span>
                    </label>
                    <textarea name="concepto" class="input-gray" rows="3" required placeholder="Describa el movimiento..."></textarea>
                </div>
                
                <div>
                    <label class="form-label">
                        <i class="fas fa-hashtag mr-1"></i>
                        Número de Referencia
                    </label>
                    <input type="text" name="referencia" class="input-gray" placeholder="Ej: CHQ-001, REF-12345">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">
                        <i class="fas fa-dollar-sign mr-1"></i>
                        Monto <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="monto" id="monto" class="input-gray currency-input" required placeholder="$0.00">
                </div>
                
                <div>
                    <label class="form-label">
                        <i class="fas fa-calculator mr-1"></i>
                        Vista del Monto
                    </label>
                    <div id="montos-display" class="p-3 rounded" style="background: var(--bg-tertiary);">
                        <!-- Se actualizará dinámicamente -->
                    </div>
                </div>
                
                <div>
                    <label class="form-label">
                        <i class="fas fa-credit-card mr-1"></i>
                        Método de Pago
                    </label>
                    <select name="metodo_pago" class="input-gray">
                        <option value="">Seleccione método de pago</option>
                        <option value="cheque">Cheque</option>
                        <option value="deposito">Depósito</option>
                        <option value="efectivo">Efectivo</option>
                        <option value="spei">SPEI</option>
                        <option value="tarjeta">Tarjeta</option>
                        <option value="transferencia">Transferencia</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Clasificación -->
        <div class="gray-card mb-6">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-tags mr-2" style="color: var(--accent);"></i>
                Clasificación y Categorización
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="form-label">
                        <i class="fas fa-layer-group mr-1"></i>
                        Clase
                    </label>
                    <select name="clase" class="input-gray" id="clase-select" onchange="actualizarCategorias()">
                        <option value="">Seleccione una clase</option>
                        <option value="administrativo">Administrativo</option>
                        <option value="bancos">Bancos</option>
                        <option value="extraordinario">Extraordinario</option>
                        <option value="financiero">Financiero</option>
                        <option value="gch">GCH</option>
                        <option value="impuestos">Impuestos</option>
                        <option value="ingresos">Ingresos</option>
                        <option value="inversion">Inversión</option>
                        <option value="operativo">Operativo</option>
                        <option value="traspaso">Traspaso</option>
                        <option value="www">WWW</option>
                    </select>
                </div>
                
                <div>
                    <label class="form-label">
                        <i class="fas fa-folder mr-1"></i>
                        Categoría
                    </label>
                    <select name="categoria" class="input-gray" id="categoria-select">
                        <option value="">Seleccione una categoría</option>
                        <option value="4%">4%</option>
                        <option value="abogado">Abogado</option>
                        <option value="agua">Agua</option>
                        <option value="compras">Compras</option>
                        <option value="contabilidad">Contabilidad</option>
                        <option value="general">General</option>
                        <option value="honorarios_administracion">Honorarios por Administración</option>
                        <option value="imss">IMSS</option>
                        <option value="impuestos">Impuestos</option>
                        <option value="isr">ISR</option>
                        <option value="iva">IVA</option>
                        <option value="luz">Luz</option>
                        <option value="mantenimiento">Mantenimiento</option>
                        <option value="nomina">Nómina</option>
                        <option value="otros">Otros</option>
                        <option value="predial">Predial</option>
                        <option value="prestamo_socios">Préstamo Socios</option>
                        <option value="renta">Renta</option>
                        <option value="rentas">Rentas</option>
                        <option value="sar">SAR</option>
                        <option value="servicios">Servicios</option>
                        <option value="telefono">Teléfono</option>
                        <option value="ventas">Ventas</option>
                    </select>
                </div>
                
                <div>
                    <label class="form-label">
                        <i class="fas fa-user mr-1"></i>
                        Cliente
                    </label>
                    <select name="cliente" class="input-gray">
                        <option value="">Seleccione un cliente</option>
                        <option value="AB CAPITA">AB CAPITA</option>
                        <option value="AVANCES MODERNOS">AVANCES MODERNOS</option>
                        <option value="CARLOS BALLESTEROS">CARLOS BALLESTEROS</option>
                        <option value="ELVIA">ELVIA</option>
                        <option value="ILVI">ILVI</option>
                        <option value="NATURISMO">NATURISMO</option>
                        <option value="RICARDO HERNANDEZ">RICARDO HERNANDEZ</option>
                    </select>
                </div>
                
                <div>
                    <label class="form-label">
                        <i class="fas fa-building mr-1"></i>
                        Inmueble
                    </label>
                    <select name="inmueble" class="input-gray" id="inmueble-select" onchange="actualizarOficinaLocal()">
                        <option value="">Sin inmueble</option>
                        <option value="altadena">Altadena</option>
                        <option value="isabel_la_catolica">Isabel la Católica</option>
                        <option value="lomas_altas">Lomas Altas</option>
                        <option value="monte_pelvoux">Monte Pelvoux</option>
                        <option value="netzahualcoyotl">Netzahualcóyotl</option>
                        <option value="privada_del_bosque">Privada del Bosque</option>
                    </select>
                </div>
            </div>
            
            <!-- Oficina/Local dependiente del inmueble -->
            <div class="mt-4" id="oficina-local-container" style="display: none;">
                <label class="form-label">
                    <i class="fas fa-door-open mr-1"></i>
                    Oficina/Local
                </label>
                <select name="oficina_local" class="input-gray" id="oficina-local-select">
                    <option value="">Seleccione oficina/local</option>
                </select>
            </div>
            
            <!-- Opciones Especiales -->
            <div class="mt-4 p-3" style="background: var(--bg-tertiary); border-radius: 6px;">
                <p class="form-label mb-3">Opciones Especiales:</p>
                <div class="flex gap-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="es_www" class="mr-2">
                        <span style="color: var(--text-primary); font-size: 0.875rem;">Transacción WWW</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="es_prestamo_socio" class="mr-2">
                        <span style="color: var(--text-primary); font-size: 0.875rem;">Préstamo a Socio</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="iva_desglosado" class="mr-2" onchange="actualizarMontosDisplay()">
                        <span style="color: var(--text-primary); font-size: 0.875rem;">IVA Desglosado</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Botones -->
        <div class="flex justify-end gap-3">
            <button type="button" onclick="window.history.back()" class="btn-gray-outline">
                <i class="fas fa-times mr-2"></i>
                Cancelar
            </button>
            <button type="submit" class="btn-gray">
                <i class="fas fa-save mr-2"></i>
                Guardar Movimiento
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    function updateMontoColor(select) {
        const tipo = select.options[select.selectedIndex].getAttribute('data-tipo');
        const montoInput = document.getElementById('monto');
        if (tipo === 'ingreso') {
            montoInput.style.color = '#22c55e';
        } else if (tipo === 'egreso') {
            montoInput.style.color = '#ef4444';
        } else {
            montoInput.style.color = 'var(--text-primary)';
        }
    }
    
    // Función para formatear como moneda
    function formatCurrency(value) {
        // Remover todos los caracteres que no sean números o punto decimal
        const numericValue = value.replace(/[^0-9.]/g, '');
        
        // Convertir a número
        const number = parseFloat(numericValue) || 0;
        
        // Formatear con separadores de miles
        return number.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
    
    // Función para obtener valor numérico limpio
    function getNumericValue(formattedValue) {
        return parseFloat(formattedValue.replace(/[^0-9.]/g, '')) || 0;
    }
    
    // Función para actualizar las categorías según la clase seleccionada
    function actualizarCategorias() {
        const claseSelect = document.getElementById('clase-select');
        const categoriaSelect = document.getElementById('categoria-select');
        const claseValue = claseSelect.value;
        
        // Guardar el valor actual de categoría
        const categoriaActual = categoriaSelect.value;
        
        // Limpiar todas las opciones actuales
        categoriaSelect.innerHTML = '<option value="">Seleccione una categoría</option>';
        
        if (claseValue === 'gch') {
            // Categorías específicas para GCH
            const categoriasGCH = [
                { value: 'prestamo_socios', text: 'PRESTAMO SOCIOS' },
                { value: 'autos', text: 'AUTOS' },
                { value: 'seguros', text: 'SEGUROS' },
                { value: 'bancos', text: 'BANCOS' },
                { value: 'imss', text: 'IMSS' },
                { value: 'personal', text: 'PERSONAL' }
            ];
            
            categoriasGCH.forEach(function(categoria) {
                const option = document.createElement('option');
                option.value = categoria.value;
                option.textContent = categoria.text;
                categoriaSelect.appendChild(option);
            });
        } else {
            // Todas las categorías para otras clases
            const todasCategorias = [
                { value: 'administrativo', text: 'ADMINISTRATIVO' },
                { value: 'prestamo_socios', text: 'PRESTAMO SOCIOS' },
                { value: 'mantenimiento', text: 'MANTENIMIENTO' },
                { value: 'publicidad', text: 'PUBLICIDAD' },
                { value: 'servicios', text: 'SERVICIOS' },
                { value: 'impuestos', text: 'IMPUESTOS' },
                { value: 'operativo', text: 'OPERATIVO' },
                { value: 'financiero', text: 'FINANCIERO' },
                { value: 'legal', text: 'LEGAL' },
                { value: 'tecnologia', text: 'TECNOLOGIA' },
                { value: 'recursos_humanos', text: 'RECURSOS HUMANOS' },
                { value: 'marketing', text: 'MARKETING' },
                { value: 'ventas', text: 'VENTAS' },
                { value: 'rentas', text: 'RENTAS' },
                { value: 'otros', text: 'OTROS' },
                { value: 'autos', text: 'AUTOS' },
                { value: 'seguros', text: 'SEGUROS' },
                { value: 'bancos', text: 'BANCOS' },
                { value: 'imss', text: 'IMSS' },
                { value: 'personal', text: 'PERSONAL' }
            ];
            
            todasCategorias.forEach(function(categoria) {
                const option = document.createElement('option');
                option.value = categoria.value;
                option.textContent = categoria.text;
                categoriaSelect.appendChild(option);
            });
        }
        
        // Si la categoría anterior existe en las nuevas opciones, seleccionarla
        if (categoriaActual) {
            const options = categoriaSelect.options;
            for (let i = 0; i < options.length; i++) {
                if (options[i].value === categoriaActual) {
                    categoriaSelect.value = categoriaActual;
                    break;
                }
            }
        }
    }
    
    // Función para actualizar las opciones de Oficina/Local según el inmueble seleccionado
    function actualizarOficinaLocal() {
        const inmuebleSelect = document.getElementById('inmueble-select');
        const oficinaLocalContainer = document.getElementById('oficina-local-container');
        const oficinaLocalSelect = document.getElementById('oficina-local-select');
        const inmuebleValue = inmuebleSelect.value;
        
        // Limpiar opciones actuales
        oficinaLocalSelect.innerHTML = '<option value="">Seleccione oficina/local</option>';
        
        if (inmuebleValue === 'isabel_la_catolica') {
            // Mostrar el campo y agregar opciones para Isabel la Católica
            oficinaLocalContainer.style.display = 'block';
            const opcionesIsabel = [
                { value: 'local_a', text: 'LOCAL "A"' },
                { value: 'local_b', text: 'LOCAL "B"' },
                { value: 'piso_1', text: 'PISO 1' },
                { value: 'piso_2', text: 'PISO 2' },
                { value: 'piso_3', text: 'PISO 3' },
                { value: 'azotea', text: 'AZOTEA' }
            ];
            
            opcionesIsabel.forEach(function(opcion) {
                const option = document.createElement('option');
                option.value = opcion.value;
                option.textContent = opcion.text;
                oficinaLocalSelect.appendChild(option);
            });
        } else if (inmuebleValue === 'monte_pelvoux') {
            // Mostrar el campo y agregar opciones para Monte Pelvoux
            oficinaLocalContainer.style.display = 'block';
            const opcionesMonte = [
                { value: 'estac_81', text: 'ESTAC. 81' },
                { value: 'estac_82', text: 'ESTAC. 82' },
                { value: 'estac_83', text: 'ESTAC. 83' },
                { value: 'oficina', text: 'OFICINA' }
            ];
            
            opcionesMonte.forEach(function(opcion) {
                const option = document.createElement('option');
                option.value = opcion.value;
                option.textContent = opcion.text;
                oficinaLocalSelect.appendChild(option);
            });
        } else {
            // Ocultar el campo si no es Isabel la Católica ni Monte Pelvoux
            oficinaLocalContainer.style.display = 'none';
            oficinaLocalSelect.value = '';
        }
    }
    
    function actualizarMontosDisplay() {
        const montoInput = document.getElementById('monto');
        const monto = getNumericValue(montoInput.value) || 0;
        const checkboxIVADesglosado = document.querySelector('input[name="iva_desglosado"]');
        const montosDisplay = document.getElementById('montos-display');
        
        if (!montosDisplay) {
            console.error('No se encontró el elemento montos-display');
            return;
        }
        
        let html = '';
        
        if (checkboxIVADesglosado && checkboxIVADesglosado.checked) {
            // Si tiene IVA desglosado, mostrar Monto, IVA y Total
            // Siempre calculamos el IVA como incluido en el monto
            const total = monto;
            const neto = monto / 1.16;
            const iva = total - neto;
            
            html = `
                <div class="grid grid-cols-3 gap-1 text-center">
                    <div>
                        <p style="color: var(--text-muted); font-size: 0.65rem;">Neto</p>
                        <p style="color: var(--text-primary); font-size: 0.85rem; font-weight: 600;">$${formatCurrency(neto.toString())}</p>
                    </div>
                    <div>
                        <p style="color: var(--text-muted); font-size: 0.65rem;">IVA 16%</p>
                        <p style="color: #f59e0b; font-size: 0.85rem; font-weight: 600;">$${formatCurrency(iva.toString())}</p>
                    </div>
                    <div>
                        <p style="color: var(--text-muted); font-size: 0.65rem;">Total</p>
                        <p style="color: #22c55e; font-size: 0.85rem; font-weight: 600;">$${formatCurrency(total.toString())}</p>
                    </div>
                </div>
            `;
        } else {
            // Solo mostrar el total
            const total = monto;
            
            html = `
                <div class="text-center">
                    <p style="color: var(--text-muted); font-size: 0.65rem;">Total</p>
                    <p style="color: #22c55e; font-size: 0.95rem; font-weight: 600;">$${formatCurrency(total.toString())}</p>
                </div>
            `;
        }
        
        montosDisplay.innerHTML = html;
    }
    
    // Manejar el formateo del campo de monto (solo en blur para evitar borrado)
    document.getElementById('monto').addEventListener('input', function(e) {
        // Actualizar display de montos mientras se escribe
        actualizarMontosDisplay();
    });
    
    // Formatear solo cuando se sale del campo
    document.getElementById('monto').addEventListener('blur', function(e) {
        const value = e.target.value;
        const numericValue = getNumericValue(value);
        
        if (numericValue > 0) {
            e.target.value = '$' + formatCurrency(numericValue.toString());
        }
        actualizarMontosDisplay();
    });
    
    // Limpiar formato cuando se enfoca para facilitar edición
    document.getElementById('monto').addEventListener('focus', function(e) {
        const value = e.target.value;
        if (value.startsWith('$')) {
            const numericValue = getNumericValue(value);
            if (numericValue > 0) {
                e.target.value = numericValue.toString();
            }
        }
    });
    
    
    // Validación del formulario para enviar valor numérico
    document.querySelector('form').addEventListener('submit', function(e) {
        const montoInput = document.getElementById('monto');
        const numericValue = getNumericValue(montoInput.value);
        
        // Crear un input hidden con el valor numérico para enviar al servidor
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'monto';
        hiddenInput.value = numericValue;
        
        // Remover el name del input visible para evitar conflictos
        montoInput.removeAttribute('name');
        
        // Agregar el input hidden al formulario
        this.appendChild(hiddenInput);
    });
    
    // Inicializar al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        actualizarMontosDisplay();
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
</style>
@endpush