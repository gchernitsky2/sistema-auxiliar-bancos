@extends('layouts.app-gray')

@section('header', 'Revisar y Verificar Registros Importados')

@section('content')
<div class="max-w-full mx-auto px-4">
    <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-clipboard-check mr-2 text-purple-500"></i>
                    Paso 3: Revisar y Verificar Registros
                </h2>
                <p class="text-gray-600 mt-2">
                    Revisa cada registro y verif ícalo 5 veces antes de aprobarlo para importación final.
                </p>
            </div>

            <div class="flex gap-3">
                <button onclick="aprobarSeleccionados()" class="px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-semibold shadow-lg">
                    <i class="fas fa-check-double mr-2"></i>
                    Aprobar Seleccionados
                </button>

                <a href="{{ route('importar-auxiliar.index') }}" class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Volver
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- Instrucciones -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6 mb-6 border-2 border-blue-200">
            <h3 class="text-lg font-bold text-gray-800 mb-3">
                <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                Proceso de Verificación
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-700">
                <div class="flex items-start gap-2">
                    <div class="flex-shrink-0 w-8 h-8 bg-blue-500 text-white rounded-full flex items-center justify-center font-bold">1</div>
                    <div>
                        <p class="font-semibold">Edita los datos</p>
                        <p class="text-xs text-gray-600">Haz clic en cualquier celda para editarla</p>
                    </div>
                </div>
                <div class="flex items-start gap-2">
                    <div class="flex-shrink-0 w-8 h-8 bg-green-500 text-white rounded-full flex items-center justify-center font-bold">2</div>
                    <div>
                        <p class="font-semibold">Verifica 5 veces</p>
                        <p class="text-xs text-gray-600">Haz clic en el botón "Verificar" 5 veces por registro</p>
                    </div>
                </div>
                <div class="flex items-start gap-2">
                    <div class="flex-shrink-0 w-8 h-8 bg-purple-500 text-white rounded-full flex items-center justify-center font-bold">3</div>
                    <div>
                        <p class="font-semibold">Aprobar</p>
                        <p class="text-xs text-gray-600">Selecciona y aprueba los registros verificados</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Registros -->
    @if($registros->count() > 0)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200" id="tabla-registros">
                    <thead class="bg-gradient-to-r from-gray-100 to-gray-200">
                        <tr>
                            <th class="px-3 py-3 text-center">
                                <input type="checkbox" id="select-all" class="w-5 h-5 cursor-pointer">
                            </th>
                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase">Archivo/Fila</th>
                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase">Fecha</th>
                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase">Cuenta</th>
                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase">Tipo</th>
                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase">Beneficiario</th>
                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase">Descripción</th>
                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase">Monto</th>
                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase">Cliente</th>
                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase">Clase</th>
                            <th class="px-3 py-3 text-center text-xs font-bold text-gray-700 uppercase">Verificado</th>
                            <th class="px-3 py-3 text-center text-xs font-bold text-gray-700 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($registros as $registro)
                        <tr class="hover:bg-gray-50" data-id="{{ $registro->id }}">
                            <td class="px-3 py-3 text-center">
                                <input type="checkbox" class="select-registro w-5 h-5 cursor-pointer" value="{{ $registro->id }}">
                            </td>
                            <td class="px-3 py-2">
                                <div class="text-xs font-semibold text-gray-900">{{ Str::limit($registro->archivo_origen, 20) }}</div>
                                <div class="text-xs text-gray-500">Fila {{ $registro->fila_origen }}</div>
                            </td>
                            <td class="px-3 py-2">
                                <input type="date"
                                       class="campo-editable w-full px-2 py-1 text-sm border border-gray-300 rounded"
                                       data-id="{{ $registro->id }}"
                                       data-campo="fecha"
                                       value="{{ $registro->fecha ? $registro->fecha->format('Y-m-d') : '' }}">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text"
                                       class="campo-editable w-full px-2 py-1 text-sm border border-gray-300 rounded"
                                       data-id="{{ $registro->id }}"
                                       data-campo="cuenta"
                                       value="{{ $registro->cuenta ?? '' }}">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text"
                                       class="campo-editable w-full px-2 py-1 text-sm border border-gray-300 rounded"
                                       data-id="{{ $registro->id }}"
                                       data-campo="tipo_movimiento"
                                       value="{{ $registro->tipo_movimiento ?? '' }}">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text"
                                       class="campo-editable w-full px-2 py-1 text-sm border border-gray-300 rounded"
                                       data-id="{{ $registro->id }}"
                                       data-campo="beneficiario"
                                       value="{{ $registro->beneficiario ?? '' }}">
                            </td>
                            <td class="px-3 py-2">
                                <textarea class="campo-editable w-full px-2 py-1 text-sm border border-gray-300 rounded"
                                          data-id="{{ $registro->id }}"
                                          data-campo="descripcion"
                                          rows="2">{{ $registro->descripcion ?? '' }}</textarea>
                            </td>
                            <td class="px-3 py-2">
                                <input type="number"
                                       step="0.01"
                                       class="campo-editable w-full px-2 py-1 text-sm border border-gray-300 rounded font-semibold"
                                       data-id="{{ $registro->id }}"
                                       data-campo="monto"
                                       value="{{ $registro->monto ?? '' }}">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text"
                                       class="campo-editable w-full px-2 py-1 text-sm border border-gray-300 rounded"
                                       data-id="{{ $registro->id }}"
                                       data-campo="cliente"
                                       value="{{ $registro->cliente ?? '' }}">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text"
                                       class="campo-editable w-full px-2 py-1 text-sm border border-gray-300 rounded"
                                       data-id="{{ $registro->id }}"
                                       data-campo="clase"
                                       value="{{ $registro->clase ?? '' }}">
                            </td>
                            <td class="px-3 py-3">
                                <div class="flex flex-col items-center gap-2">
                                    <div id="contador-{{ $registro->id }}" class="px-3 py-1 rounded-full text-xs font-bold {{ $registro->verificado ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $registro->veces_verificado }}/5
                                    </div>
                                    @if($registro->verificado)
                                        <i class="fas fa-check-circle text-2xl text-green-500"></i>
                                    @endif
                                </div>
                            </td>
                            <td class="px-3 py-3">
                                <div class="flex flex-col gap-2">
                                    <button onclick="verificarRegistro({{ $registro->id }})"
                                            class="px-3 py-1 bg-blue-500 text-white rounded text-xs hover:bg-blue-600 transition"
                                            id="btn-verificar-{{ $registro->id }}">
                                        <i class="fas fa-check mr-1"></i>Verificar
                                    </button>
                                    <button onclick="eliminarRegistro({{ $registro->id }})"
                                            class="px-3 py-1 bg-red-500 text-white rounded text-xs hover:bg-red-600 transition">
                                        <i class="fas fa-trash mr-1"></i>Eliminar
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="p-4 border-t border-gray-200">
                {{ $registros->links() }}
            </div>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-lg p-12 text-center">
            <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">No hay registros pendientes de revisión</p>
            <a href="{{ route('importar-auxiliar.index') }}" class="mt-4 inline-block px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                <i class="fas fa-upload mr-2"></i>Importar Nuevo Archivo
            </a>
        </div>
    @endif
