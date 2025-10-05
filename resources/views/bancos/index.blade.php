@extends('layouts.app-modern')

@section('header', 'Gestión de Bancos')

@section('content')
    <!-- Modal de Confirmación de Eliminación -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-2xl p-6 max-w-md w-full mx-4">
            <div class="text-center mb-4">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Confirmar Eliminación</h3>
                <p class="text-gray-600" id="deleteMessage">Esta acción eliminará el banco y todos sus datos asociados. Para confirmar, escriba <strong>BORRAR</strong> en el campo de abajo.</p>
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
                            class="flex-1 px-4 py-3 bg-red-600 text-gray-900 rounded-lg hover:bg-red-700 transition font-medium disabled:bg-gray-300 disabled:cursor-not-allowed">
                        <i class="fas fa-trash mr-2"></i>
                        Eliminar Banco
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="space-y-6">
        <!-- Botón de Nuevo Banco -->
        <div class="flex justify-end">
            <a href="{{ route('bancos.create') }}" class="btn-primary group">
                <i class="fas fa-plus-circle text-2xl text-gray-900 group-hover:animate-pulse"></i>
                <span class="text-lg font-bold text-gray-900">
                    <i class="fas fa-university mr-2"></i>Nuevo Banco
                </span>
                <i class="fas fa-arrow-right text-xl ml-2 text-gray-900 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>

        @if(session('success'))
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-800 p-5 rounded-xl shadow-md fade-in flex items-center">
            <span class="text-3xl mr-3 animate-bounce">✅</span>
            <div>
                <p class="font-bold text-lg">¡Éxito!</p>
                <p class="text-base">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="bg-gradient-to-r from-red-50 to-pink-50 border-l-4 border-red-500 text-red-800 p-5 rounded-xl shadow-md fade-in flex items-center">
            <span class="text-3xl mr-3 animate-pulse">⚠️</span>
            <div>
                <p class="font-bold text-lg">¡Atención!</p>
                <p class="text-base">{{ session('error') }}</p>
            </div>
        </div>
        @endif

        <div class="card-shadow rounded-xl overflow-hidden border-2 border-indigo-200" style="background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(10px);">
            <div class="bg-gradient-to-r from-indigo-200 via-purple-200 to-pink-200 p-5 rounded-t-xl">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <span class="text-2xl mr-3">🏛️</span>
                    Lista de Instituciones Bancarias
                    <span class="ml-auto text-sm bg-gray-100 px-3 py-1 rounded-full text-gray-900 font-semibold">📊 Total: {{ $bancos->count() }}</span>
                </h3>
            </div>
            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead style="background: linear-gradient(to right, #dbeafe, #bfdbfe, #93c5fd);" class="border-b-2 border-blue-300">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-bold text-indigo-900 uppercase tracking-wider">
                                    <i class="fas fa-university mr-2 text-lg text-indigo-600"></i> Nombre
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-indigo-900 uppercase tracking-wider">
                                    <i class="fas fa-barcode mr-2 text-lg text-blue-600"></i> Código
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-indigo-900 uppercase tracking-wider">
                                    <i class="fas fa-globe mr-2 text-lg text-cyan-600"></i> SWIFT
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-indigo-900 uppercase tracking-wider">
                                    <i class="fas fa-phone mr-2 text-lg text-green-600"></i> Teléfono
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-indigo-900 uppercase tracking-wider">
                                    <i class="fas fa-toggle-on mr-2 text-lg text-teal-600"></i> Estado
                                </th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-indigo-900 uppercase tracking-wider">
                                    <i class="fas fa-cogs mr-2 text-lg text-gray-600"></i> Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/50">
                            @forelse($bancos as $index => $banco)
                            @php
                                $colors = [
                                    'bg-gradient-to-r from-blue-100 via-indigo-50 to-purple-100',
                                    'bg-gradient-to-r from-purple-100 via-pink-50 to-rose-100',
                                    'bg-gradient-to-r from-emerald-100 via-green-50 to-teal-100',
                                    'bg-gradient-to-r from-amber-100 via-yellow-50 to-orange-100',
                                    'bg-gradient-to-r from-cyan-100 via-sky-50 to-blue-100',
                                    'bg-gradient-to-r from-pink-100 via-rose-50 to-red-100',
                                    'bg-gradient-to-r from-indigo-100 via-violet-50 to-purple-100',
                                    'bg-gradient-to-r from-teal-100 via-cyan-50 to-sky-100',
                                ];
                                $rowColor = $colors[$index % count($colors)];
                                
                                $bankName = strtoupper($banco->nombre);
                                $icon = '🏦';
                                if (str_contains($bankName, 'BANAMEX') || str_contains($bankName, 'CITIBANAMEX')) $icon = '🏛️';
                                elseif (str_contains($bankName, 'BBVA') || str_contains($bankName, 'BANCOMER')) $icon = '🏦';
                                elseif (str_contains($bankName, 'SANTANDER')) $icon = '🏧';
                                elseif (str_contains($bankName, 'HSBC')) $icon = '🌐';
                                elseif (str_contains($bankName, 'SCOTIABANK')) $icon = '🏴󠁧󠁢󠁳󠁣󠁴󠁿';
                                elseif (str_contains($bankName, 'BANORTE')) $icon = '🏪';
                                elseif (str_contains($bankName, 'INBURSA')) $icon = '🏬';
                                elseif (str_contains($bankName, 'AZTECA')) $icon = '⚡';
                                elseif (str_contains($bankName, 'EFECTIVO') || str_contains($bankName, 'CAJA')) $icon = '💵';
                            @endphp
                            <tr style="background: linear-gradient(to right, {{ $index % 2 == 0 ? '#dbeafe, #e0e7ff, #ede9fe' : '#fce7f3, #fde2e4, #fee2e2' }})" class="hover:shadow-xl hover:scale-[1.02] transition-all duration-300 border-l-4 border-indigo-400">
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 rounded-2xl shadow-md flex items-center justify-center mr-4 transform hover:rotate-6 transition-transform" style="background: linear-gradient(135deg, #ffffff, #f3f4f6);">
                                            <i class="fas fa-{{ str_contains(strtoupper($banco->nombre), 'SANTANDER') ? 'university text-red-600' : (str_contains(strtoupper($banco->nombre), 'BBVA') ? 'landmark text-blue-600' : (str_contains(strtoupper($banco->nombre), 'BANAMEX') ? 'building text-orange-600' : 'piggy-bank text-purple-600')) }} text-2xl"></i>
                                        </div>
                                        <div class="text-base font-semibold text-gray-800 editable-field"
                                             data-editable="true"
                                             data-field="nombre"
                                             data-entity="bancos"
                                             data-id="{{ $banco->id }}"
                                             data-value="{{ $banco->nombre }}"
                                             data-type="inline">
                                            {{ $banco->nombre }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="text-xl mr-2">🆔</span>
                                        <span class="text-base font-medium text-gray-700 bg-blue-100 px-3 py-1 rounded-lg editable-field"
                                         data-editable="true"
                                         data-field="codigo"
                                         data-entity="bancos"
                                         data-id="{{ $banco->id }}"
                                         data-value="{{ $banco->codigo }}"
                                         data-type="inline">
                                            {{ $banco->codigo ?? 'Sin código' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="text-xl mr-2">🌍</span>
                                        <span class="bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-800 px-3 py-1.5 rounded-lg text-base font-mono font-semibold shadow-sm editable-field"
                                              data-editable="true"
                                              data-field="swift"
                                              data-entity="bancos"
                                              data-id="{{ $banco->id }}"
                                              data-value="{{ $banco->swift }}"
                                              data-type="inline">
                                            {{ $banco->swift ?? 'N/A' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex items-center">
                                        @if($banco->telefono)
                                            <span class="text-xl mr-2">📞</span>
                                            <span class="text-base font-medium text-gray-700 bg-green-100 px-3 py-1 rounded-lg">
                                                {{ $banco->telefono }}
                                            </span>
                                        @else
                                            <span class="text-xl mr-2">🔇</span>
                                            <span class="text-base text-gray-400 italic">Sin teléfono</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    @if($banco->activo)
                                        <span class="px-4 py-2 inline-flex items-center text-base font-bold rounded-xl bg-gradient-to-r from-green-100 to-emerald-100 text-green-800 shadow-sm">
                                            <span class="text-lg mr-2">✅</span> Activo
                                        </span>
                                    @else
                                        <span class="px-4 py-2 inline-flex items-center text-base font-bold rounded-xl bg-gradient-to-r from-red-100 to-pink-100 text-red-800 shadow-sm">
                                            <span class="text-lg mr-2">❌</span> Inactivo
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('bancos.show', $banco) }}" 
                                           class="group inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-r from-blue-100 to-cyan-100 hover:from-blue-200 hover:to-cyan-200 transition-all transform hover:scale-110 shadow-md"
                                           title="Ver detalles">
                                            <span class="text-2xl group-hover:animate-pulse">👁️</span>
                                        </a>
                                        <a href="{{ route('bancos.edit', $banco) }}" 
                                           class="group inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-r from-indigo-100 to-purple-100 hover:from-indigo-200 hover:to-purple-200 transition-all transform hover:scale-110 shadow-md"
                                           title="Editar">
                                            <span class="text-2xl group-hover:animate-pulse">✏️</span>
                                        </a>
                                        <button type="button" 
                                                onclick="openDeleteModal('{{ route('bancos.destroy', $banco) }}', '{{ $banco->nombre }}', {{ $banco->cuentas ? $banco->cuentas->count() : 0 }})"
                                                class="group inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-r from-red-100 to-pink-100 hover:from-red-200 hover:to-pink-200 transition-all transform hover:scale-110 shadow-md"
                                                title="Eliminar">
                                            <span class="text-2xl group-hover:animate-bounce">🗑️</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Fila de detalles expandible -->
                            <tr id="detail-banco-{{ $banco->id }}" class="hidden detail-row bg-gray-50">
                                <td colspan="6" class="px-8 py-4">
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                        <div>
                                            <p class="text-gray-600 font-semibold">Dirección:</p>
                                            <p>{{ $banco->direccion ?: 'No especificada' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-gray-600 font-semibold">Email:</p>
                                            <p>{{ $banco->email ?: 'No especificado' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-gray-600 font-semibold">Sitio Web:</p>
                                            @if($banco->sitio_web)
                                                <a href="{{ $banco->sitio_web }}" target="_blank" class="text-blue-600 hover:underline">
                                                    {{ $banco->sitio_web }}
                                                </a>
                                            @else
                                                <p>No especificado</p>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-gray-600 font-semibold">Fecha Registro:</p>
                                            <p>{{ $banco->created_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                        <div class="col-span-2 md:col-span-4">
                                            <p class="text-gray-600 font-semibold">Información Adicional:</p>
                                            <div class="mt-1 space-y-1">
                                                <p><span class="font-semibold">Total de Cuentas:</span> {{ $banco->cuentas ? $banco->cuentas->count() : 0 }}</p>
                                                @if($banco->cuentas && $banco->cuentas->count() > 0)
                                                    <p><span class="font-semibold">Saldo Total en Cuentas:</span> ${{ number_format($banco->cuentas->sum('saldo_actual'), 2) }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr class="bg-gradient-to-r from-gray-100 to-gray-50">
                                <td colspan="6" class="px-6 py-8 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-inbox text-gray-300 text-5xl mb-3"></i>
                                        <p class="text-gray-500 text-lg">No hay bancos registrados</p>
                                        <p class="text-gray-400 text-sm mt-1">Comience agregando un nuevo banco</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Paginación -->
                @if($bancos->hasPages())
                <div class="mt-6 border-t border-gray-200 pt-4">
                    {{ $bancos->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <script>
        let deleteUrl = '';
        
        function openDeleteModal(url, bankName, accountCount) {
            deleteUrl = url;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('confirmText').value = '';
            document.getElementById('confirmDeleteBtn').disabled = true;
            document.getElementById('deleteForm').action = url;
            
            // Update message if bank has accounts
            const message = document.getElementById('deleteMessage');
            if (accountCount > 0) {
                message.innerHTML = `<span class="text-red-600 font-bold">ADVERTENCIA:</span> El banco "${bankName}" tiene ${accountCount} cuenta(s) asociada(s). Esta acción eliminará el banco pero NO las cuentas. Para confirmar, escriba <strong>BORRAR</strong> en el campo de abajo.`;
            } else {
                message.innerHTML = `Esta acción eliminará el banco "${bankName}" y todos sus datos. Para confirmar, escriba <strong>BORRAR</strong> en el campo de abajo.`;
            }
            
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
    </script>
@endsection