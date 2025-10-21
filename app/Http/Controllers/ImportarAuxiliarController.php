<?php

namespace App\Http\Controllers;

use App\Models\AuxiliarSecundario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use Carbon\Carbon;

class ImportarAuxiliarController extends Controller
{
    /**
     * Mostrar formulario de importación
     */
    public function index()
    {
        $registros = AuxiliarSecundario::orderBy('created_at', 'desc')->paginate(50);

        $estadisticas = [
            'total' => AuxiliarSecundario::count(),
            'pendientes' => AuxiliarSecundario::where('estado', 'pendiente')->count(),
            'revisados' => AuxiliarSecundario::where('estado', 'revisado')->count(),
            'aprobados' => AuxiliarSecundario::where('estado', 'aprobado')->count(),
            'importados' => AuxiliarSecundario::where('estado', 'importado')->count(),
        ];

        return view('importar-auxiliar.index', compact('registros', 'estadisticas'));
    }

    /**
     * Paso 1: Subir archivo y analizar columnas
     */
    public function subirArchivo(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls,csv|max:10240'
        ]);

        try {
            $archivo = $request->file('archivo');
            $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();
            $rutaArchivo = $archivo->storeAs('importaciones', $nombreArchivo, 'public');

            // Leer archivo y obtener columnas
            $rutaCompleta = storage_path('app/public/' . $rutaArchivo);

            if (in_array($archivo->getClientOriginalExtension(), ['csv'])) {
                $reader = new Csv();
                $reader->setDelimiter(',');
                $reader->setEnclosure('"');
                $reader->setSheetIndex(0);
            } else {
                $reader = IOFactory::createReaderForFile($rutaCompleta);
            }

            $spreadsheet = $reader->load($rutaCompleta);
            $worksheet = $spreadsheet->getActiveSheet();
            $data = $worksheet->toArray();

            // Obtener encabezados (primera fila)
            $columnasArchivo = array_values(array_filter($data[0]));

            // Obtener primeras 5 filas como preview
            $previewData = array_slice($data, 0, 6);

            // Columnas del sistema
            $columnasSistema = [
                'fecha' => 'Fecha',
                'cuenta' => 'Cuenta',
                'tipo_movimiento' => 'Tipo de Movimiento',
                'referencia' => 'Referencia',
                'beneficiario' => 'Beneficiario',
                'descripcion' => 'Descripción',
                'cliente' => 'Cliente',
                'mes_renta' => 'Mes de Renta',
                'ano_renta' => 'Año de Renta',
                'monto' => 'Monto',
                'iva_desglosado' => 'IVA Desglosado',
                'clase' => 'Clase',
                'categoria' => 'Categoría',
                'inmueble' => 'Inmueble'
            ];

            return view('importar-auxiliar.mapear', compact(
                'rutaArchivo',
                'nombreArchivo',
                'columnasArchivo',
                'columnasSistema',
                'previewData'
            ));

        } catch (\Exception $e) {
            return back()->with('error', 'Error al procesar el archivo: ' . $e->getMessage());
        }
    }

    /**
     * Paso 2: Procesar el mapeo y guardar registros
     */
    public function procesarMapeo(Request $request)
    {
        $request->validate([
            'ruta_archivo' => 'required',
            'mapeo' => 'required|array'
        ]);

        try {
            DB::beginTransaction();

            $rutaCompleta = storage_path('app/public/' . $request->ruta_archivo);
            $nombreArchivo = basename($request->ruta_archivo);

            // Leer archivo
            if (str_ends_with($nombreArchivo, '.csv')) {
                $reader = new Csv();
                $reader->setDelimiter(',');
                $reader->setEnclosure('"');
                $reader->setSheetIndex(0);
            } else {
                $reader = IOFactory::createReaderForFile($rutaCompleta);
            }

            $spreadsheet = $reader->load($rutaCompleta);
            $worksheet = $spreadsheet->getActiveSheet();
            $data = $worksheet->toArray();

            $mapeo = $request->mapeo;
            $registrosCreados = 0;
            $errores = [];

            // Procesar cada fila (saltando la primera que es el encabezado)
            foreach (array_slice($data, 1) as $index => $fila) {
                $filaNumero = $index + 2; // +2 porque array_slice empieza en 0 y saltamos encabezado

                // Mapear datos según el mapeo del usuario
                $datosRegistro = [
                    'archivo_origen' => $nombreArchivo,
                    'fila_origen' => $filaNumero,
                    'estado' => 'pendiente',
                    'veces_verificado' => 0
                ];

                foreach ($mapeo as $columnaSistema => $indiceArchivo) {
                    if ($indiceArchivo !== '' && $indiceArchivo !== null) {
                        $valor = $fila[$indiceArchivo] ?? null;

                        // Procesar según tipo de campo
                        if (in_array($columnaSistema, ['monto', 'iva_desglosado'])) {
                            $valor = $this->parsearMonto($valor);
                        } elseif ($columnaSistema === 'fecha') {
                            $valor = $this->parsearFecha($valor);
                        }

                        $datosRegistro[$columnaSistema] = $valor;
                    }
                }

                try {
                    AuxiliarSecundario::create($datosRegistro);
                    $registrosCreados++;
                } catch (\Exception $e) {
                    $errores[] = "Fila {$filaNumero}: " . $e->getMessage();
                }
            }

            DB::commit();

            return redirect()->route('importar-auxiliar.revisar')
                ->with('success', "Se importaron {$registrosCreados} registros correctamente." .
                    (count($errores) > 0 ? " Errores: " . count($errores) : ''));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar el archivo: ' . $e->getMessage());
        }
    }

    /**
     * Paso 3: Revisar y editar registros importados
     */
    public function revisar()
    {
        $registros = AuxiliarSecundario::where('estado', 'pendiente')
            ->orderBy('archivo_origen')
            ->orderBy('fila_origen')
            ->paginate(100);

        return view('importar-auxiliar.revisar', compact('registros'));
    }

    /**
     * Actualizar un registro individual
     */
    public function actualizar(Request $request, $id)
    {
        $registro = AuxiliarSecundario::findOrFail($id);

        $validated = $request->validate([
            'fecha' => 'nullable|date',
            'cuenta' => 'nullable|string',
            'tipo_movimiento' => 'nullable|string',
            'referencia' => 'nullable|string',
            'beneficiario' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'cliente' => 'nullable|string',
            'mes_renta' => 'nullable|string',
            'ano_renta' => 'nullable|string',
            'monto' => 'nullable|numeric',
            'iva_desglosado' => 'nullable|numeric',
            'clase' => 'nullable|string',
            'categoria' => 'nullable|string',
            'inmueble' => 'nullable|string',
            'notas' => 'nullable|string'
        ]);

        $registro->update($validated);
        $registro->estado = 'revisado';
        $registro->save();

        return response()->json([
            'success' => true,
            'message' => 'Registro actualizado correctamente'
        ]);
    }

    /**
     * Verificar un registro (incrementa contador)
     */
    public function verificar($id)
    {
        $registro = AuxiliarSecundario::findOrFail($id);
        $registro->incrementarVerificacion();

        return response()->json([
            'success' => true,
            'veces_verificado' => $registro->veces_verificado,
            'verificado' => $registro->verificado,
            'message' => $registro->estaCompletamenteVerificado()
                ? 'Registro completamente verificado (5 veces)'
                : "Verificado {$registro->veces_verificado}/5 veces"
        ]);
    }

    /**
     * Aprobar registros seleccionados
     */
    public function aprobarSeleccionados(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No se seleccionaron registros'
            ], 400);
        }

        $aprobados = 0;
        foreach ($ids as $id) {
            $registro = AuxiliarSecundario::find($id);
            if ($registro && $registro->estaCompletamenteVerificado()) {
                $registro->aprobar();
                $aprobados++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "{$aprobados} registros aprobados"
        ]);
    }

    /**
     * Eliminar un registro
     */
    public function eliminar($id)
    {
        $registro = AuxiliarSecundario::findOrFail($id);
        $registro->delete();

        return response()->json([
            'success' => true,
            'message' => 'Registro eliminado correctamente'
        ]);
    }

    /**
     * Helpers para parseo de datos
     */
    private function parsearMonto($valor)
    {
        if (empty($valor)) {
            return null;
        }

        // Eliminar caracteres no numéricos excepto punto, coma y signo negativo
        $valor = preg_replace('/[^0-9.,-]/', '', $valor);
        $valor = str_replace(',', '', $valor);

        return (float) $valor;
    }

    private function parsearFecha($valor)
    {
        if (empty($valor)) {
            return null;
        }

        try {
            // Intentar parsear diferentes formatos de fecha
            if (is_numeric($valor)) {
                // Fecha de Excel (número de días desde 1900-01-01)
                $fecha = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor);
                return $fecha->format('Y-m-d');
            }

            // Intentar parsear como string
            return Carbon::parse($valor)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}