</div>

<script>
// Select all checkbox
document.getElementById('select-all')?.addEventListener('change', function() {
    document.querySelectorAll('.select-registro').forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

// Edición inline de campos
document.querySelectorAll('.campo-editable').forEach(input => {
    input.addEventListener('blur', function() {
        const id = this.getAttribute('data-id');
        const campo = this.getAttribute('data-campo');
        const valor = this.value;

        actualizarCampo(id, campo, valor);
    });
});

function actualizarCampo(id, campo, valor) {
    fetch(`/importar-auxiliar/${id}/actualizar`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ [campo]: valor })
    })
    .then(response => response.json())
    .then(data => {
        if (!data.success) {
            alert('Error al actualizar: ' + (data.message || 'Error desconocido'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function verificarRegistro(id) {
    fetch(`/importar-auxiliar/${id}/verificar`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Actualizar contador
            const contador = document.getElementById(`contador-${id}`);
            contador.textContent = `${data.veces_verificado}/5`;

            if (data.verificado) {
                contador.classList.remove('bg-yellow-100', 'text-yellow-800');
                contador.classList.add('bg-green-100', 'text-green-800');

                // Agregar ícono de completado
                const fila = document.querySelector(`tr[data-id="${id}"]`);
                const celdaVerificado = fila.querySelector('td:nth-last-child(2)');
                if (!celdaVerificado.querySelector('.fa-check-circle')) {
                    const div = celdaVerificado.querySelector('div');
                    div.innerHTML += '<i class="fas fa-check-circle text-2xl text-green-500 mt-2"></i>';
                }

                // Deshabilitar botón de verificar
                document.getElementById(`btn-verificar-${id}`).disabled = true;
                document.getElementById(`btn-verificar-${id}`).classList.add('opacity-50', 'cursor-not-allowed');
            }

            // Mostrar mensaje
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al verificar el registro');
    });
}

function eliminarRegistro(id) {
    if (!confirm('¿Estás seguro de eliminar este registro?')) {
        return;
    }

    fetch(`/importar-auxiliar/${id}/eliminar`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remover fila de la tabla
            document.querySelector(`tr[data-id="${id}"]`).remove();
            alert('Registro eliminado correctamente');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al eliminar el registro');
    });
}

function aprobarSeleccionados() {
    const checkboxes = document.querySelectorAll('.select-registro:checked');
    const ids = Array.from(checkboxes).map(cb => cb.value);

    if (ids.length === 0) {
        alert('Selecciona al menos un registro para aprobar');
        return;
    }

    if (!confirm(`¿Aprobar ${ids.length} registro(s) seleccionado(s)?\n\nSolo se aprobarán los que hayan sido verificados 5 veces.`)) {
        return;
    }

    fetch('/importar-auxiliar/aprobar-seleccionados', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ ids: ids })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al aprobar registros');
    });
}
</script>
@endsection
