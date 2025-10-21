@extends('layouts.app-gray')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold" style="color: var(--text-primary);">
                    <i class="fas fa-file-invoice mr-3" style="color: var(--accent);"></i>
                    Detalle del Movimiento
                </h2>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">
                    Folio: #{{ $movimiento->folio ?? $movimiento->id }}
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('auxiliar-mejorado.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Volver
                </a>
                <a href="{{ route('auxiliar-mejorado.edit', $movimiento->id) }}" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                    <i class="fas fa-edit mr-2"></i>
                    Editar
                </a>
                <a href="{{ route('auxiliar-mejorado.copiar', $movimiento->id) }}" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition">
                    <i class="fas fa-copy mr-2"></i>
                    Copiar
                </a>
            </div>
        </div>
    </div>

    <!-- Estado del Movimiento -->
    @if($movimiento->estado == 'cancelado')
    <div class="mb-6 p-4 rounded-lg" style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid #ef4444;">
        <i class="fas fa-exclamation-triangle mr-2" style="color: #ef4444;"></i>
        <span style="color: #ef4444; font-weight: 600;">Este movimiento ha sido cancelado</span>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Columna Principal -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Información General -->
            <div class="gray-card">
                <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                    <i class="fas fa-info-circle mr-2"></i>
                    Información General
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Fecha</label>
                        <p style="color: var(--text-primary); font-weight: 600;">{{ $movimiento->fecha->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Tipo</label>
                        <p>
                            @if($movimiento->tipo_movimiento == 'ingreso')
                                <span class="badge-gray" style="background: #10b981; color: white;">
                                    <i class="fas fa-arrow-down"></i> Ingreso
                                </span>
                            @elseif($movimiento->tipo_movimiento == 'egreso')
                                <span class="badge-gray" style="background: #ef4444; color: white;">
                                    <i class="fas fa-arrow-up"></i> Egreso
                                </span>
                            @else
                                <span class="badge-gray" style="background: #f59e0b; color: white;">
                                    <i class="fas fa-exchange-alt"></i> Traspaso
                                </span>
                            @endif
                        </p>
                    </div>
                    <div class="md:col-span-2">
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Concepto</label>
                        <p style="color: var(--text-primary); font-weight: 600;">{{ $movimiento->concepto }}</p>
                    </div>
                    @if($movimiento->notas)
                    <div class="md:col-span-2">
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Notas</label>
                        <p style="color: var(--text-secondary);">{{ $movimiento->notas }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Información Bancaria -->
            <div class="gray-card">
                <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                    <i class="fas fa-university mr-2"></i>
                    Información Bancaria
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Cuenta Bancaria</label>
                        <p style="color: var(--text-primary); font-weight: 600;">
                            {{ $movimiento->cuentaBancaria->banco->nombre ?? 'N/A' }}
                        </p>
                        <p style="color: var(--text-muted); font-size: 0.875rem;">
                            {{ $movimiento->cuentaBancaria->numero_cuenta ?? 'N/A' }}
                        </p>
                    </div>
                    @if($movimiento->es_traspaso && $movimiento->cuentaDestino)
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Cuenta Destino</label>
                        <p style="color: var(--text-primary); font-weight: 600;">
                            {{ $movimiento->cuentaDestino->banco->nombre ?? 'N/A' }}
                        </p>
                        <p style="color: var(--text-muted); font-size: 0.875rem;">
                            {{ $movimiento->cuentaDestino->numero_cuenta ?? 'N/A' }}
                        </p>
                    </div>
                    @endif
                    @if($movimiento->referencia)
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Referencia</label>
                        <p style="color: var(--text-primary);">{{ $movimiento->referencia }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Clasificación -->
            <div class="gray-card">
                <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                    <i class="fas fa-tags mr-2"></i>
                    Clasificación
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Clase</label>
                        <p style="color: var(--text-primary);">{{ $movimiento->clase ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Categoría</label>
                        <p style="color: var(--text-primary);">{{ $movimiento->categoria ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Beneficiario</label>
                        <p style="color: var(--text-primary);">{{ $movimiento->beneficiario ?? 'N/A' }}</p>
                    </div>
                    @if($movimiento->metodo_pago)
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Método de Pago</label>
                        <p style="color: var(--text-primary);">{{ $movimiento->metodo_pago }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Información de Renta (si aplica) -->
            @if($movimiento->es_renta && $movimiento->configuracionRenta)
            <div class="gray-card" style="border-left: 4px solid #10b981;">
                <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                    <i class="fas fa-home mr-2"></i>
                    Información de Renta
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Cliente</label>
                        <p style="color: var(--text-primary); font-weight: 600;">{{ $movimiento->cliente }}</p>
                    </div>
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Inmueble</label>
                        <p style="color: var(--text-primary);">{{ $movimiento->inmueble }}</p>
                    </div>
                    @if($movimiento->interior)
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Interior</label>
                        <p style="color: var(--text-primary);">{{ $movimiento->interior }}</p>
                    </div>
                    @endif
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Periodo</label>
                        <p style="color: var(--text-primary);">{{ $movimiento->mes_renta }} {{ $movimiento->anio_renta }}</p>
                    </div>
                    @if($movimiento->iva_desglosado)
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Importe Neto</label>
                        <p style="color: var(--text-primary);">${{ number_format($movimiento->importe_neto, 2) }}</p>
                    </div>
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">IVA</label>
                        <p style="color: var(--text-primary);">${{ number_format($movimiento->iva, 2) }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Archivos Adjuntos -->
            @if($movimiento->archivo_comprobante || $movimiento->link_archivo)
            <div class="gray-card">
                <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                    <i class="fas fa-paperclip mr-2"></i>
                    Archivos Adjuntos
                </h3>
                <div class="space-y-3">
                    @if($movimiento->archivo_comprobante)
                    <div class="p-4 rounded-lg" style="background: var(--bg-tertiary);">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-file-pdf fa-2x mr-3" style="color: #ef4444;"></i>
                                <div>
                                    <p style="color: var(--text-primary); font-weight: 600;">Comprobante Adjunto</p>
                                    <p style="color: var(--text-muted); font-size: 0.875rem;">{{ basename($movimiento->archivo_comprobante) }}</p>
                                </div>
                            </div>
                            <a href="{{ asset('storage/' . $movimiento->archivo_comprobante) }}" target="_blank" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                                <i class="fas fa-download mr-2"></i>
                                Descargar
                            </a>
                        </div>
                    </div>
                    @endif

                    @if($movimiento->link_archivo)
                    <div class="p-4 rounded-lg" style="background: var(--bg-tertiary);">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-link fa-2x mr-3" style="color: #3b82f6;"></i>
                                <div>
                                    <p style="color: var(--text-primary); font-weight: 600;">Enlace de Archivo</p>
                                    <p style="color: var(--text-muted); font-size: 0.875rem; max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{ $movimiento->link_archivo }}
                                    </p>
                                </div>
                            </div>
                            <a href="{{ $movimiento->link_archivo }}" target="_blank" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                Abrir
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Columna Lateral -->
        <div class="space-y-6">
            <!-- Monto -->
            <div class="gray-card" style="border-left: 4px solid {{ $movimiento->tipo_movimiento == 'ingreso' ? '#10b981' : '#ef4444' }};">
                <h3 class="text-lg font-bold mb-2" style="color: var(--text-muted);">Monto</h3>
                <p style="color: {{ $movimiento->tipo_movimiento == 'ingreso' ? '#10b981' : '#ef4444' }}; font-size: 2.5rem; font-weight: 700; line-height: 1;">
                    ${{ number_format($movimiento->monto, 2) }}
                </p>
                <div class="mt-4 pt-4" style="border-top: 1px solid var(--border-color);">
                    <div class="flex justify-between mb-2">
                        <span style="color: var(--text-muted);">Ingreso:</span>
                        <span style="color: #10b981; font-weight: 600;">${{ number_format($movimiento->ingreso, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span style="color: var(--text-muted);">Egreso:</span>
                        <span style="color: #ef4444; font-weight: 600;">${{ number_format($movimiento->egreso, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Estado -->
            <div class="gray-card">
                <h3 class="text-lg font-bold mb-3" style="color: var(--text-primary);">Estado</h3>
                @if($movimiento->estado == 'activo')
                    <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold" style="background: rgba(16, 185, 129, 0.2); color: #10b981;">
                        <i class="fas fa-check-circle mr-1"></i>
                        Activo
                    </span>
                @else
                    <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold" style="background: rgba(239, 68, 68, 0.2); color: #ef4444;">
                        <i class="fas fa-ban mr-1"></i>
                        Cancelado
                    </span>
                @endif
            </div>

            <!-- Metadatos -->
            <div class="gray-card">
                <h3 class="text-lg font-bold mb-3" style="color: var(--text-primary);">Información del Sistema</h3>
                <div class="space-y-2">
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem;">Creado por</label>
                        <p style="color: var(--text-primary);">{{ $movimiento->usuario->name ?? 'Sistema' }}</p>
                    </div>
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem;">Fecha de creación</label>
                        <p style="color: var(--text-primary);">{{ $movimiento->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @if($movimiento->updated_at != $movimiento->created_at)
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.875rem;">Última actualización</label>
                        <p style="color: var(--text-primary);">{{ $movimiento->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Acciones -->
            <div class="gray-card">
                <h3 class="text-lg font-bold mb-3" style="color: var(--text-primary);">Acciones</h3>
                <div class="space-y-2">
                    <a href="{{ route('auxiliar-mejorado.edit', $movimiento->id) }}" class="block w-full px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition text-center">
                        <i class="fas fa-edit mr-2"></i>
                        Editar Movimiento
                    </a>
                    <a href="{{ route('auxiliar-mejorado.copiar', $movimiento->id) }}" class="block w-full px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition text-center">
                        <i class="fas fa-copy mr-2"></i>
                        Copiar Movimiento
                    </a>
                    @if($movimiento->estado != 'cancelado')
                    <form action="{{ route('auxiliar-mejorado.cancelar', $movimiento->id) }}" method="POST" onsubmit="return confirm('¿Está seguro de cancelar este movimiento?');">
                        @csrf
                        <button type="submit" class="block w-full px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition">
                            <i class="fas fa-ban mr-2"></i>
                            Cancelar Movimiento
                        </button>
                    </form>
                    <form action="{{ route('auxiliar-mejorado.destroy', $movimiento->id) }}" method="POST" onsubmit="return confirm('¿Está seguro de ELIMINAR PERMANENTEMENTE este movimiento? Esta acción no se puede deshacer.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="block w-full px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                            <i class="fas fa-trash-alt mr-2"></i>
                            Eliminar Permanentemente
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
