@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Gestión de Cuentas Bancarias';
    @endphp

    <!-- Actions Bar -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-wallet mr-2" style="color: var(--accent);"></i>
                Cuentas Bancarias
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Administra todas las cuentas bancarias del sistema
            </p>
        </div>
        <div>
            <a href="{{ url('/cuentas/create') }}" class="btn-gray">
                <i class="fas fa-plus mr-2"></i>
                Nueva Cuenta
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="gray-card mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                    Buscar por nombre
                </label>
                <input type="text" class="input-gray" placeholder="Nombre de cuenta...">
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                    Banco
                </label>
                <select class="input-gray">
                    <option>Todos los bancos</option>
                    @foreach(\App\Models\Banco::all() as $banco)
                        <option value="{{ $banco->id }}">{{ $banco->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                    Tipo de cuenta
                </label>
                <select class="input-gray">
                    <option>Todos los tipos</option>
                    <option>Ahorro</option>
                    <option>Corriente</option>
                    <option>Inversión</option>
                </select>
            </div>
            <div class="flex items-end">
                <button class="btn-gray-outline w-full">
                    <i class="fas fa-search mr-2"></i>
                    Filtrar
                </button>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="gray-card">
        @php
            $cuentas = \App\Models\CuentaBancaria::with('banco')->paginate(10);
        @endphp

        @if($cuentas->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Banco</th>
                            <th>Número de Cuenta</th>
                            <th>Tipo</th>
                            <th>Saldo Inicial</th>
                            <th>Estado</th>
                            <th>Cuenta por Defecto</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cuentas as $cuenta)
                            <tr>
                                <td>{{ $cuenta->id }}</td>
                                <td style="font-weight: 500;">{{ $cuenta->nombre }}</td>
                                <td>
                                    <span class="badge-gray">
                                        {{ $cuenta->banco->nombre ?? 'Sin banco' }}
                                    </span>
                                </td>
                                <td>{{ $cuenta->numero_cuenta }}</td>
                                <td>{{ ucfirst($cuenta->tipo_cuenta ?? 'N/A') }}</td>
                                <td style="font-weight: 600; color: var(--text-primary);">
                                    ${{ number_format($cuenta->saldo_inicial ?? 0, 2) }}
                                </td>
                                <td>
                                    @if($cuenta->activa ?? true)
                                        <span style="color: #22c55e; font-weight: 500;">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Activa
                                        </span>
                                    @else
                                        <span style="color: #ef4444; font-weight: 500;">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Inactiva
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <input type="checkbox"
                                           class="w-5 h-5 text-blue-600 cursor-pointer"
                                           {{ $cuenta->es_cuenta_por_defecto ? 'checked' : '' }}
                                           onchange="toggleCuentaPorDefecto({{ $cuenta->id }}, this.checked)"
                                           title="Marcar como cuenta por defecto">
                                </td>
                                <td class="actions">
                                    <div class="flex gap-2">
                                        <button onclick="crudManager.showDetails('cuenta', '{{ $cuenta->id }}')" 
                                                class="text-blue-600 hover:text-blue-800"
                                                title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="crudManager.showDetails('cuenta', '{{ $cuenta->id }}'); setTimeout(() => crudManager.enableEdit(), 100);" 
                                                class="text-green-600 hover:text-green-800"
                                                title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="crudManager.confirmDelete('cuenta', '{{ $cuenta->id }}')"
                                                class="delete-btn text-red-600 hover:text-red-800"
                                                data-id="{{ $cuenta->id }}"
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
                {{ $cuentas->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 4rem 0; color: var(--text-muted);">
                <i class="fas fa-folder-open" style="font-size: 4rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                <p style="font-size: 1.125rem;">No hay cuentas bancarias registradas</p>
                <a href="{{ url('/cuentas/create') }}" class="btn-gray" style="margin-top: 1rem; display: inline-block;">
                    <i class="fas fa-plus mr-2"></i>
                    Crear Primera Cuenta
                </a>
            </div>
        @endif
    </div>

    <script>
    function toggleCuentaPorDefecto(cuentaId, isChecked) {
        fetch(`/cuentas/${cuentaId}/set-por-defecto`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ es_cuenta_por_defecto: isChecked })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                // Si se marcó como por defecto, desmarcar todos los demás checkboxes
                if(isChecked) {
                    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
                        if(checkbox.onchange && checkbox.onchange.toString().includes('toggleCuentaPorDefecto')) {
                            if(!checkbox.onchange.toString().includes(`${cuentaId},`)) {
                                checkbox.checked = false;
                            }
                        }
                    });
                }
                // Mostrar mensaje de éxito
                alert(data.message || 'Cuenta actualizada correctamente');
            } else {
                alert('Error al actualizar la cuenta');
                // Revertir el checkbox
                event.target.checked = !isChecked;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al actualizar la cuenta');
            // Revertir el checkbox
            event.target.checked = !isChecked;
        });
    }
    </script>
@endsection