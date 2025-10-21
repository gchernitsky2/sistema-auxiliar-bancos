@extends('layouts.app-gray')

@section('header', 'Mapear Columnas del Auxiliar Bancario')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">
                <i class="fas fa-columns mr-2 text-blue-500"></i>
                Paso 2: Mapear Columnas
            </h2>
            <p class="text-gray-600">
                Archivo: <span class="font-semibold">{{ $nombreArchivo }}</span>
            </p>
            <p class="text-sm text-gray-500 mt-2">
                Selecciona qué columna del archivo corresponde a cada campo del sistema. Marca el checkbox solo para las columnas que deseas importar.
            </p>
        </div>

        <form action="{{ route('importar-auxiliar.procesar-mapeo') }}" method="POST" id="form-mapeo">
            @csrf
            <input type="hidden" name="ruta_archivo" value="{{ $rutaArchivo }}">

            <!-- Tabla de Mapeo -->
            <div class="overflow-x-auto mb-8">
                <table class="min-w-full divide-y divide-gray-200 border border-gray-300">
                    <thead class="bg-gradient-to-r from-blue-50 to-indigo-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">
                                <i class="fas fa-check-square mr-2"></i>
                                Importar
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">
                                Campo del Sistema
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">
                                Columna del Archivo
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">
                                Vista Previa
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($columnasSistema as $key => $label)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-center">
                                <input type="checkbox"
                                       class="w-5 h-5 text-blue-600 cursor-pointer checkbox-importar"
                                       data-campo="{{ $key }}"
                                       id="check_{{ $key }}">
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-database text-gray-400"></i>
                                    <span class="font-semibold text-gray-800">{{ $label }}</span>
                                    @if(in_array($key, ['fecha', 'monto']))
                                        <span class="px-2 py-1 bg-red-100 text-red-600 rounded-full text-xs font-semibold">Requerido</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <select name="mapeo[{{ $key }}]"
                                        id="select_{{ $key }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg select-columna"
                                        disabled
                                        data-campo="{{ $key }}">
                                    <option value="">-- No importar --</option>
                                    @foreach($columnasArchivo as $index => $columna)
                                        <option value="{{ $index }}">{{ $columna }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-6 py-4">
                                <div id="preview_{{ $key }}" class="text-sm text-gray-600 italic">
                                    Selecciona una columna
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Auto-mapeo Inteligente -->
            <div class="mb-8 p-6 bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg border-2 border-purple-200">
                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    <i class="fas fa-magic mr-2 text-purple-500"></i>
                    Auto-Mapeo Inteligente
                </h3>
                <p class="text-sm text-gray-600 mb-4">
                    El sistema intentará detectar automáticamente qué columnas del archivo corresponden a cada campo del sistema.
                </p>
                <button type="button"
                        onclick="autoMapear()"
                        class="px-6 py-3 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition font-semibold shadow-lg">
                    <i class="fas fa-wand-magic-sparkles mr-2"></i>
                    Ejecutar Auto-Mapeo
                </button>
            </div>

            <!-- Vista Previa de Datos -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    <i class="fas fa-eye mr-2 text-blue-500"></i>
                    Vista Previa del Archivo (Primeras 5 Filas)
                </h3>
                <div class="overflow-x-auto border border-gray-300 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                @foreach($columnasArchivo as $columna)
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700">{{ $columna }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach(array_slice($previewData, 1, 5) as $fila)
                                <tr>
                                    @foreach($fila as $celda)
                                        <td class="px-4 py-2 text-sm text-gray-600">{{ $celda ?? '-' }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="flex justify-between items-center">
                <a href="{{ route('importar-auxiliar.index') }}" class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Cancelar
                </a>

                <button type="submit" class="px-8 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-semibold shadow-lg">
                    <i class="fas fa-check mr-2"></i>
                    Importar Registros
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Datos de vista previa
const previewData = @json($previewData);
const columnasArchivo = @json($columnasArchivo);

// Habilitar/deshabilitar select cuando se marca el checkbox
document.querySelectorAll('.checkbox-importar').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const campo = this.getAttribute('data-campo');
        const select = document.getElementById('select_' + campo);

        if (this.checked) {
            select.disabled = false;
            select.classList.remove('bg-gray-100');
            select.classList.add('bg-white');
        } else {
            select.disabled = true;
            select.value = '';
            select.classList.remove('bg-white');
            select.classList.add('bg-gray-100');
            document.getElementById('preview_' + campo).innerHTML = '<span class="italic text-gray-400">Selecciona una columna</span>';
        }
    });
});

