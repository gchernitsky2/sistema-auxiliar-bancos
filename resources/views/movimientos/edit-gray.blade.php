@extends('layouts.app-gray')

@section('content')
<div class="max-w-7xl mx-auto">
    @if ($errors->any())
        <div style="background: linear-gradient(135deg, #fee2e2, #fecaca); border-left: 4px solid #ef4444; color: #991b1b; padding: 1rem 1.5rem; margin-bottom: 1.5rem; border-radius: 8px;">
            <p style="font-weight: 700; margin: 0 0 0.5rem 0;">
                <i class="fas fa-exclamation-circle mr-2"></i>Por favor corrija los siguientes errores:
            </p>
            <ul style="margin: 0.5rem 0 0 1.5rem; font-size: 0.875rem; list-style: disc;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($movimiento->estado === 'conciliado')
        <div style="background: linear-gradient(135deg, #fef3c7, #fde68a); border-left: 4px solid #f59e0b; color: #92400e; padding: 1rem 1.5rem; margin-bottom: 1.5rem; border-radius: 8px;">
            <p style="font-weight: 700; margin: 0;">
                <i class="fas fa-exclamation-triangle mr-2"></i>Movimiento Conciliado
            </p>
            <p style="font-size: 0.875rem; margin: 0.25rem 0 0 0;">Este movimiento está conciliado y no se puede editar.</p>
        </div>
    @endif

    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                    <i class="fas fa-edit mr-2" style="color: var(--accent);"></i>
                    Editar Movimiento
                </h2>
                <p style="color: var(--text-muted); margin-top: 0.25rem;">
                    Modifique los datos del movimiento según sea necesario
                </p>
            </div>
            <a href="{{ url('/auxiliar-gray') }}" class="btn-gray-outline">
                <i class="fas fa-arrow-left mr-2"></i>
                Regresar
            </a>
        </div>
    </div>

    @if($movimiento->estado !== 'conciliado')
    <!-- Form -->
    <form action="{{ route('movimientos.update', $movimiento) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Información Principal -->
        <div class="gray-card mb-6">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-info-circle mr-2" style="color: var(--accent);"></i>
                Información Principal
            </h3>

            <!-- Selector de Ingreso/Egreso/Traspaso destacado -->
            <div class="mb-6 p-4" style="background: rgba(139, 92, 246, 0.1); border-radius: 8px; border: 2px solid rgba(139, 92, 246, 0.3);">
                <label class="form-label" style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem;">
                    <i class="fas fa-arrow-down-up-across-line mr-2" style="color: var(--accent);"></i>
                    Tipo de Operación <span style="color: #ef4444;">*</span>
                </label>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                    @php
                        $tipoActual = $movimiento->tipo === 'abono' ? 'ingreso' : 'egreso';
                        if ($movimiento->clase === 'traspaso') {
                            $tipoActual = 'traspaso';
                        }
                    @endphp
                    <button type="button" id="btn-ingreso" onclick="selectTipoOperacion('ingreso')"
                            style="padding: 1.5rem; border: 3px solid {{ $tipoActual === 'ingreso' ? '#22c55e' : 'transparent' }}; border-radius: 12px; background: rgba(34, 197, 94, 0.{{ $tipoActual === 'ingreso' ? '2' : '1' }}); cursor: pointer; transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; transform: scale({{ $tipoActual === 'ingreso' ? '1.05' : '1' }});">
                        <i class="fas fa-arrow-down" style="font-size: 2rem; color: #22c55e;"></i>
                        <span style="font-size: 1.125rem; font-weight: 700; color: #22c55e;">INGRESO</span>
                        <span style="font-size: 0.75rem; color: var(--text-muted);">El dinero entra a la cuenta</span>
                    </button>
                    <button type="button" id="btn-egreso" onclick="selectTipoOperacion('egreso')"
                            style="padding: 1.5rem; border: 3px solid {{ $tipoActual === 'egreso' ? '#ef4444' : 'transparent' }}; border-radius: 12px; background: rgba(239, 68, 68, 0.{{ $tipoActual === 'egreso' ? '2' : '1' }}); cursor: pointer; transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; transform: scale({{ $tipoActual === 'egreso' ? '1.05' : '1' }});">
                        <i class="fas fa-arrow-up" style="font-size: 2rem; color: #ef4444;"></i>
                        <span style="font-size: 1.125rem; font-weight: 700; color: #ef4444;">EGRESO</span>
                        <span style="font-size: 0.75rem; color: #var(--text-muted);">El dinero sale de la cuenta</span>
                    </button>
                    <button type="button" id="btn-traspaso" onclick="selectTipoOperacion('traspaso')"
                            style="padding: 1.5rem; border: 3px solid {{ $tipoActual === 'traspaso' ? '#3b82f6' : 'transparent' }}; border-radius: 12px; background: rgba(59, 130, 246, 0.{{ $tipoActual === 'traspaso' ? '2' : '1' }}); cursor: pointer; transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; transform: scale({{ $tipoActual === 'traspaso' ? '1.05' : '1' }});">
                        <i class="fas fa-exchange-alt" style="font-size: 2rem; color: #3b82f6;"></i>
                        <span style="font-size: 1.125rem; font-weight: 700; color: #3b82f6;">TRASPASO</span>
                        <span style="font-size: 0.75rem; color: var(--text-muted);">Entre cuentas propias</span>
                    </button>
                </div>
                <input type="hidden" id="tipo_operacion" name="tipo_operacion" value="{{ $tipoActual }}" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="form-label">
                        <i class="fas fa-calendar mr-1"></i>
                        Fecha del Movimiento <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="date" name="fecha_movimiento" class="input-gray" required
                           value="{{ old('fecha_movimiento', $movimiento->fecha_movimiento->format('Y-m-d')) }}">
                </div>

                <div>
                    <label class="form-label">
                        <i class="fas fa-wallet mr-1"></i>
                        Cuenta Bancaria <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="cuenta_bancaria_id" class="input-gray" required>
                        <option value="">Seleccione una cuenta</option>
                        @foreach($cuentas as $cuenta)
                            <option value="{{ $cuenta->id }}" {{ $movimiento->cuenta_bancaria_id == $cuenta->id ? 'selected' : '' }}>
                                {{ $cuenta->nombre }} - {{ $cuenta->banco->nombre ?? 'Sin banco' }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <div>
                    <label class="form-label">
                        <i class="fas fa-hashtag mr-1"></i>
                        N° Referencia
                    </label>
                    <input type="text" name="referencia" class="input-gray" placeholder="REF-12345" style="font-size: 0.875rem;"
                           value="{{ old('referencia', $movimiento->referencia) }}">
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
                        <i class="fas fa-user mr-1"></i>
                        Beneficiario
                    </label>
                    <input type="text" name="beneficiario" class="input-gray" placeholder="Nombre del beneficiario"
                           value="{{ old('beneficiario', $movimiento->beneficiario) }}">
                </div>

                <div>
                    <label class="form-label">
                        <i class="fas fa-edit mr-1"></i>
                        Descripción <span style="color: #ef4444;">*</span>
                    </label>
                    <textarea name="concepto" class="input-gray" rows="3" required placeholder="Describa el movimiento...">{{ old('concepto', $movimiento->concepto) }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                <div>
                    <label class="form-label">
                        <i class="fas fa-dollar-sign mr-1"></i>
                        Monto <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="monto" id="monto" class="input-gray currency-input" required
                           placeholder="$0.00" value="{{ $movimiento->monto }}">
                </div>

                <div>
                    <label class="form-label">
                        <i class="fas fa-calculator mr-1"></i>
                        Vista del Monto
                    </label>
                    <div id="montos-display" class="p-3 rounded" style="background: var(--bg-tertiary);">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span style="color: var(--text-secondary); font-size: 0.875rem;">Neto:</span>
                            <span id="monto-neto" style="color: var(--text-primary); font-weight: 600; text-align: right;">$0.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span style="color: var(--text-secondary); font-size: 0.875rem;">IVA (16%):</span>
                            <span id="monto-iva" style="color: var(--text-primary); font-weight: 600; text-align: right;">$0.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding-top: 0.5rem; border-top: 1px solid var(--border-primary);">
                            <span style="color: var(--text-primary); font-weight: 700;">Total:</span>
                            <span id="monto-total" style="color: var(--accent); font-weight: 700; font-size: 1.125rem; text-align: right;">$0.00</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="form-label">
                        <i class="fas fa-credit-card mr-1"></i>
                        Método de Pago
                    </label>
                    <select name="metodo_pago" class="input-gray">
                        <option value="">Seleccione método de pago</option>
                        <option value="cheque" {{ $movimiento->metodo_pago == 'cheque' ? 'selected' : '' }}>Cheque</option>
                        <option value="deposito" {{ $movimiento->metodo_pago == 'deposito' ? 'selected' : '' }}>Depósito</option>
                        <option value="efectivo" {{ $movimiento->metodo_pago == 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                        <option value="spei" {{ $movimiento->metodo_pago == 'spei' ? 'selected' : '' }}>SPEI</option>
                        <option value="tarjeta" {{ $movimiento->metodo_pago == 'tarjeta' ? 'selected' : '' }}>Tarjeta</option>
                        <option value="transferencia" {{ $movimiento->metodo_pago == 'transferencia' || empty($movimiento->metodo_pago) ? 'selected' : '' }}>Transferencia</option>
                    </select>
                </div>
            </div>

            <!-- Opciones Especiales -->
            <div class="mt-4 p-4" style="background: var(--bg-tertiary); border-radius: 8px; border-left: 3px solid var(--accent);">
                <p class="form-label mb-3" style="font-weight: 600;">
                    <i class="fas fa-check-double mr-2"></i>
                    Opciones Especiales:
                </p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-3">
                    <label class="flex items-center p-2 rounded hover:bg-opacity-50 transition-all cursor-pointer" style="background: rgba(255,255,255,0.1);">
                        <input type="checkbox" name="iva_desglosado" class="mr-2" style="width: 16px; height: 16px;"
                               onchange="actualizarMontosDisplay()" {{ $movimiento->tiene_iva ? 'checked' : '' }}>
                        <span style="color: var(--text-primary); font-size: 0.875rem; font-weight: 500;">IVA Desglosado</span>
                    </label>
                    <label class="flex items-center p-2 rounded hover:bg-opacity-50 transition-all cursor-pointer" style="background: rgba(255,255,255,0.1);">
                        <input type="checkbox" name="es_www" id="checkbox_www" class="mr-2" style="width: 16px; height: 16px;" onchange="toggleWWWFields()" {{ $movimiento->es_www ? 'checked' : '' }}>
                        <span style="color: var(--text-primary); font-size: 0.875rem; font-weight: 500;">WWW</span>
                    </label>
                    <label class="flex items-center p-2 rounded hover:bg-opacity-50 transition-all cursor-pointer" style="background: rgba(255,255,255,0.1);">
                        <input type="checkbox" name="es_prestamo_socio" class="mr-2" style="width: 16px; height: 16px;" {{ $movimiento->es_prestamo_socio ? 'checked' : '' }}>
                        <span style="color: var(--text-primary); font-size: 0.875rem; font-weight: 500;">Préstamo Socios</span>
                    </label>
                    <label class="flex items-center p-2 rounded hover:bg-opacity-50 transition-all cursor-pointer" style="background: rgba(255,255,255,0.1);">
                        <input type="checkbox" name="es_renta" id="checkbox_renta" class="mr-2" style="width: 16px; height: 16px;"
                               onchange="toggleRentaFields()" {{ $movimiento->es_renta ? 'checked' : '' }}>
                        <span style="color: var(--text-primary); font-size: 0.875rem; font-weight: 500;">Rentas Cobradas</span>
                    </label>
                    <label class="flex items-center p-2 rounded hover:bg-opacity-50 transition-all cursor-pointer" style="background: rgba(255,255,255,0.1);">
                        <input type="checkbox" name="es_agua" class="mr-2" style="width: 16px; height: 16px;" {{ $movimiento->es_agua ? 'checked' : '' }}>
                        <span style="color: var(--text-primary); font-size: 0.875rem; font-weight: 500;">Agua Cobrada/Pagada</span>
                    </label>
                </div>

                <!-- Campos condicionales para WWW -->
                <div id="www_fields" style="display: {{ $movimiento->es_www ? 'block' : 'none' }}; margin-top: 1rem; padding: 1rem; background: rgba(139, 92, 246, 0.1); border-left: 3px solid #8b5cf6; border-radius: 6px;">
                    <h4 style="font-size: 0.75rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1rem;">
                        <i class="fas fa-globe mr-2"></i>
                        Tipo de Movimiento WWW
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <label class="flex items-center p-2 rounded hover:bg-opacity-50 transition-all cursor-pointer" style="background: rgba(255,255,255,0.15);">
                            <input type="checkbox" name="www_pago" class="mr-2" style="width: 16px; height: 16px;" {{ $movimiento->www_pago ? 'checked' : '' }}>
                            <span style="color: var(--text-primary); font-size: 0.875rem; font-weight: 500;">WWW Pago</span>
                        </label>
                        <label class="flex items-center p-2 rounded hover:bg-opacity-50 transition-all cursor-pointer" style="background: rgba(255,255,255,0.15);">
                            <input type="checkbox" name="www_regreso" class="mr-2" style="width: 16px; height: 16px;" {{ $movimiento->www_regreso ? 'checked' : '' }}>
                            <span style="color: var(--text-primary); font-size: 0.875rem; font-weight: 500;">WWW Regreso</span>
                        </label>
                        <label class="flex items-center p-2 rounded hover:bg-opacity-50 transition-all cursor-pointer" style="background: rgba(255,255,255,0.15);">
                            <input type="checkbox" name="www_comision" class="mr-2" style="width: 16px; height: 16px;" {{ $movimiento->www_comision ? 'checked' : '' }}>
                            <span style="color: var(--text-primary); font-size: 0.875rem; font-weight: 500;">WWW Comisión</span>
                        </label>
                    </div>
                </div>

                <!-- Campos condicionales para Rentas -->
                <div id="renta_fields" style="display: {{ $movimiento->es_renta ? 'block' : 'none' }}; margin-top: 1rem; padding: 1rem; background: rgba(59, 130, 246, 0.1); border-left: 3px solid #3b82f6; border-radius: 6px;">
                    <h4 style="font-size: 0.75rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1rem;">
                        <i class="fas fa-home mr-2"></i>
                        Información de Renta
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label" style="font-size: 0.75rem;">
                                <i class="fas fa-calendar mr-1"></i>
                                Mes <span style="color: #ef4444;">*</span>
                            </label>
                            <select name="mes_renta" id="mes_renta_select" class="input-gray"
                                    style="font-weight: 600; text-transform: uppercase; font-size: 0.875rem; text-align: center;">
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ $movimiento->mes_renta == $i ? 'selected' : '' }}>
                                        {{ strtoupper(date('M', mktime(0, 0, 0, $i, 1))) }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="form-label" style="font-size: 0.75rem;">
                                <i class="fas fa-money-check mr-1"></i>
                                Tipo de Pago
                            </label>
                            <div style="display: flex; gap: 1rem; align-items: center; margin-top: 0.5rem;">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="tipo_pago_renta" value="a_cuenta" style="margin-right: 0.5rem;">
                                    <span style="font-size: 0.75rem;">A Cuenta</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="tipo_pago_renta" value="saldo" style="margin-right: 0.5rem;">
                                    <span style="font-size: 0.75rem;">Saldo</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Clasificación -->
        <div class="gray-card mb-6">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-tags mr-2" style="color: var(--accent);"></i>
                Clasificación y Categorización
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">
                        <i class="fas fa-layer-group mr-1"></i>
                        Clase
                    </label>
                    <select name="clase" id="clase_select" class="input-gray" onchange="handleClaseChange(this)">
                        <option value="">Seleccione una clase</option>
                        <option value="operativo" {{ (old('clase', $movimiento->clase) == 'operativo') ? 'selected' : '' }}>Operativo</option>
                        <option value="administrativo" {{ (old('clase', $movimiento->clase) == 'administrativo') ? 'selected' : '' }}>Administrativo</option>
                        <option value="financiero" {{ (old('clase', $movimiento->clase) == 'financiero') ? 'selected' : '' }}>Financiero</option>
                        <option value="traspaso" {{ (old('clase', $movimiento->clase) == 'traspaso') ? 'selected' : '' }}>Traspaso</option>
                        <option value="inversion" {{ (old('clase', $movimiento->clase) == 'inversion') ? 'selected' : '' }}>Inversión</option>
                        <option value="__otro__" style="background: #8b5cf6; color: white; font-weight: 600;">+ Otra clase</option>
                    </select>
                    <input type="text" id="clase_otro" class="input-gray" style="display: none; margin-top: 0.5rem;" placeholder="Ingrese nueva clase">
                </div>

                <div>
                    <label class="form-label">
                        <i class="fas fa-folder mr-1"></i>
                        Categoría
                    </label>
                    <select name="categoria" id="categoria_select" class="input-gray" onchange="handleCategoriaChange(this)">
                        <option value="">Seleccione una categoría</option>
                        <option value="general" {{ (old('categoria', $movimiento->categoria) == 'general') ? 'selected' : '' }}>General</option>
                        <option value="rentas" {{ (old('categoria', $movimiento->categoria) == 'rentas') ? 'selected' : '' }}>Rentas</option>
                        <option value="servicios" {{ (old('categoria', $movimiento->categoria) == 'servicios') ? 'selected' : '' }}>Servicios</option>
                        <option value="proveedores" {{ (old('categoria', $movimiento->categoria) == 'proveedores') ? 'selected' : '' }}>Proveedores</option>
                        <option value="nomina" {{ (old('categoria', $movimiento->categoria) == 'nomina') ? 'selected' : '' }}>Nómina</option>
                        <option value="impuestos" {{ (old('categoria', $movimiento->categoria) == 'impuestos') ? 'selected' : '' }}>Impuestos</option>
                        <option value="comisiones" {{ (old('categoria', $movimiento->categoria) == 'comisiones') ? 'selected' : '' }}>Comisiones</option>
                        <option value="mantenimiento" {{ (old('categoria', $movimiento->categoria) == 'mantenimiento') ? 'selected' : '' }}>Mantenimiento</option>
                        <option value="__otra__" style="background: #8b5cf6; color: white; font-weight: 600;">+ Otra categoría</option>
                    </select>
                    <input type="text" id="categoria_otra" class="input-gray" style="display: none; margin-top: 0.5rem;" placeholder="Ingrese nueva categoría">
                </div>

                <div>
                    <label class="form-label">
                        <i class="fas fa-user mr-1"></i>
                        Cliente
                    </label>
                    <select name="cliente" id="cliente_select" class="input-gray" onchange="handleClienteChange(this)">
                        <option value="">Seleccione un cliente</option>
                        <option value="AB CAPITA" {{ (old('cliente', $movimiento->cliente) == 'AB CAPITA') ? 'selected' : '' }}>AB CAPITA</option>
                        <option value="AVANCES MODERNOS" {{ (old('cliente', $movimiento->cliente) == 'AVANCES MODERNOS') ? 'selected' : '' }}>AVANCES MODERNOS</option>
                        <option value="CARLOS BALLESTEROS" {{ (old('cliente', $movimiento->cliente) == 'CARLOS BALLESTEROS') ? 'selected' : '' }}>CARLOS BALLESTEROS</option>
                        <option value="ELVIA" {{ (old('cliente', $movimiento->cliente) == 'ELVIA') ? 'selected' : '' }}>ELVIA</option>
                        <option value="ILVI" {{ (old('cliente', $movimiento->cliente) == 'ILVI') ? 'selected' : '' }}>ILVI</option>
                        <option value="NATURISMO" {{ (old('cliente', $movimiento->cliente) == 'NATURISMO') ? 'selected' : '' }}>NATURISMO</option>
                        <option value="RICARDO HERNANDEZ" {{ (old('cliente', $movimiento->cliente) == 'RICARDO HERNANDEZ') ? 'selected' : '' }}>RICARDO HERNANDEZ</option>
                        <option value="__nuevo__" style="background: #8b5cf6; color: white; font-weight: 600;">+ Agregar nuevo cliente</option>
                    </select>
                    <input type="text" id="cliente_nuevo" class="input-gray" style="display: none; margin-top: 0.5rem;" placeholder="Ingrese nombre del cliente">
                </div>

                <div>
                    <label class="form-label">
                        <i class="fas fa-building mr-1"></i>
                        Inmueble
                    </label>
                    <select name="inmueble" id="inmueble_select" class="input-gray">
                        <option value="">Seleccione un inmueble</option>
                        @php
                            $inmuebles = DB::table('configuracion_listas')
                                ->where('tipo', 'inmueble')
                                ->where('activo', 1)
                                ->orderBy('orden')
                                ->get();
                        @endphp
                        @foreach($inmuebles as $inmueble)
                            <option value="{{ $inmueble->valor }}" {{ (old('inmueble', $movimiento->inmueble) == $inmueble->valor) ? 'selected' : '' }}>
                                {{ $inmueble->valor }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Documentos Relacionados -->
        <div class="gray-card mb-6">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-paperclip mr-2" style="color: var(--accent);"></i>
                Documentos Relacionados
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">
                        <i class="fas fa-link mr-1"></i>
                        URL del Documento
                    </label>
                    <input type="url" name="documento_link" class="input-gray" placeholder="https://ejemplo.com/documento.pdf"
                           value="{{ old('documento_link', $movimiento->documento_url && filter_var($movimiento->documento_url, FILTER_VALIDATE_URL) ? $movimiento->documento_url : '') }}">
                </div>

                <div>
                    <label class="form-label">
                        <i class="fas fa-upload mr-1"></i>
                        Subir Documento (PDF, Imagen, Word)
                        @if($movimiento->documento_url && !filter_var($movimiento->documento_url, FILTER_VALIDATE_URL))
                            <span style="color: #22c55e; font-size: 0.75rem; margin-left: 0.5rem;">
                                <i class="fas fa-check-circle"></i> Documento existente
                            </span>
                        @endif
                    </label>
                    <input type="file" name="documento" class="input-gray" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                           style="padding: 0.5rem;">
                    @if($movimiento->documento_url && !filter_var($movimiento->documento_url, FILTER_VALIDATE_URL))
                        <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;">
                            <a href="{{ asset('storage/' . $movimiento->documento_url) }}" target="_blank"
                               style="color: var(--accent); text-decoration: underline;">
                                <i class="fas fa-eye mr-1"></i>Ver documento actual
                            </a>
                        </p>
                    @endif
                </div>
            </div>

            <div style="margin-top: 1rem;">
                <label class="form-label">
                    <i class="fas fa-comment mr-1"></i>
                    Observaciones
                </label>
                <textarea name="observaciones" class="input-gray" rows="3"
                          placeholder="Notas adicionales...">{{ old('observaciones', $movimiento->observaciones) }}</textarea>
            </div>
        </div>

        <!-- Botones -->
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div style="font-size: 0.875rem; color: var(--text-muted);">
                    <p style="margin: 0;">
                        <i class="fas fa-info-circle mr-1"></i>
                        Creado: {{ $movimiento->created_at->format('d/m/Y H:i') }}
                    </p>
                    <p style="margin: 0.25rem 0 0 0;">
                        Última actualización: {{ $movimiento->updated_at->format('d/m/Y H:i') }}
                    </p>
                </div>
                <div style="display: flex; gap: 0.75rem;">
                    <a href="{{ url('/auxiliar-gray') }}" class="btn-gray-outline">
                        <i class="fas fa-times mr-2"></i>
                        Cancelar
                    </a>
                    <button type="submit" class="btn-gray-primary">
                        <i class="fas fa-save mr-2"></i>
                        Actualizar Movimiento
                    </button>
                </div>
            </div>
        </div>
    </form>
    @else
        <div class="gray-card text-center" style="padding: 3rem;">
            <i class="fas fa-lock" style="font-size: 4rem; color: var(--text-muted); opacity: 0.3; margin-bottom: 1.5rem;"></i>
            <h3 style="color: var(--text-primary); font-size: 1.25rem; margin-bottom: 0.5rem;">Movimiento Conciliado</h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">
                Este movimiento ha sido conciliado y no puede ser editado para mantener la integridad de los registros.
            </p>
            <a href="{{ url('/auxiliar-gray') }}" class="btn-gray-primary">
                <i class="fas fa-arrow-left mr-2"></i>
                Regresar al Auxiliar
            </a>
        </div>
    @endif
</div>

@push('scripts')
<script>
// Función para seleccionar tipo de operación (Ingreso/Egreso/Traspaso)
function selectTipoOperacion(tipo) {
    // Actualizar input hidden
    document.getElementById('tipo_operacion').value = tipo;

    // Actualizar estilos de los botones
    const btnIngreso = document.getElementById('btn-ingreso');
    const btnEgreso = document.getElementById('btn-egreso');
    const btnTraspaso = document.getElementById('btn-traspaso');

    // Reset all buttons
    btnIngreso.style.border = '3px solid transparent';
    btnIngreso.style.background = 'rgba(34, 197, 94, 0.1)';
    btnIngreso.style.transform = 'scale(1)';

    btnEgreso.style.border = '3px solid transparent';
    btnEgreso.style.background = 'rgba(239, 68, 68, 0.1)';
    btnEgreso.style.transform = 'scale(1)';

    btnTraspaso.style.border = '3px solid transparent';
    btnTraspaso.style.background = 'rgba(59, 130, 246, 0.1)';
    btnTraspaso.style.transform = 'scale(1)';

    // Activate selected button
    if (tipo === 'ingreso') {
        btnIngreso.style.border = '3px solid #22c55e';
        btnIngreso.style.background = 'rgba(34, 197, 94, 0.2)';
        btnIngreso.style.transform = 'scale(1.05)';
    } else if (tipo === 'egreso') {
        btnEgreso.style.border = '3px solid #ef4444';
        btnEgreso.style.background = 'rgba(239, 68, 68, 0.2)';
        btnEgreso.style.transform = 'scale(1.05)';
    } else if (tipo === 'traspaso') {
        btnTraspaso.style.border = '3px solid #3b82f6';
        btnTraspaso.style.background = 'rgba(59, 130, 246, 0.2)';
        btnTraspaso.style.transform = 'scale(1.05)';
    }

    // Filtrar tipos de movimiento
    filtrarTiposMovimiento(tipo);

    // Actualizar color del monto
    const montoInput = document.getElementById('monto');
    if (tipo === 'ingreso') {
        montoInput.style.color = '#22c55e';
        montoInput.style.fontWeight = '600';
    } else if (tipo === 'egreso') {
        montoInput.style.color = '#ef4444';
        montoInput.style.fontWeight = '600';
    } else if (tipo === 'traspaso') {
        montoInput.style.color = '#3b82f6';
        montoInput.style.fontWeight = '600';
    }
}

// Función para filtrar tipos de movimiento según el tipo de operación
function filtrarTiposMovimiento(tipoOperacion) {
    const select = document.querySelector('select[name="tipo_movimiento_id"]');
    if (!select) return;

    const options = select.getElementsByTagName('option');

    // Mantener la selección actual si es compatible
    const currentValue = select.value;
    let shouldResetSelection = false;

    // Mostrar/ocultar opciones según el tipo
    for (let i = 0; i < options.length; i++) {
        const option = options[i];
        const dataTipo = option.getAttribute('data-tipo');

        if (option.value === '') {
            // Mantener la opción por defecto "Seleccione tipo"
            option.style.display = 'block';
        } else if (dataTipo === tipoOperacion) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
            // Si la opción actual ya no es visible, resetear
            if (option.value === currentValue) {
                shouldResetSelection = true;
            }
        }
    }

    // Solo resetear si la selección actual no es compatible
    if (shouldResetSelection) {
        select.value = '';
    }
}

// Actualizar display de montos
function actualizarMontosDisplay() {
    const montoInput = document.getElementById('monto');
    const ivaCheckbox = document.querySelector('input[name="iva_desglosado"]');

    if (!montoInput || !montoInput.value) return;

    const montoStr = montoInput.value.replace(/[$,]/g, '');
    const montoTotal = parseFloat(montoStr) || 0;

    const tieneIVA = ivaCheckbox && ivaCheckbox.checked;

    let montoNeto, montoIVA;

    if (tieneIVA) {
        montoNeto = montoTotal / 1.16;
        montoIVA = montoTotal - montoNeto;
    } else {
        montoNeto = montoTotal;
        montoIVA = 0;
    }

    document.getElementById('monto-neto').textContent = '$' + montoNeto.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    document.getElementById('monto-iva').textContent = '$' + montoIVA.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    document.getElementById('monto-total').textContent = '$' + montoTotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

// Toggle campos de WWW
function toggleWWWFields() {
    const checkbox = document.getElementById('checkbox_www');
    const fields = document.getElementById('www_fields');

    if (checkbox.checked) {
        fields.style.display = 'block';
    } else {
        fields.style.display = 'none';
    }
}

// Toggle campos de renta
function toggleRentaFields() {
    const checkbox = document.getElementById('checkbox_renta');
    const fields = document.getElementById('renta_fields');
    const claseInput = document.querySelector('input[name="clase"]');
    const categoriaInput = document.querySelector('input[name="categoria"]');

    if (checkbox.checked) {
        fields.style.display = 'block';

        // Auto-seleccionar Clase = "administrativo" y Categoría = "rentas"
        if (claseInput && !claseInput.value) {
            claseInput.value = 'administrativo';
        }
        if (categoriaInput && !categoriaInput.value) {
            categoriaInput.value = 'rentas';
        }
    } else {
        fields.style.display = 'none';
    }
}

// Formatear input de currency
document.addEventListener('DOMContentLoaded', function() {
    const montoInput = document.getElementById('monto');
    const form = montoInput ? montoInput.closest('form') : null;

    if (montoInput) {
        // Formatear valor inicial con comas
        let initialValue = montoInput.value.replace(/[$,]/g, '');
        if (initialValue) {
            const number = parseFloat(initialValue);
            if (!isNaN(number)) {
                montoInput.value = number.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            }
        }

        // Actualizar display inicial
        actualizarMontosDisplay();

        // Actualizar al escribir (sin formato aún)
        montoInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/[$,]/g, '');
            actualizarMontosDisplay();
        });

        // Formatear al perder foco con comas
        montoInput.addEventListener('blur', function(e) {
            let value = e.target.value.replace(/[$,]/g, '');
            if (value) {
                const number = parseFloat(value);
                if (!isNaN(number)) {
                    // Formatear con comas para mostrar
                    e.target.value = number.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                }
            }
        });

        // Limpiar formato al hacer focus (para facilitar edición)
        montoInput.addEventListener('focus', function(e) {
            let value = e.target.value.replace(/[$,]/g, '');
            if (value) {
                const number = parseFloat(value);
                if (!isNaN(number)) {
                    e.target.value = number.toFixed(2);
                }
            }
        });
    }

    // Limpiar formato de monto antes de enviar el formulario
    if (form) {
        form.addEventListener('submit', function(e) {
            // Validar WWW - debe tener al menos uno de los 3 checkboxes marcados
            const checkboxWWW = document.querySelector('input[name="es_www"]');
            if (checkboxWWW && checkboxWWW.checked) {
                const wwwPago = document.querySelector('input[name="www_pago"]');
                const wwwRegreso = document.querySelector('input[name="www_regreso"]');
                const wwwComision = document.querySelector('input[name="www_comision"]');

                const alMenosUnoMarcado = (wwwPago && wwwPago.checked) ||
                                           (wwwRegreso && wwwRegreso.checked) ||
                                           (wwwComision && wwwComision.checked);

                if (!alMenosUnoMarcado) {
                    e.preventDefault();
                    alert('ERROR: Si selecciona WWW, debe marcar al menos uno de los tipos:\n\n- WWW Pago\n- WWW Regreso\n- WWW Comisión');
                    return false;
                }
            }

            // Limpiar formato del monto
            if (montoInput) {
                let value = montoInput.value.replace(/[$,]/g, '');
                montoInput.value = value;
            }
        });
    }
});

// Color del monto según tipo
function updateMontoColor(select) {
    const montoInput = document.getElementById('monto');
    const selectedOption = select.options[select.selectedIndex];
    const tipo = selectedOption.getAttribute('data-tipo');

    if (tipo === 'egreso') {
        montoInput.style.color = '#ef4444';
        montoInput.style.fontWeight = '600';
    } else if (tipo === 'ingreso') {
        montoInput.style.color = '#22c55e';
        montoInput.style.fontWeight = '600';
    } else {
        montoInput.style.color = '';
        montoInput.style.fontWeight = '';
    }
}

// Inicializar color del monto y filtros
document.addEventListener('DOMContentLoaded', function() {
    const tipoSelect = document.querySelector('select[name="tipo_movimiento_id"]');
    if (tipoSelect) {
        updateMontoColor(tipoSelect);
    }

    // Inicializar el tipo de operación actual y aplicar filtros
    const tipoOperacionInput = document.getElementById('tipo_operacion');
    if (tipoOperacionInput && tipoOperacionInput.value) {
        // Aplicar el filtro para mostrar solo las opciones correspondientes
        filtrarTiposMovimiento(tipoOperacionInput.value);
    }

    // ==================== MAYÚSCULAS AUTOMÁTICAS ====================
    // Aplicar mayúsculas automáticas a todos los inputs de texto y textareas
    const textInputs = document.querySelectorAll('input[type="text"], textarea');

    textInputs.forEach(input => {
        // Excluir campos de URL y correo
        if (input.name === 'documento_link' || input.type === 'url' || input.type === 'email') {
            return;
        }

        // Convertir a mayúsculas al escribir
        input.addEventListener('input', function(e) {
            const start = this.selectionStart;
            const end = this.selectionEnd;
            this.value = this.value.toUpperCase();
            this.setSelectionRange(start, end);
        });

        // También convertir el valor inicial
        if (input.value && input.name !== 'documento_link') {
            input.value = input.value.toUpperCase();
        }
    });
});

// ==================== MANEJAR DROPDOWNS CON "AGREGAR NUEVO" ====================

function handleClaseChange(select) {
    const otroInput = document.getElementById('clase_otro');
    const claseSelect = document.getElementById('clase_select');

    if (select.value === '__otro__') {
        otroInput.style.display = 'block';
        otroInput.required = true;
        otroInput.focus();

        // Cuando se escribe en el input, ese será el valor final
        otroInput.addEventListener('input', function() {
            claseSelect.setAttribute('data-custom-value', this.value.toUpperCase());
        });
    } else {
        otroInput.style.display = 'none';
        otroInput.required = false;
        claseSelect.removeAttribute('data-custom-value');
    }
}

function handleCategoriaChange(select) {
    const otraInput = document.getElementById('categoria_otra');
    const categoriaSelect = document.getElementById('categoria_select');

    if (select.value === '__otra__') {
        otraInput.style.display = 'block';
        otraInput.required = true;
        otraInput.focus();

        otraInput.addEventListener('input', function() {
            categoriaSelect.setAttribute('data-custom-value', this.value.toUpperCase());
        });
    } else {
        otraInput.style.display = 'none';
        otraInput.required = false;
        categoriaSelect.removeAttribute('data-custom-value');
    }
}

function handleClienteChange(select) {
    const nuevoInput = document.getElementById('cliente_nuevo');
    const clienteSelect = document.getElementById('cliente_select');

    if (select.value === '__nuevo__') {
        nuevoInput.style.display = 'block';
        nuevoInput.required = true;
        nuevoInput.focus();

        nuevoInput.addEventListener('input', function() {
            clienteSelect.setAttribute('data-custom-value', this.value.toUpperCase());
        });
    } else {
        nuevoInput.style.display = 'none';
        nuevoInput.required = false;
        clienteSelect.removeAttribute('data-custom-value');
    }
}

// Antes de enviar el formulario, reemplazar los valores __nuevo__ con los valores personalizados
document.querySelector('form').addEventListener('submit', function(e) {
    const claseSelect = document.getElementById('clase_select');
    const categoriaSelect = document.getElementById('categoria_select');
    const clienteSelect = document.getElementById('cliente_select');

    if (claseSelect.value === '__otro__' && claseSelect.hasAttribute('data-custom-value')) {
        claseSelect.value = claseSelect.getAttribute('data-custom-value');
    }

    if (categoriaSelect.value === '__otra__' && categoriaSelect.hasAttribute('data-custom-value')) {
        categoriaSelect.value = categoriaSelect.getAttribute('data-custom-value');
    }

    if (clienteSelect.value === '__nuevo__' && clienteSelect.hasAttribute('data-custom-value')) {
        clienteSelect.value = clienteSelect.getAttribute('data-custom-value');
    }
});
</script>
@endpush
@endsection
