@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Tipos de Movimiento';
    @endphp

    <!-- Actions Bar -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-tags mr-2" style="color: var(--accent);"></i>
                Tipos de Movimiento
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Define y categoriza los tipos de movimientos bancarios
            </p>
        </div>
        <div>
            <a href="{{ url('/tipos-movimiento/create') }}" class="btn-gray">
                <i class="fas fa-plus mr-2"></i>
                Nuevo Tipo
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        @php
            $tiposIngreso = \App\Models\TipoMovimiento::where('tipo', 'ingreso')->count();
            $tiposEgreso = \App\Models\TipoMovimiento::where('tipo', 'egreso')->count();
            $totalTipos = \App\Models\TipoMovimiento::count();
        @endphp
        
        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Tipos de Ingreso</p>
                    <p style="color: #22c55e; font-size: 2rem; font-weight: 600;">{{ $tiposIngreso }}</p>
                </div>
                <i class="fas fa-arrow-circle-up" style="color: #22c55e; font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
        
        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Tipos de Egreso</p>
                    <p style="color: #ef4444; font-size: 2rem; font-weight: 600;">{{ $tiposEgreso }}</p>
                </div>
                <i class="fas fa-arrow-circle-down" style="color: #ef4444; font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
        
        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Tipos</p>
                    <p style="color: var(--text-primary); font-size: 2rem; font-weight: 600;">{{ $totalTipos }}</p>
                </div>
                <i class="fas fa-tags" style="color: var(--accent); font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="gray-card">
        @php
            $tipos = \App\Models\TipoMovimiento::withCount('movimientos')->paginate(10);
        @endphp

        @if($tipos->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Código</th>
                            <th>Descripción</th>
                            <th>Movimientos</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tipos as $tipo)
                            <tr>
                                <td>{{ $tipo->id }}</td>
                                <td style="font-weight: 500;">{{ $tipo->nombre }}</td>
                                <td>
                                    @if($tipo->tipo == 'ingreso')
                                        <span style="background: #dcfce7; color: #166534; padding: 0.25rem 0.75rem; border-radius: 4px; font-weight: 500;">
                                            <i class="fas fa-arrow-up mr-1"></i>
                                            Ingreso
                                        </span>
                                    @else
                                        <span style="background: #fee2e2; color: #991b1b; padding: 0.25rem 0.75rem; border-radius: 4px; font-weight: 500;">
                                            <i class="fas fa-arrow-down mr-1"></i>
                                            Egreso
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <code style="background: var(--bg-tertiary); padding: 0.25rem 0.5rem; border-radius: 3px;">
                                        {{ $tipo->codigo ?? 'N/A' }}
                                    </code>
                                </td>
                                <td>{{ Str::limit($tipo->descripcion ?? 'Sin descripción', 40) }}</td>
                                <td>
                                    <span class="badge-gray">
                                        {{ $tipo->movimientos_count }} movimientos
                                    </span>
                                </td>
                                <td>
                                    <span style="color: #22c55e; font-weight: 500;">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Activo
                                    </span>
                                </td>
                                <td>
                                    <div class="flex gap-2">
                                        <a href="{{ url('/tipos-movimiento/'.$tipo->id.'/edit') }}" 
                                           class="text-green-600 hover:text-green-800"
                                           title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($tipo->movimientos_count == 0)
                                            <button onclick="if(confirm('¿Eliminar este tipo?')) { document.getElementById('delete-{{ $tipo->id }}').submit(); }"
                                                    class="text-red-600 hover:text-red-800"
                                                    title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <form id="delete-{{ $tipo->id }}" 
                                                  action="{{ url('/tipos-movimiento/'.$tipo->id) }}" 
                                                  method="POST" 
                                                  style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        @else
                                            <span class="text-gray-400" title="No se puede eliminar, tiene movimientos asociados">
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
                {{ $tipos->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 4rem 0; color: var(--text-muted);">
                <i class="fas fa-tags" style="font-size: 4rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                <p style="font-size: 1.125rem;">No hay tipos de movimiento registrados</p>
                <a href="{{ url('/tipos-movimiento/create') }}" class="btn-gray" style="margin-top: 1rem; display: inline-block;">
                    <i class="fas fa-plus mr-2"></i>
                    Crear Primer Tipo
                </a>
            </div>
        @endif
    </div>
@endsection