// Actualizar vista previa cuando se selecciona una columna
document.querySelectorAll('.select-columna').forEach(select => {
    select.addEventListener('change', function() {
        const campo = this.getAttribute('data-campo');
        const indiceColumna = parseInt(this.value);

        if (this.value !== '' && previewData.length > 1) {
            // Mostrar los primeros 3 valores de esa columna
            let preview = '<div class="space-y-1">';
            for (let i = 1; i <= Math.min(3, previewData.length - 1); i++) {
                const valor = previewData[i][indiceColumna] ?? '-';
                preview += `<div class="px-2 py-1 bg-blue-50 rounded text-xs">${valor}</div>`;
            }
            preview += '</div>';
            document.getElementById('preview_' + campo).innerHTML = preview;
        } else {
            document.getElementById('preview_' + campo).innerHTML = '<span class="italic text-gray-400">Selecciona una columna</span>';
        }
    });
});

// Auto-mapeo inteligente
function autoMapear() {
    const mapeos = {
        'fecha': ['fecha', 'date', 'día', 'dia', 'fecha operación', 'fecha operacion'],
        'cuenta': ['cuenta', 'account', 'número de cuenta', 'numero de cuenta', 'no. cuenta'],
        'tipo_movimiento': ['tipo', 'type', 'tipo movimiento', 'tipo de movimiento', 'operación', 'operacion'],
        'referencia': ['referencia', 'reference', 'ref', 'folio', 'no. operación', 'no operacion'],
        'beneficiario': ['beneficiario', 'beneficiary', 'destinatario', 'destino', 'a favor de'],
        'descripcion': ['descripción', 'descripcion', 'description', 'concepto', 'detalle', 'observaciones'],
        'monto': ['monto', 'amount', 'importe', 'cantidad', 'cargo', 'abono', 'movimiento'],
        'cliente': ['cliente', 'client', 'customer'],
        'clase': ['clase', 'class', 'tipo'],
        'categoria': ['categoría', 'categoria', 'category']
    };

    let mapeosEncontrados = 0;

    // Intentar mapear cada campo
    for (const [campo, palabrasClave] of Object.entries(mapeos)) {
        const select = document.getElementById('select_' + campo);
        const checkbox = document.getElementById('check_' + campo);

        // Buscar coincidencias en las columnas del archivo
        for (let i = 0; i < columnasArchivo.length; i++) {
            const columna = columnasArchivo[i].toLowerCase();

            for (const palabra of palabrasClave) {
                if (columna.includes(palabra.toLowerCase())) {
                    // Encontramos una coincidencia!
                    checkbox.checked = true;
                    checkbox.dispatchEvent(new Event('change'));
                    select.value = i;
                    select.dispatchEvent(new Event('change'));
                    mapeosEncontrados++;
                    break;
                }
            }

            if (select.value !== '') break;
        }
    }

    if (mapeosEncontrados > 0) {
        alert(`Se mapearon automáticamente ${mapeosEncontrados} campos.\n\nPor favor revisa y ajusta según sea necesario.`);
    } else {
        alert('No se encontraron coincidencias automáticas.\n\nPor favor mapea las columnas manualmente.');
    }
}

// Validar antes de enviar
document.getElementById('form-mapeo').addEventListener('submit', function(e) {
    const checkboxes = document.querySelectorAll('.checkbox-importar:checked');

    if (checkboxes.length === 0) {
        e.preventDefault();
        alert('Debes seleccionar al menos una columna para importar.');
        return false;
    }

    // Verificar que se mapeó la fecha y el monto (requeridos)
    const fechaCheck = document.getElementById('check_fecha');
    const montoCheck = document.getElementById('check_monto');

    if (!fechaCheck.checked || !montoCheck.checked) {
        e.preventDefault();
        alert('Los campos Fecha y Monto son requeridos. Por favor márcalos para continuar.');
        return false;
    }

    return confirm(`¿Estás seguro de importar con el mapeo actual?\n\nSe importarán ${checkboxes.length} columnas.`);
});
</script>
@endsection
