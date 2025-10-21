<?php

namespace App\Http\Controllers;

use App\Models\RentaConfiguracion;
use App\Models\ConfiguracionLista;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RentaConfiguracionController extends Controller
{
    /**
     * Mostrar la vista de configuración de rentas
     */
    public function index()
    {
        $rentas = RentaConfiguracion::where('activo', true)
            ->orderBy('cliente')
            ->orderBy('inmueble')
            ->get();

        // Obtener listas para los selectores
        $clientes = ConfiguracionLista::obtenerLista('cliente');
        $inmuebles = ConfiguracionLista::obtenerLista('inmueble');

        // Obtener oficinas/locales agrupadas por inmueble
        $oficinasLocales = ConfiguracionLista::where('tipo', 'oficina_local')
            ->orderBy('padre')
            ->orderBy('valor')
            ->get()
            ->groupBy('padre');

        // Preparar datos para auto-selección en JavaScript
        $rentasParaAutoseleccion = $rentas->map(function($renta) {
            return [
                'cliente' => $renta->cliente,
                'inmueble' => $renta->inmueble,
                'interior' => $renta->interior,
                'fecha_contrato' => $renta->fecha_contrato ? $renta->fecha_contrato->format('Y-m-d') : null
            ];
        })->values();

        return view('rentas.configuracion', compact('rentas', 'clientes', 'inmuebles', 'oficinasLocales', 'rentasParaAutoseleccion'));
    }

    /**
     * Almacenar nueva configuración de renta
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente' => 'required|string',
            'fecha_contrato' => 'required|date',
            'vencimiento_contrato' => 'nullable|date',
            'inmueble' => 'required|string',
            'interior' => 'nullable|string',
            'importe_neto' => 'required|numeric|min:0',
            'iva' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'forma_pago' => 'nullable|string|in:Efectivo,Transferencia',
            'sin_iva' => 'nullable|boolean',
            'inpc' => 'nullable|numeric|min:0',
            'puntos_adicionales' => 'nullable|numeric|min:0|max:100',
            'importe_aumento' => 'nullable|numeric|min:0',
            'porcentaje_aumento' => 'nullable|numeric|min:0|max:100',
            'fecha_aumento_renta' => 'nullable|date',
            'force' => 'nullable|boolean'
        ]);

        $force = $validated['force'] ?? false;

        // Validación de similitud (solo si no es forzado)
        if (!$force) {
            $similares = $this->encontrarSimilares($validated);

            if (!empty($similares)) {
                return response()->json([
                    'success' => false,
                    'requires_confirmation' => true,
                    'message' => 'Se encontraron configuraciones similares',
                    'similares' => $similares
                ]);
            }
        }

        // Crear configuración
        $renta = RentaConfiguracion::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Configuración de renta creada correctamente',
            'renta' => $renta
        ]);
    }

    /**
     * Actualizar configuración de renta
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'cliente' => 'required|string',
            'fecha_contrato' => 'required|date',
            'vencimiento_contrato' => 'nullable|date',
            'inmueble' => 'required|string',
            'interior' => 'nullable|string',
            'importe_neto' => 'required|numeric|min:0',
            'iva' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'forma_pago' => 'nullable|string|in:Efectivo,Transferencia',
            'sin_iva' => 'nullable|boolean',
            'inpc' => 'nullable|numeric|min:0',
            'puntos_adicionales' => 'nullable|numeric|min:0|max:100',
            'importe_aumento' => 'nullable|numeric|min:0',
            'porcentaje_aumento' => 'nullable|numeric|min:0|max:100',
            'fecha_aumento_renta' => 'nullable|date'
        ]);

        $renta = RentaConfiguracion::findOrFail($id);
        $renta->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Configuración actualizada correctamente',
            'renta' => $renta
        ]);
    }

    /**
     * Eliminar (soft delete) configuración de renta
     */
    public function destroy($id)
    {
        $renta = RentaConfiguracion::findOrFail($id);
        $renta->delete();

        return response()->json([
            'success' => true,
            'message' => 'Configuración eliminada correctamente'
        ]);
    }

    /**
     * Obtener detalles de una configuración
     */
    public function show($id)
    {
        $renta = RentaConfiguracion::with('rentasGeneradas')->findOrFail($id);

        // Formatear fechas para inputs tipo date (YYYY-MM-DD)
        $rentaArray = $renta->toArray();
        if ($renta->fecha_contrato) {
            $rentaArray['fecha_contrato'] = $renta->fecha_contrato->format('Y-m-d');
        }
        if ($renta->vencimiento_contrato) {
            $rentaArray['vencimiento_contrato'] = $renta->vencimiento_contrato->format('Y-m-d');
        }
        if ($renta->fecha_aumento_renta) {
            $rentaArray['fecha_aumento_renta'] = $renta->fecha_aumento_renta->format('Y-m-d');
        }

        return response()->json([
            'success' => true,
            'renta' => $rentaArray
        ]);
    }

    /**
     * Encontrar configuraciones similares
     */
    private function encontrarSimilares($datos)
    {
        $similares = [];

        // Buscar por cliente e inmueble exactos
        $rentasExactas = RentaConfiguracion::where('activo', true)
            ->where('cliente', $datos['cliente'])
            ->where('inmueble', $datos['inmueble'])
            ->get();

        foreach ($rentasExactas as $renta) {
            // Si el interior también coincide, es muy similar
            if (isset($datos['interior']) && $renta->interior === $datos['interior']) {
                $similares[] = [
                    'id' => $renta->id,
                    'descripcion' => "Cliente: {$renta->cliente}, Inmueble: {$renta->inmueble}, Interior: {$renta->interior}",
                    'razon' => 'Configuración idéntica',
                    'similitud' => 100
                ];
            } else {
                $similares[] = [
                    'id' => $renta->id,
                    'descripcion' => "Cliente: {$renta->cliente}, Inmueble: {$renta->inmueble}",
                    'razon' => 'Cliente e inmueble idénticos',
                    'similitud' => 90
                ];
            }
        }

        // Buscar por cliente con nombres similares
        $todasRentas = RentaConfiguracion::where('activo', true)->get();

        foreach ($todasRentas as $renta) {
            // Normalizar para comparar
            $clienteNormalizado = $this->normalizar($datos['cliente']);
            $rentaClienteNormalizado = $this->normalizar($renta->cliente);

            // Calcular similitud con Levenshtein
            $distancia = levenshtein($clienteNormalizado, $rentaClienteNormalizado);
            $longitudMax = max(strlen($clienteNormalizado), strlen($rentaClienteNormalizado));
            $similitud = (1 - ($distancia / $longitudMax)) * 100;

            // Si la similitud es alta y no está ya en los similares
            if ($similitud >= 80 && !collect($similares)->contains('id', $renta->id)) {
                $similares[] = [
                    'id' => $renta->id,
                    'descripcion' => "Cliente: {$renta->cliente}, Inmueble: {$renta->inmueble}",
                    'razon' => 'Cliente con nombre similar',
                    'similitud' => round($similitud, 0)
                ];
            }
        }

        // Ordenar por similitud descendente
        usort($similares, function($a, $b) {
            return $b['similitud'] - $a['similitud'];
        });

        return $similares;
    }

    /**
     * Normalizar texto para comparación
     */
    private function normalizar($texto)
    {
        $texto = mb_strtolower($texto, 'UTF-8');

        $acentos = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u',
            'ñ' => 'n', 'Ñ' => 'n', 'ü' => 'u', 'Ü' => 'u'
        ];

        $texto = strtr($texto, $acentos);
        $texto = preg_replace('/\s+/', ' ', $texto);
        $texto = trim($texto);

        return $texto;
    }

    /**
     * Calcular IVA automáticamente
     */
    public function calcularIva(Request $request)
    {
        $importe_neto = $request->input('importe_neto', 0);
        $tasa = $request->input('tasa', 16);

        $iva = $importe_neto * ($tasa / 100);
        $total = $importe_neto + $iva;

        return response()->json([
            'success' => true,
            'iva' => number_format($iva, 2, '.', ''),
            'total' => number_format($total, 2, '.', '')
        ]);
    }
}
