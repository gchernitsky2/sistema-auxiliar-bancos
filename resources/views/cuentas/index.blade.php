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
                            class="flex-1 px-4 py-3 bg-red-100 text-gray-900 border border-red-300 rounded-lg hover:bg-red-200 transition font-medium disabled:bg-gray-300 disabled:cursor-not-allowed">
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
        <div class="bg-white/95 backdrop-blur-sm card-shadow rounded-xl overflow-hidden border-2 border-white/50">
            <div class="bg-gradient-to-r from-violet-500 via-purple-500 to-pink-500 p-5 rounded-t-xl">
                <h3 class="text-xl font-bold text-gray-900 flex items-center drop-shadow-lg">
                    <span class="text-2xl mr-3">💳</span>
                    Lista de Cuentas Bancarias
                    <span class="ml-auto text-sm bg-white/20 px-3 py-1 rounded-full">💵 Total: {{ $cuentas->count() }}</span>
                </h3>
            </div>
            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead style="background: linear-gradient(to right, #e9d5ff, #d8b4fe, #c084fc);" class="border-b-2 border-purple-300">
                            <tr>
                                <th class="px-3 py-4 text-center text-sm font-bold text-purple-900 uppercase tracking-wider">
                                    <span class="text-lg">⭐</span> Principal
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-purple-900 uppercase tracking-wider">
                                    <span class="text-lg mr-2">🏦</span> Banco
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-purple-900 uppercase tracking-wider">
                                    <span class="text-lg mr-2">🔢</span> Número de Cuenta
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-purple-900 uppercase tracking-wider">
                                    <span class="text-lg mr-2">🏷️</span> Nombre
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-purple-900 uppercase tracking-wider">
                                    <span class="text-lg mr-2">📋</span> Tipo
                                </th>
                                <th class="px-6 py-4 text-right text-sm font-bold text-purple-900 uppercase tracking-wider">
                                    <span class="text-lg mr-2">💰</span> Saldo Actual
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-purple-900 uppercase tracking-wider">
                                    <span class="text-lg mr-2">✅</span> Estado
                                </th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-purple-900 uppercase tracking-wider">
                                    <span class="text-lg mr-2">⚙️</span> Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/50">
                            @forelse($cuentas as $index => $cuenta)
                            @php
                                $colors = [
                                    'bg-gradient-to-r from-violet-100 via-purple-50 to-pink-100',
                                    'bg-gradient-to-r from-pink-100 via-rose-50 to-red-100',
                                    'bg-gradient-to-r from-blue-100 via-cyan-50 to-sky-100',
                                    'bg-gradient-to-r from-emerald-100 via-green-50 to-teal-100',
                                    'bg-gradient-to-r from-amber-100 via-yellow-50 to-orange-100',
                                    'bg-gradient-to-r from-indigo-100 via-blue-50 to-violet-100',
                                    'bg-gradient-to-r from-cyan-100 via-teal-50 to-emerald-100',
                                    'bg-gradient-to-r from-rose-100 via-pink-50 to-purple-100',
                                ];
                                $rowColor = $cuenta->es_principal ? 'bg-gradient-to-r from-yellow-200 via-amber-100 to-orange-200 border-l-4 border-yellow-500 shadow-lg' : $colors[$index % count($colors)];
                            @endphp
                            @php
                                $bgStyle = $cuenta->es_principal 
                                    ? 'background: linear-gradient(to right, #fef3c7, #fde68a, #fcd34d);' 
                                    : 'background: linear-gradient(to right, ' . 
                                        ['#ddd6fe, #e9d5ff, #f3e8ff', '#fce7f3, #fbcfe8, #f9a8d4', '#dbeafe, #bfdbfe, #93c5fd', 
                                         '#d1fae5, #a7f3d0, #6ee7b7', '#fed7aa, #fdba74, #fb923c', '#e0e7ff, #c7d2fe, #a5b4fc'][$index % 6] . ');';
                            @endphp
                            <tr style="{{ $bgStyle }}" class="hover:shadow-xl hover:scale-[1.02] transition-all duration-300 {{ $cuenta->es_principal ? 'border-l-4 border-yellow-500' : '' }}">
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
                                        @php
                                            $bankName = strtoupper($cuenta->banco->nombre);
                                            $bankIcon = '🏦';
                                            if (str_contains($bankName, 'BANAMEX') || str_contains($bankName, 'CITIBANAMEX')) $bankIcon = '🏛️';
                                            elseif (str_contains($bankName, 'BBVA') || str_contains($bankName, 'BANCOMER')) $bankIcon = '🏦';
                                            elseif (str_contains($bankName, 'SANTANDER')) $bankIcon = '🏧';
                                            elseif (str_contains($bankName, 'HSBC')) $bankIcon = '🌐';
                                            elseif (str_contains($bankName, 'SCOTIABANK')) $bankIcon = '🏴󠁧󠁢󠁳󠁣󠁴󠁿';
                                            elseif (str_contains($bankName, 'BANORTE')) $bankIcon = '🏪';
                                            elseif (str_contains($bankName, 'INBURSA')) $bankIcon = '🏬';
                                            elseif (str_contains($bankName, 'AZTECA')) $bankIcon = '⚡';
                                        @endphp
                                        <div class="w-12 h-12 rounded-2xl shadow-md flex items-center justify-center mr-4 transform hover:rotate-6 transition-transform" style="background: linear-gradient(135deg, #ffffff, #f3f4f6);">
                                            <i class="fas fa-university text-2xl text-indigo-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-base font-semibold text-gray-800">{{ $cuenta->banco->nombre }}</p>
                                            <p class="text-sm text-gray-600 flex items-center">
                                                <span class="mr-1">🆔</span>
                                                {{ $cuenta->banco->codigo ?? 'N/A' }}
                                            </p>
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
                                <td class="px-6 py-5 whitespace-nowrap">
                                    @php
                                        $tiposEmoji = [
                                            'corriente' => '💸',
                                            'ahorros' => '🐷',
                                            'inversion' => '📈',
                                            'credito' => '💳'
                                        ];
                                        $tipoEmoji = $tiposEmoji[$cuenta->tipo_cuenta] ?? '💼';
                                        $tipoColor = [
                                            'corriente' => 'from-blue-100 to-cyan-100',
                                            'ahorros' => 'from-green-100 to-emerald-100',
                                            'inversion' => 'from-purple-100 to-violet-100',
                                            'credito' => 'from-orange-100 to-amber-100'
                                        ][$cuenta->tipo_cuenta] ?? 'from-gray-100 to-slate-100';
                                    @endphp
                                    <div class="inline-flex items-center bg-gradient-to-r {{ $tipoColor }} px-3 py-1.5 rounded-lg shadow-sm">
                                        <span class="text-2xl mr-2">{{ $tipoEmoji }}</span>
                                        <span class="text-base font-semibold capitalize text-gray-800">{{ $cuenta->tipo_cuenta }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap text-right">
                                    <div class="inline-flex flex-col items-end">
                                        <div class="inline-flex items-center {{ $cuenta->saldo_actual >= 0 ? 'bg-gradient-to-r from-green-100 to-emerald-100' : 'bg-gradient-to-r from-red-100 to-pink-100' }} px-4 py-2 rounded-xl shadow-sm">
                                            <span class="text-xl mr-2">{{ $cuenta->saldo_actual >= 0 ? '💰' : '📉' }}</span>
                                            <span class="text-lg font-bold {{ $cuenta->saldo_actual >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                                ${{ number_format($cuenta->saldo_actual, 2) }}
                                            </span>
                                        </div>
                                        <span class="text-sm text-gray-600 mt-1 flex items-center">
                                            <span class="text-sm mr-1">🌎</span>
                                            {{ $cuenta->moneda }}
                                        </span>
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
                                <td class="px-6 py-5 whitespace-nowrap text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('cuentas.show', $cuenta) }}" 
                                           class="group inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-r from-blue-100 to-cyan-100 hover:from-blue-200 hover:to-cyan-200 transition-all transform hover:scale-110 shadow-md"
                                           title="Ver detalles">
                                            <span class="text-2xl group-hover:animate-pulse">👁️</span>
                                        </a>
                                        <a href="{{ route('cuentas.edit', $cuenta) }}" 
                                           class="group inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-r from-indigo-100 to-purple-100 hover:from-indigo-200 hover:to-purple-200 transition-all transform hover:scale-110 shadow-md"
                                           title="Editar">
                                            <span class="text-2xl group-hover:animate-pulse">✏️</span>
                                        </a>
                                        <button type="button" 
                                                onclick="openDeleteModal('{{ route('cuentas.destroy', $cuenta) }}', '{{ $cuenta->nombre_cuenta }}')"
                                                class="group inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-r from-red-100 to-pink-100 hover:from-red-200 hover:to-pink-200 transition-all transform hover:scale-110 shadow-md"
                                                title="Eliminar">
                                            <span class="text-2xl group-hover:animate-bounce">🗑️</span>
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
                            <tr class="bg-gradient-to-r from-gray-100 to-gray-50">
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