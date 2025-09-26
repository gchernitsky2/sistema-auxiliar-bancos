@extends('layouts.app-modern')

@section('header', 'Cuentas Bancarias')

@section('content')
    <!-- Modal de Confirmación de Eliminación -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-2xl p-6 max-w-md w-full mx-4">
            <div class="text-center mb-4">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Confirmar Eliminación</h3>
                <p class="text-gray-600">Esta acción no se puede deshacer. Para confirmar, escriba <strong>BORRAR</strong> en el campo de abajo.</p>
            </div>
            
            <form id="deleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                
                <input type="text" 
                       id="confirmText" 
                       placeholder="Escriba BORRAR para confirmar"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent mb-4"
                       autocomplete="off">
                
                <div class="flex space-x-3">
                    <button type="button" 
                            onclick="closeDeleteModal()"
                            class="flex-1 px-4 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium">
                        Cancelar
                    </button>
                    <button type="submit" 
                            id="confirmDeleteBtn"
                            disabled
                            class="flex-1 px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium disabled:bg-gray-300 disabled:cursor-not-allowed">
                        <i class="fas fa-trash mr-2"></i>
                        Eliminar Cuenta
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div class="space-y-6">
        <!-- Botón de Nueva Cuenta -->
        <div class="flex justify-end">
            <a href="{{ route('cuentas.create') }}" class="btn-primary flex items-center">
                <i class="fas fa-plus-circle mr-2"></i>
                Nueva Cuenta
            </a>
        </div>

        @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg fade-in">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg fade-in">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
        @endif

        <!-- Tabla de Cuentas -->
        <div class="bg-surface card-shadow rounded-xl overflow-hidden">
            <div class="gradient-header p-4">
                <h3 class="text-lg font-semibold text-white flex items-center">
                    <i class="fas fa-credit-card mr-2"></i>
                    Lista de Cuentas Bancarias
                </h3>
            </div>
            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-3 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-star mr-1"></i> Principal
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-university mr-1"></i> Banco
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-hashtag mr-1"></i> Número de Cuenta
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-tag mr-1"></i> Nombre
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-list mr-1"></i> Tipo
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-wallet mr-1"></i> Saldo Actual
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-toggle-on mr-1"></i> Estado
                                </th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-cogs mr-1"></i> Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($cuentas as $cuenta)
                            <tr class="hover:bg-gray-50 transition {{ $cuenta->es_principal ? 'bg-primary/5' : '' }}">
                                <td class="px-3 py-4 text-center">
                                    <input type="checkbox" 
                                           id="principal-{{ $cuenta->id }}"
                                           class="w-5 h-5 rounded border-gray-300 text-primary focus:ring-primary cursor-pointer principal-checkbox"
                                           data-cuenta-id="{{ $cuenta->id }}"
                                           {{ $cuenta->es_principal ? 'checked' : '' }}
                                           onchange="setPrincipalAccount({{ $cuenta->id }}, this.checked)">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                            <i class="fas fa-university text-primary"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $cuenta->banco->nombre }}</p>
                                            <p class="text-xs text-gray-500">{{ $cuenta->banco->codigo ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-mono bg-gray-100 px-2 py-1 rounded">
                                        {{ $cuenta->numero_cuenta }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $cuenta->nombre_cuenta }}</p>
                                        @if($cuenta->titular)
                                            <p class="text-xs text-gray-500">{{ $cuenta->titular }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $tipos = [
                                            'corriente' => ['icon' => 'fa-money-check', 'color' => 'blue'],
                                            'ahorros' => ['icon' => 'fa-piggy-bank', 'color' => 'green'],
                                            'inversion' => ['icon' => 'fa-chart-line', 'color' => 'purple'],
                                            'credito' => ['icon' => 'fa-credit-card', 'color' => 'orange']
                                        ];
                                        $tipo = $tipos[$cuenta->tipo_cuenta] ?? ['icon' => 'fa-wallet', 'color' => 'gray'];
                                    @endphp
                                    <div class="flex items-center">
                                        <i class="fas {{ $tipo['icon'] }} text-{{ $tipo['color'] }}-500 mr-2"></i>
                                        <span class="text-sm capitalize">{{ $cuenta->tipo_cuenta }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div>
                                        <p class="text-lg font-bold {{ $cuenta->saldo_actual >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                            ${{ number_format($cuenta->saldo_actual, 2) }}
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $cuenta->moneda }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($cuenta->activa)
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i> Activa
                                        </span>
                                    @else
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            <i class="fas fa-times-circle mr-1"></i> Inactiva
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('cuentas.show', $cuenta) }}" 
                                           class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-blue-100 text-blue-600 hover:bg-blue-200 transition"
                                           title="Ver detalles">
                                            <i class="fas fa-eye text-lg"></i>
                                        </a>
                                        <a href="{{ route('cuentas.edit', $cuenta) }}" 
                                           class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-indigo-100 text-indigo-600 hover:bg-indigo-200 transition"
                                           title="Editar">
                                            <i class="fas fa-edit text-lg"></i>
                                        </a>
                                        <button type="button" 
                                                onclick="openDeleteModal('{{ route('cuentas.destroy', $cuenta) }}', '{{ $cuenta->nombre_cuenta }}')"
                                                class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-red-100 text-red-600 hover:bg-red-200 transition"
                                                title="Eliminar">
                                            <i class="fas fa-trash text-lg"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Fila de detalles expandible -->
                            <tr id="detail-cuenta-{{ $cuenta->id }}" class="hidden detail-row bg-gray-50">
                                <td colspan="8" class="px-8 py-4">
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                        <div>
                                            <p class="text-gray-600 font-semibold">Titular:</p>
                                            <p>{{ $cuenta->titular ?: 'No especificado' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-gray-600 font-semibold">CLABE:</p>
                                            <p class="font-mono">{{ $cuenta->clabe ?: 'No especificada' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-gray-600 font-semibold">Fecha Apertura:</p>
                                            <p>{{ $cuenta->fecha_apertura ? $cuenta->fecha_apertura->format('d/m/Y') : 'No especificada' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-gray-600 font-semibold">Saldo Inicial:</p>
                                            <p class="font-bold">${{ number_format($cuenta->saldo_inicial, 2) }}</p>
                                        </div>
                                        @if($cuenta->descripcion)
                                        <div class="col-span-2 md:col-span-4">
                                            <p class="text-gray-600 font-semibold">Descripción:</p>
                                            <p>{{ $cuenta->descripcion }}</p>
                                        </div>
                                        @endif
                                        <div class="col-span-2 md:col-span-4">
                                            <p class="text-gray-600 font-semibold">Información del Banco:</p>
                                            <p>{{ $cuenta->banco->nombre }} - Código: {{ $cuenta->banco->codigo ?: 'N/A' }} - SWIFT: {{ $cuenta->banco->swift ?: 'N/A' }}</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-inbox text-gray-300 text-5xl mb-3"></i>
                                        <p class="text-gray-500 text-lg">No hay cuentas bancarias registradas</p>
                                        <p class="text-gray-400 text-sm mt-1">Comience agregando una nueva cuenta</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Paginación -->
                @if($cuentas->hasPages())
                <div class="mt-6 border-t border-gray-200 pt-4">
                    {{ $cuentas->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <script>
        let deleteUrl = '';
        
        function openDeleteModal(url, accountName) {
            deleteUrl = url;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('confirmText').value = '';
            document.getElementById('confirmDeleteBtn').disabled = true;
            document.getElementById('deleteForm').action = url;
            
            // Focus on input field
            setTimeout(() => {
                document.getElementById('confirmText').focus();
            }, 100);
        }
        
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('confirmText').value = '';
            document.getElementById('confirmDeleteBtn').disabled = true;
        }
        
        // Enable/disable delete button based on input
        document.getElementById('confirmText').addEventListener('input', function(e) {
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            if (e.target.value.toUpperCase() === 'BORRAR') {
                confirmBtn.disabled = false;
            } else {
                confirmBtn.disabled = true;
            }
        });
        
        // Close modal on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });
        
        // Close modal on background click
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
        
        // Handle principal account selection
        function setPrincipalAccount(cuentaId, isChecked) {
            if (!isChecked) {
                // No permitir desmarcar si no hay otra cuenta principal
                return;
            }
            
            fetch(`/cuentas/${cuentaId}/set-principal`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    es_principal: isChecked
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Desmarcar todas las otras checkboxes
                    document.querySelectorAll('.principal-checkbox').forEach(checkbox => {
                        if (checkbox.dataset.cuentaId != cuentaId) {
                            checkbox.checked = false;
                            // Quitar el fondo de la fila
                            checkbox.closest('tr').classList.remove('bg-primary/5');
                        } else {
                            // Agregar el fondo a la fila seleccionada
                            checkbox.closest('tr').classList.add('bg-primary/5');
                        }
                    });
                    
                    // Mostrar mensaje de éxito
                    const successDiv = document.createElement('div');
                    successDiv.className = 'bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg fade-in mb-4';
                    successDiv.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Cuenta principal actualizada exitosamente';
                    document.querySelector('.space-y-6').insertBefore(successDiv, document.querySelector('.space-y-6').firstChild.nextSibling);
                    
                    setTimeout(() => successDiv.remove(), 3000);
                } else {
                    // Revertir el cambio si hay error
                    document.getElementById(`principal-${cuentaId}`).checked = !isChecked;
                    alert(data.message || 'Error al actualizar la cuenta principal');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById(`principal-${cuentaId}`).checked = !isChecked;
                alert('Error al actualizar la cuenta principal');
            });
        }
    </script>
@endsection