@extends('layouts.app-gray')

@push('styles')
<style>
    /* Ocultar sidebar en la página de bancos */
    .app-sidebar {
        display: none !important;
    }

    /* Expandir contenido principal para usar todo el ancho */
    .app-content {
        margin-left: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
    }

    /* Ocultar botón de menú móvil */
    .mobile-menu-toggle {
        display: none !important;
    }
</style>
@endpush

@section('content')
    @php
        $header = 'Gestión de Bancos';
    @endphp

    <!-- Actions Bar -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-building mr-2" style="color: var(--accent);"></i>
                Instituciones Bancarias
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Administra las instituciones financieras del sistema
            </p>
        </div>
        <div>
            <a href="{{ url('/bancos/create') }}" class="btn-gray">
                <i class="fas fa-plus mr-2"></i>
                Nuevo Banco
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        @php
            $totalBancos = \App\Models\Banco::count();
            $totalCuentas = \App\Models\CuentaBancaria::count();
            $bancosActivos = \App\Models\Banco::where('activo', true)->count();
            $saldoTotal = \App\Models\CuentaBancaria::sum('saldo_inicial');
        @endphp
        
        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Bancos</p>
                    <p style="color: var(--text-primary); font-size: 2rem; font-weight: 600;">{{ $totalBancos }}</p>
                </div>
                <i class="fas fa-building" style="color: var(--accent); font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
        
        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Bancos Activos</p>
                    <p style="color: #22c55e; font-size: 2rem; font-weight: 600;">{{ $bancosActivos }}</p>
                </div>
                <i class="fas fa-check-circle" style="color: #22c55e; font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
        
        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Cuentas</p>
                    <p style="color: var(--text-primary); font-size: 2rem; font-weight: 600;">{{ $totalCuentas }}</p>
                </div>
                <i class="fas fa-wallet" style="color: var(--accent); font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
        
        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Saldo Total</p>
                    <p style="color: var(--primary); font-size: 1.5rem; font-weight: 600;">${{ number_format($saldoTotal, 2) }}</p>
                </div>
                <i class="fas fa-dollar-sign" style="color: var(--primary); font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="gray-card">
        @php
            $bancos = \App\Models\Banco::withCount('cuentasBancarias')->paginate(10);
        @endphp

        @if($bancos->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Logo</th>
                            <th>Nombre</th>
                            <th>Código</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Cuentas</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bancos as $banco)
                            <tr>
                                <td>{{ $banco->id }}</td>
                                <td>
                                    <div style="width: 40px; height: 40px; background: var(--bg-tertiary); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-building" style="color: var(--accent);"></i>
                                    </div>
                                </td>
                                <td style="font-weight: 600;">{{ $banco->nombre }}</td>
                                <td>
                                    <code style="background: var(--bg-tertiary); padding: 0.25rem 0.5rem; border-radius: 3px;">
                                        {{ $banco->codigo ?? 'N/A' }}
                                    </code>
                                </td>
                                <td>{{ $banco->telefono ?? '-' }}</td>
                                <td>{{ $banco->email ?? '-' }}</td>
                                <td>
                                    <span class="badge-gray">
                                        {{ $banco->cuentas_bancarias_count }} cuentas
                                    </span>
                                </td>
                                <td>
                                    @if($banco->activo ?? true)
                                        <span style="color: #22c55e; font-weight: 500;">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Activo
                                        </span>
                                    @else
                                        <span style="color: #ef4444; font-weight: 500;">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Inactivo
                                        </span>
                                    @endif
                                </td>
                                <td class="actions">
                                    <div class="flex gap-2">
                                        <button onclick="crudManager.showDetails('banco', '{{ $banco->id }}')" 
                                                class="text-blue-600 hover:text-blue-800"
                                                title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="crudManager.showDetails('banco', '{{ $banco->id }}'); setTimeout(() => crudManager.enableEdit(), 100);" 
                                                class="text-green-600 hover:text-green-800"
                                                title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        @if($banco->cuentas_bancarias_count == 0)
                                            <button onclick="crudManager.confirmDelete('banco', '{{ $banco->id }}')"
                                                    class="delete-btn text-red-600 hover:text-red-800"
                                                    data-id="{{ $banco->id }}"
                                                    title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @else
                                            <span class="text-gray-400" title="No se puede eliminar, tiene cuentas asociadas">
                                                <i class="fas fa-trash"></i>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-primary);">
                {{ $bancos->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 4rem 0; color: var(--text-muted);">
                <i class="fas fa-building" style="font-size: 4rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                <p style="font-size: 1.125rem;">No hay bancos registrados</p>
                <a href="{{ url('/bancos/create') }}" class="btn-gray" style="margin-top: 1rem; display: inline-block;">
                    <i class="fas fa-plus mr-2"></i>
                    Agregar Primer Banco
                </a>
            </div>
        @endif
    </div>
@endsection