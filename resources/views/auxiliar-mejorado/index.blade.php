@extends('layouts.app-gray')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold" style="color: var(--text-primary);">
                    <i class="fas fa-university mr-3" style="color: var(--accent);"></i>
                    Auxiliar Bancario Mejorado
                </h2>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">
                    Sistema simplificado con separación de ingresos y egresos
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('auxiliar-mejorado.exportar', request()->all()) }}" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                    <i class="fas fa-file-excel mr-2"></i>
                    Exportar
                </a>
                <a href="{{ route('auxiliar-mejorado.create') }}" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                    <i class="fas fa-plus mr-2"></i>
                    Nuevo Movimiento
                </a>
            </div>
        </div>
    </div>

    <!-- Estadísticas Principales -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="gray-card" style="border-left: 4px solid #10b981;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Total Ingresos</p>
                    <p style="color: #10b981; font-size: 2rem; font-weight: 700;">${{ number_format($totalIngresos, 2) }}</p>
                </div>
                <i class="fas fa-arrow-down" style="color: #10b981; font-size: 2.5rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="gray-card" style="border-left: 4px solid #ef4444;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Total Egresos</p>
                    <p style="color: #ef4444; font-size: 2rem; font-weight: 700;">${{ number_format($totalEgresos, 2) }}</p>
                </div>
                <i class="fas fa-arrow-up" style="color: #ef4444; font-size: 2.5rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="gray-card" style="border-left: 4px solid {{ $saldo >= 0 ? '#3b82f6' : '#dc2626' }};">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Saldo</p>
                    <p style="color: {{ $saldo >= 0 ? '#3b82f6' : '#dc2626' }}; font-size: 2rem; font-weight: 700;">
                        ${{ number_format($saldo, 2) }}
                    </p>
                </div>
                <i class="fas fa-balance-scale" style="color: {{ $saldo >= 0 ? '#3b82f6' : '#dc2626' }}; font-size: 2.5rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="gray-card mb-6">
        <h3 class="text-lg font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-filter mr-2"></i>
            Filtros
        </h3>
        <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">Cuenta</label>
                <select name="cuenta_id" class="input-gray">
                    <option value="">Todas</option>
                    @foreach($cuentas as $cuenta)
                        <option value="{{ $cuenta->id }}" {{ request('cuenta_id') == $cuenta->id ? 'selected' : '' }}>
                            {{ $cuenta->nombre_cuenta }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">Clase</label>
                <select name="clase" class="input-gray">
                    <option value="">Todas</option>
                    @foreach($clases as $clase)
                        <option value="{{ $clase->valor }}" {{ request('clase') == $clase->valor ? 'selected' : '' }}>
                            {{ $clase->valor }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">Categoría</label>
                <select name="categoria" class="input-gray">
                    <option value="">Todas</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->valor }}" {{ request('categoria') == $categoria->valor ? 'selected' : '' }}>
                            {{ $categoria->valor }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">Tipo</label>
                <select name="tipo_movimiento" class="input-gray">
                    <option value="">Todos</option>
                    <option value="ingreso" {{ request('tipo_movimiento') == 'ingreso' ? 'selected' : '' }}>Ingresos</option>
                    <option value="egreso" {{ request('tipo_movimiento') == 'egreso' ? 'selected' : '' }}>Egresos</option>
                    <option value="traspaso" {{ request('tipo_movimiento') == 'traspaso' ? 'selected' : '' }}>Traspasos</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">Desde</label>
                <input type="date" name="fecha_desde" class="input-gray" value="{{ request('fecha_desde') }}">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">Hasta</label>
                <input type="date" name="fecha_hasta" class="input-gray" value="{{ request('fecha_hasta') }}">
            </div>

            <div class="md:col-span-6 flex justify-end gap-2">
                <a href="{{ route('auxiliar-mejorado.index') }}" class="px-4 py-2 rounded-lg" style="background: var(--bg-secondary); color: var(--text-primary);">
                    <i class="fas fa-times mr-2"></i>
                    Limpiar
                </a>
                <button type="submit" class="btn-gray">
                    <i class="fas fa-search mr-2"></i>
                    Aplicar Filtros
                </button>
            </div>
        </form>
    </div>

    <!-- Tabla de Movimientos -->
    <div class="gray-card">
        <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-list mr-2"></i>
            Movimientos Bancarios
        </h3>
        <div class="overflow-x-auto">
            <table class="gray-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Cuenta</th>
                        <th>Concepto</th>
                        <th>Clase</th>
                        <th>Categoría</th>
                        <th>Beneficiario</th>
                        <th style="text-align: right; color: #10b981;">Ingresos</th>
                        <th style="text-align: right; color: #ef4444;">Egresos</th>
                        <th>Tipo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movimientos as $movimiento)
                    <tr style="{{ $movimiento->es_traspaso ? 'background: rgba(251, 146, 60, 0.05);' : '' }}">
                        <td style="font-weight: 600;">{{ $movimiento->fecha->format('d/m/Y') }}</td>
                        <td>
                            {{ $movimiento->cuentaBancaria->nombre_cuenta ?? '-' }}
                            @if($movimiento->es_traspaso && $movimiento->cuentaDestino)
                                <i class="fas fa-arrow-right mx-1" style="color: #f59e0b;"></i>
                                {{ $movimiento->cuentaDestino->nombre_cuenta }}
                            @endif
                        </td>
                        <td style="max-width: 250px;">
                            {{ $movimiento->concepto }}
                            @if($movimiento->configuracionRenta)
                                <br>
                                <small style="color: var(--text-muted);">
                                    <i class="fas fa-home"></i>
                                    {{ $movimiento->cliente }} - {{ $movimiento->inmueble }}
                                </small>
                            @endif
                        </td>
                        <td>
                            @if($movimiento->clase)
                                <span class="badge-gray">{{ $movimiento->clase }}</span>
                            @else
                                <span style="color: var(--text-muted);">-</span>
                            @endif
                        </td>
                        <td>
                            @if($movimiento->categoria)
                                <span class="badge-gray">{{ $movimiento->categoria }}</span>
                            @else
                                <span style="color: var(--text-muted);">-</span>
                            @endif
                        </td>
                        <td>{{ $movimiento->beneficiario ?? '-' }}</td>
                        <td style="text-align: right; font-weight: 700; color: #10b981;">
                            @if($movimiento->ingreso > 0)
                                ${{ number_format($movimiento->ingreso, 2) }}
                            @else
                                <span style="color: var(--text-muted);">-</span>
                            @endif
                        </td>
                        <td style="text-align: right; font-weight: 700; color: #ef4444;">
                            @if($movimiento->egreso > 0)
                                ${{ number_format($movimiento->egreso, 2) }}
                            @else
                                <span style="color: var(--text-muted);">-</span>
                            @endif
                        </td>
                        <td>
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
                        </td>
                        <td>
                            <div class="flex gap-2">
                                <a href="{{ route('auxiliar-mejorado.show', $movimiento->id) }}" class="text-blue-600 hover:text-blue-800" title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('auxiliar-mejorado.edit', $movimiento->id) }}" class="text-green-600 hover:text-green-800" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('auxiliar-mejorado.copiar', $movimiento->id) }}" class="text-purple-600 hover:text-purple-800" title="Copiar movimiento">
                                    <i class="fas fa-copy"></i>
                                </a>
                                @if($movimiento->estado != 'cancelado')
                                    <form action="{{ route('auxiliar-mejorado.cancelar', $movimiento->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('¿Está seguro de cancelar este movimiento?');">
                                        @csrf
                                        @method('POST')
                                        <button type="submit" class="text-orange-600 hover:text-orange-800" title="Cancelar">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('auxiliar-mejorado.destroy', $movimiento->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('¿Está seguro de ELIMINAR PERMANENTEMENTE este movimiento? Esta acción no se puede deshacer.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Eliminar permanentemente">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center" style="color: var(--text-muted); padding: 2rem;">
                            <i class="fas fa-inbox fa-3x mb-3" style="opacity: 0.3;"></i>
                            <p>No se encontraron movimientos</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <div class="mt-4">
            {{ $movimientos->links() }}
        </div>
    </div>
</div>
@endsection
