@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Conciliaciones Bancarias';
    @endphp

    <!-- Actions Bar -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-check-circle mr-2" style="color: var(--accent);"></i>
                Conciliaciones Bancarias
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Verifica y concilia los movimientos bancarios con los registros del sistema
            </p>
        </div>
        <div>
            <a href="{{ url('/conciliaciones/create') }}" class="btn-gray">
                <i class="fas fa-plus mr-2"></i>
                Nueva Conciliación
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        @php
            $totalConciliaciones = \App\Models\Conciliacion::count();
            $conciliacionesPendientes = \App\Models\Conciliacion::where('estado', 'pendiente')->count();
            $conciliacionesCompletadas = \App\Models\Conciliacion::where('estado', 'completada')->count();
            $ultimaConciliacion = \App\Models\Conciliacion::latest()->first();
        @endphp
        
        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Conciliaciones</p>
                    <p style="color: var(--text-primary); font-size: 2rem; font-weight: 600;">{{ $totalConciliaciones }}</p>
                </div>
                <i class="fas fa-clipboard-check" style="color: var(--accent); font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
        
        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Pendientes</p>
                    <p style="color: #f59e0b; font-size: 2rem; font-weight: 600;">{{ $conciliacionesPendientes }}</p>
                </div>
                <i class="fas fa-clock" style="color: #f59e0b; font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
        
        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Completadas</p>
                    <p style="color: #22c55e; font-size: 2rem; font-weight: 600;">{{ $conciliacionesCompletadas }}</p>
                </div>
                <i class="fas fa-check-double" style="color: #22c55e; font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
        
        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Última Conciliación</p>
                    <p style="color: var(--text-primary); font-size: 1rem; font-weight: 500;">
                        {{ $ultimaConciliacion ? \Carbon\Carbon::parse($ultimaConciliacion->fecha)->format('d/m/Y') : 'N/A' }}
                    </p>
                </div>
                <i class="fas fa-calendar-check" style="color: var(--primary); font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="gray-card mb-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                    Fecha desde
                </label>
                <input type="date" class="input-gray" value="{{ date('Y-m-d') }}">
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                    Fecha hasta
                </label>
                <input type="date" class="input-gray" value="{{ date('Y-m-d') }}">
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                    Cuenta
                </label>
                <select class="input-gray">
                    <option>Todas las cuentas</option>
                    @foreach(\App\Models\CuentaBancaria::all() as $cuenta)
                        <option value="{{ $cuenta->id }}">{{ $cuenta->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                    Estado
                </label>
                <select class="input-gray">
                    <option>Todos</option>
                    <option>Pendiente</option>
                    <option>En Proceso</option>
                    <option>Completada</option>
                </select>
            </div>
            <div class="flex items-end">
                <button class="btn-gray-outline w-full">
                    <i class="fas fa-filter mr-2"></i>
                    Filtrar
                </button>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="gray-card">
        @php
            $conciliaciones = \App\Models\Conciliacion::with('cuentaBancaria')
                ->orderBy('fecha', 'desc')
                ->paginate(10);
        @endphp

        @if($conciliaciones->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Cuenta</th>
                            <th>Período</th>
                            <th>Saldo Libro</th>
                            <th>Saldo Banco</th>
                            <th>Diferencia</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($conciliaciones as $conciliacion)
                            <tr>
                                <td>{{ $conciliacion->id }}</td>
                                <td>{{ $conciliacion->fecha ? \Carbon\Carbon::parse($conciliacion->fecha)->format('d/m/Y') : 'N/A' }}</td>
                                <td>
                                    <span class="badge-gray">
                                        {{ $conciliacion->cuentaBancaria->nombre ?? 'Sin cuenta' }}
                                    </span>
                                </td>
                                <td>{{ $conciliacion->periodo ?? 'N/A' }}</td>
                                <td style="font-weight: 600;">${{ number_format($conciliacion->saldo_libro ?? 0, 2) }}</td>
                                <td style="font-weight: 600;">${{ number_format($conciliacion->saldo_banco ?? 0, 2) }}</td>
                                <td style="font-weight: 600; color: {{ ($conciliacion->saldo_libro - $conciliacion->saldo_banco) == 0 ? '#22c55e' : '#ef4444' }};">
                                    ${{ number_format(abs(($conciliacion->saldo_libro ?? 0) - ($conciliacion->saldo_banco ?? 0)), 2) }}
                                </td>
                                <td>
                                    @if($conciliacion->estado == 'completada')
                                        <span style="background: #dcfce7; color: #166534; padding: 0.25rem 0.75rem; border-radius: 4px; font-weight: 500;">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Completada
                                        </span>
                                    @elseif($conciliacion->estado == 'pendiente')
                                        <span style="background: #fef3c7; color: #92400e; padding: 0.25rem 0.75rem; border-radius: 4px; font-weight: 500;">
                                            <i class="fas fa-clock mr-1"></i>
                                            Pendiente
                                        </span>
                                    @else
                                        <span style="background: #dbeafe; color: #1e40af; padding: 0.25rem 0.75rem; border-radius: 4px; font-weight: 500;">
                                            <i class="fas fa-spinner mr-1"></i>
                                            En Proceso
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex gap-2">
                                        <a href="{{ url('/conciliaciones/'.$conciliacion->id) }}" 
                                           class="text-blue-600 hover:text-blue-800"
                                           title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ url('/conciliaciones/'.$conciliacion->id.'/edit') }}" 
                                           class="text-green-600 hover:text-green-800"
                                           title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="if(confirm('¿Eliminar esta conciliación?')) { document.getElementById('delete-{{ $conciliacion->id }}').submit(); }"
                                                class="text-red-600 hover:text-red-800"
                                                title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <form id="delete-{{ $conciliacion->id }}" 
                                              action="{{ url('/conciliaciones/'.$conciliacion->id) }}" 
                                              method="POST" 
                                              style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-primary);">
                {{ $conciliaciones->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 4rem 0; color: var(--text-muted);">
                <i class="fas fa-clipboard-list" style="font-size: 4rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                <p style="font-size: 1.125rem;">No hay conciliaciones registradas</p>
                <a href="{{ url('/conciliaciones/create') }}" class="btn-gray" style="margin-top: 1rem; display: inline-block;">
                    <i class="fas fa-plus mr-2"></i>
                    Crear Primera Conciliación
                </a>
            </div>
        @endif
    </div>
@endsection