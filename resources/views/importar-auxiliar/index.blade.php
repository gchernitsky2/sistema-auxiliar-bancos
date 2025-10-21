@extends('layouts.app-gray')

@section('header', 'Importar Auxiliar Bancario')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 border-l-4 border-blue-500 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-700 uppercase">Total Registros</p>
                    <p class="text-3xl font-bold text-blue-900 mt-2">{{ $estadisticas['total'] }}</p>
                </div>
                <div class="text-blue-500">
                    <i class="fas fa-database text-4xl opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl p-6 border-l-4 border-yellow-500 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-yellow-700 uppercase">Pendientes</p>
                    <p class="text-3xl font-bold text-yellow-900 mt-2">{{ $estadisticas['pendientes'] }}</p>
                </div>
                <div class="text-yellow-500">
                    <i class="fas fa-clock text-4xl opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-6 border-l-4 border-purple-500 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-purple-700 uppercase">Revisados</p>
                    <p class="text-3xl font-bold text-purple-900 mt-2">{{ $estadisticas['revisados'] }}</p>
                </div>
                <div class="text-purple-500">
                    <i class="fas fa-eye text-4xl opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6 border-l-4 border-green-500 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-green-700 uppercase">Aprobados</p>
                    <p class="text-3xl font-bold text-green-900 mt-2">{{ $estadisticas['aprobados'] }}</p>
                </div>
                <div class="text-green-500">
                    <i class="fas fa-check-circle text-4xl opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl p-6 border-l-4 border-indigo-500 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-indigo-700 uppercase">Importados</p>
                    <p class="text-3xl font-bold text-indigo-900 mt-2">{{ $estadisticas['importados'] }}</p>
                </div>
                <div class="text-indigo-500">
                    <i class="fas fa-upload text-4xl opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulario de Importación -->
    <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-file-upload mr-2 text-blue-500"></i>
            Importar Archivo de Auxiliar Bancario
        </h2>

        <form action="{{ route('importar-auxiliar.subir') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6 mb-6 border-2 border-dashed border-blue-300">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-4xl text-blue-500"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Instrucciones</h3>
                        <ul class="list-disc list-inside space-y-2 text-gray-700">
                            <li>Sube un archivo Excel (.xlsx, .xls) o CSV (.csv) descargado de tu banco</li>
                            <li>El archivo debe contener los datos bancarios en forma de tabla</li>
                            <li>En el siguiente paso podrás mapear las columnas del archivo a las del sistema</li>
                            <li>Los registros importados se verificarán 5 veces antes de ser aprobados</li>
                            <li>Podrás editar cualquier dato después de la importación</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-file mr-2"></i>Seleccionar Archivo
                </label>
                <input type="file"
                       name="archivo"
                       accept=".xlsx,.xls,.csv"
                       required
                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                <p class="mt-2 text-xs text-gray-500">Formatos permitidos: .xlsx, .xls, .csv (máx. 10MB)</p>
            </div>

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-red-800 font-semibold">Errores:</p>
                    <ul class="list-disc list-inside text-red-700 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex gap-4">
                <button type="submit" class="px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition font-semibold shadow-lg">
                    <i class="fas fa-upload mr-2"></i>Subir y Continuar
                </button>

                <a href="{{ route('importar-auxiliar.revisar') }}" class="px-6 py-3 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition font-semibold">
                    <i class="fas fa-edit mr-2"></i>Revisar Registros Pendientes
                </a>
            </div>
        </form>
    </div>

    <!-- Historial de Importaciones -->
    @if($registros->count() > 0)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-history mr-2 text-gray-600"></i>
                    Historial de Registros Importados
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Archivo</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cuenta</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Beneficiario</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Monto</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Verificado</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($registros as $registro)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm">
                                <div class="font-medium text-gray-900">{{ $registro->archivo_origen }}</div>
                                <div class="text-xs text-gray-500">Fila {{ $registro->fila_origen }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm">{{ $registro->fecha ? $registro->fecha->format('d/m/Y') : 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm">{{ $registro->cuenta ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm">{{ $registro->beneficiario ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm font-semibold">
                                @if($registro->monto)
                                    ${{ number_format($registro->monto, 2) }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="px-6 py-4">{!! $registro->estado_badge !!}</td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 bg-gray-100 rounded-full text-xs font-semibold">
                                        {{ $registro->veces_verificado }}/5
                                    </span>
                                    @if($registro->verificado)
                                        <i class="fas fa-check-circle text-green-500"></i>
                                    @endif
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
    @endif
</div>
@endsection
