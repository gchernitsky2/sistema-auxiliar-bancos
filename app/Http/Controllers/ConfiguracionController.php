<?php

namespace App\Http\Controllers;

use App\Models\ConfiguracionLista;
use App\Models\Socio;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ConfiguracionController extends Controller
{
    public function index()
    {
        $clases = ConfiguracionLista::obtenerLista('clase');
        $categorias = ConfiguracionLista::obtenerLista('categoria');
        $inmuebles = ConfiguracionLista::obtenerLista('inmueble');
        $clientes = ConfiguracionLista::obtenerLista('cliente');
        $oficinasLocales = ConfiguracionLista::tipo('oficina_local')->activo()->ordenado()->get()->groupBy('padre');
        $beneficiarios = ConfiguracionLista::obtenerLista('beneficiario');
        $metodosPago = ConfiguracionLista::obtenerLista('metodo_pago');
        $tiposMovimiento = ConfiguracionLista::obtenerLista('tipo_movimiento');
        $referencias = ConfiguracionLista::obtenerLista('referencia');
        $documentosTemas = ConfiguracionLista::tipo('documento_tema')->activo()->ordenado()->get()->groupBy('padre');
        $socios = Socio::where('activo', true)->orderBy('nombre')->get();

        return view('configuracion.index', compact(
            'clases',
            'categorias',
            'inmuebles',
            'clientes',
            'oficinasLocales',
            'beneficiarios',
            'metodosPago',
            'tiposMovimiento',
            'referencias',
            'documentosTemas',
            'socios'
        ));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo' => 'required|string',
            'valor' => 'required|string',
            'padre' => 'nullable|string',
            'force' => 'nullable|boolean' // Permite forzar la creación ignorando advertencias
        ]);

        $nuevoValor = $validated['valor'];
        $tipo = $validated['tipo'];
        $force = $validated['force'] ?? false;

        // Validación de similitud (solo si no es forzado)
        if (!$force) {
            $similares = $this->encontrarSimilares($nuevoValor, $tipo, $validated['padre'] ?? null);

            if (!empty($similares)) {
                return response()->json([
                    'success' => false,
                    'requires_confirmation' => true,
                    'message' => 'Se encontraron nombres similares',
                    'similares' => $similares
                ]);
            }
        }

        $clave = Str::slug($nuevoValor, '_');

        ConfiguracionLista::create([
            'tipo' => $tipo,
            'valor' => $nuevoValor,
            'clave' => $clave,
            'padre' => $validated['padre'] ?? null
        ]);

        return response()->json(['success' => true, 'message' => 'Item agregado correctamente']);
    }

    /**
     * Encontrar nombres similares en la base de datos
     * Detecta: mayúsculas/minúsculas, acentos, singular/plural, variaciones
     */
    private function encontrarSimilares($nuevoValor, $tipo, $padre = null)
    {
        $query = ConfiguracionLista::tipo($tipo)->activo();

        if ($padre !== null) {
            $query->where('padre', $padre);
        }

        $existentes = $query->get();
        $similares = [];

        $nuevoNormalizado = $this->normalizar($nuevoValor);

        foreach ($existentes as $item) {
            $existenteNormalizado = $this->normalizar($item->valor);

            // Similitud exacta (ignorando mayúsculas/acentos)
            if ($nuevoNormalizado === $existenteNormalizado) {
                $similares[] = [
                    'valor' => $item->valor,
                    'razon' => 'Nombre idéntico (solo difiere en mayúsculas/acentos)',
                    'similitud' => 100
                ];
                continue;
            }

            // Detectar singular/plural
            if ($this->esSingularPlural($nuevoNormalizado, $existenteNormalizado)) {
                $similares[] = [
                    'valor' => $item->valor,
                    'razon' => 'Posible singular/plural',
                    'similitud' => 95
                ];
                continue;
            }

            // Calcular distancia Levenshtein
            $distancia = levenshtein($nuevoNormalizado, $existenteNormalizado);
            $longitudMax = max(strlen($nuevoNormalizado), strlen($existenteNormalizado));
            $similitud = (1 - ($distancia / $longitudMax)) * 100;

            // Si la similitud es mayor al 80%, considerarlo similar
            if ($similitud >= 80) {
                $similares[] = [
                    'valor' => $item->valor,
                    'razon' => 'Nombre muy similar',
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
     * Quita acentos, convierte a minúsculas, quita espacios extras
     */
    private function normalizar($texto)
    {
        $texto = mb_strtolower($texto, 'UTF-8');

        // Quitar acentos
        $acentos = ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
                    'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u',
                    'ñ' => 'n', 'Ñ' => 'n', 'ü' => 'u', 'Ü' => 'u'];

        $texto = strtr($texto, $acentos);

        // Quitar espacios múltiples
        $texto = preg_replace('/\s+/', ' ', $texto);
        $texto = trim($texto);

        return $texto;
    }

    /**
     * Detectar si dos palabras son singular/plural una de la otra
     */
    private function esSingularPlural($palabra1, $palabra2)
    {
        // Reglas básicas de singular/plural en español
        $reglas = [
            // Agregar/quitar 's'
            [$palabra1 . 's', $palabra2],
            [$palabra1, $palabra2 . 's'],
            // Agregar/quitar 'es'
            [$palabra1 . 'es', $palabra2],
            [$palabra1, $palabra2 . 'es'],
            // Cambios z -> ces
            [preg_replace('/z$/', 'ces', $palabra1), $palabra2],
            [$palabra1, preg_replace('/z$/', 'ces', $palabra2)],
        ];

        foreach ($reglas as [$var1, $var2]) {
            if ($var1 === $var2) {
                return true;
            }
        }

        return false;
    }
    
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'valor' => 'required|string',
            'website' => 'nullable|string',
            'telefono' => 'nullable|string',
            'atencion' => 'nullable|string',
            'email' => 'nullable|email',
            'direccion' => 'nullable|string',
            'rfc' => 'nullable|string',
            'notas' => 'nullable|string'
        ]);
        
        $item = ConfiguracionLista::findOrFail($id);
        $item->valor = $validated['valor'];
        $item->clave = Str::slug($validated['valor'], '_');
        
        // Update details if provided
        if ($request->has('website')) $item->website = $validated['website'];
        if ($request->has('telefono')) $item->telefono = $validated['telefono'];
        if ($request->has('atencion')) $item->atencion = $validated['atencion'];
        if ($request->has('email')) $item->email = $validated['email'];
        if ($request->has('direccion')) $item->direccion = $validated['direccion'];
        if ($request->has('rfc')) $item->rfc = $validated['rfc'];
        if ($request->has('notas')) $item->notas = $validated['notas'];
        
        $item->save();
        
        return response()->json(['success' => true, 'message' => 'Item actualizado correctamente']);
    }
    
    public function show($id)
    {
        $item = ConfiguracionLista::findOrFail($id);
        return response()->json($item);
    }
    
    public function destroy($id)
    {
        $item = ConfiguracionLista::findOrFail($id);
        $item->delete();
        
        return response()->json(['success' => true, 'message' => 'Item eliminado correctamente']);
    }
    
    public function obtenerLista($tipo)
    {
        $items = ConfiguracionLista::obtenerLista($tipo);
        // Devolver solo los valores, no los objetos completos
        $valores = $items->pluck('valor')->toArray();
        return response()->json($valores);
    }

    /**
     * Obtener oficinas/locales agrupadas por inmueble (padre)
     */
    public function obtenerOficinasLocales()
    {
        $oficinasLocales = ConfiguracionLista::tipo('oficina_local')
            ->activo()
            ->ordenado()
            ->get()
            ->groupBy('padre');

        // Convertir a formato más amigable para JavaScript
        $resultado = [];
        foreach ($oficinasLocales as $inmueble => $locales) {
            $resultado[$inmueble] = $locales->pluck('valor')->toArray();
        }

        return response()->json($resultado);
    }
}