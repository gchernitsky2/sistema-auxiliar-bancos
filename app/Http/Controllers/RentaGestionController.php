<?php

namespace App\Http\Controllers;

use App\Models\RentaGenerada;
use App\Models\RentaConfiguracion;
use App\Models\Pago;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RentaGestionController extends Controller
{
    /**
     * Dashboard principal de rentas - Ahora muestra directamente el nuevo sistema de rentas
     */
    public function index()
    {
        // Obtener todas las rentas generadas con su configuración
        $rentasGeneradas = RentaGenerada::with('configuracion')
            ->orderBy('periodo', 'desc')
            ->orderBy('cliente')
            ->get();

        // Estadísticas para el header
        $totalRentas = RentaGenerada::count();
        $rentasPendientes = RentaGenerada::where('estado', 'pendiente')->count();
        $rentasPagadas = RentaGenerada::where('estado', 'pagada')->count();
        $rentasAtrasadas = RentaGenerada::where('estado', 'atrasada')->count();
        $adeudoTotal = RentaGenerada::whereIn('estado', ['pendiente', 'atrasada'])->sum('total');

        return view('rentas.nuevo-sistema', compact(
            'rentasGeneradas',
            'totalRentas',
            'rentasPendientes',
            'rentasPagadas',
            'rentasAtrasadas',
            'adeudoTotal'
        ));
    }

    /**
     * Generar rentas manualmente para todas las configuraciones activas
     */
    public function generarRentasManual(Request $request)
    {
        $periodo = $request->input('periodo', Carbon::now()->startOfMonth()->toDateString());
        $periodo = Carbon::parse($periodo)->startOfMonth();

        $generadas = 0;
        $errores = [];

        // Obtener todas las configuraciones activas
        $configuraciones = RentaConfiguracion::where('activo', true)->get();

        foreach ($configuraciones as $config) {
            try {
                // Verificar si ya existe una renta para este periodo
                $existente = RentaGenerada::where('configuracion_renta_id', $config->id)
                    ->where('periodo', $periodo->toDateString())
                    ->first();

                if ($existente) {
                    $errores[] = "Ya existe renta para {$config->cliente} - {$config->inmueble} en el periodo {$periodo->format('Y-m')}";
                    continue;
                }

                // Crear la renta
                RentaGenerada::create([
                    'configuracion_renta_id' => $config->id,
                    'periodo' => $periodo->toDateString(),
                    'cliente' => $config->cliente,
                    'inmueble' => $config->inmueble,
                    'interior' => $config->interior,
                    'importe_neto' => $config->importe_neto,
                    'iva' => $config->iva,
                    'total' => $config->total,
                    'fecha_generacion' => Carbon::now(),
                    'estado' => 'pendiente'
                ]);

                $generadas++;
            } catch (\Exception $e) {
                $errores[] = "Error al generar renta para {$config->cliente}: {$e->getMessage()}";
            }
        }

        return response()->json([
            'success' => true,
            'generadas' => $generadas,
            'errores' => $errores,
            'message' => "Se generaron {$generadas} rentas para el periodo " . $periodo->format('Y-m')
        ]);
    }

    /**
     * Generar renta individual
     */
    public function generarRentaIndividual(Request $request)
    {
        $validated = $request->validate([
            'configuracion_renta_id' => 'required|exists:configuracion_rentas,id',
            'periodo' => 'required|date'
        ]);

        $periodo = Carbon::parse($validated['periodo'])->startOfMonth();
        $config = RentaConfiguracion::findOrFail($validated['configuracion_renta_id']);

        // Verificar si ya existe
        $existente = RentaGenerada::where('configuracion_renta_id', $config->id)
            ->where('periodo', $periodo->toDateString())
            ->first();

        if ($existente) {
            return response()->json([
                'success' => false,
                'message' => 'Ya existe una renta para este periodo'
            ], 422);
        }

        // Crear la renta
        $renta = RentaGenerada::create([
            'configuracion_renta_id' => $config->id,
            'periodo' => $periodo->toDateString(),
            'cliente' => $config->cliente,
            'inmueble' => $config->inmueble,
            'interior' => $config->interior,
            'importe_neto' => $config->importe_neto,
            'iva' => $config->iva,
            'total' => $config->total,
            'fecha_generacion' => Carbon::now(),
            'estado' => 'pendiente'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Renta generada correctamente',
            'renta' => $renta
        ]);
    }

    /**
     * Obtener adeudos de rentas
     */
    public function obtenerAdeudos(Request $request)
    {
        $cliente = $request->input('cliente');
        $inmueble = $request->input('inmueble');

        $query = RentaGenerada::with('configuracion')
            ->whereIn('estado', ['pendiente', 'atrasada']);

        if ($cliente) {
            $query->where('cliente', 'like', "%{$cliente}%");
        }

        if ($inmueble) {
            $query->where('inmueble', 'like', "%{$inmueble}%");
        }

        $adeudos = $query->orderBy('periodo', 'desc')->get();

        // Calcular totales
        $totalAdeudo = $adeudos->sum(function($renta) {
            return $renta->obtenerAdeudo();
        });

        return response()->json([
            'success' => true,
            'adeudos' => $adeudos,
            'total_adeudo' => $totalAdeudo
        ]);
    }

    /**
     * Marcar renta como pagada
     */
    public function marcarComoPagada(Request $request, $id)
    {
        $validated = $request->validate([
            'monto_pagado' => 'required|numeric|min:0',
            'fecha_pago' => 'nullable|date',
            'notas' => 'nullable|string'
        ]);

        $renta = RentaGenerada::findOrFail($id);

        $renta->estado = 'pagada';
        $renta->monto_pagado = $validated['monto_pagado'];
        $renta->fecha_pago = $validated['fecha_pago'] ?? Carbon::now();
        $renta->notas = $validated['notas'] ?? null;
        $renta->save();

        return response()->json([
            'success' => true,
            'message' => 'Renta marcada como pagada',
            'renta' => $renta
        ]);
    }

    /**
     * Obtener comparación de rentas vs pagos
     */
    public function compararRentasPagos(Request $request)
    {
        $mes = $request->input('mes', Carbon::now()->month);
        $anio = $request->input('anio', Carbon::now()->year);

        // Obtener rentas del periodo
        $rentas = RentaGenerada::delMes($mes, $anio)->get();

        // Obtener pagos relacionados con rentas del periodo
        // Asumiendo que existe una relación con el modelo Pago
        $pagos = Pago::whereMonth('fecha', $mes)
            ->whereYear('fecha', $anio)
            ->where(function($query) {
                $query->where('clase', 'like', '%renta%')
                      ->orWhere('categoria', 'like', '%renta%');
            })
            ->get();

        $totalRentas = $rentas->sum('total');
        $totalPagos = $pagos->sum('monto');
        $diferencia = $totalRentas - $totalPagos;

        return response()->json([
            'success' => true,
            'rentas' => $rentas,
            'pagos' => $pagos,
            'total_rentas' => $totalRentas,
            'total_pagos' => $totalPagos,
            'diferencia' => $diferencia
        ]);
    }

    /**
     * Actualizar estado de rentas atrasadas
     */
    public function actualizarEstadosAtrasados()
    {
        $hoy = Carbon::now();

        // Buscar rentas pendientes del mes anterior o anteriores
        $rentasAtrasadas = RentaGenerada::where('estado', 'pendiente')
            ->where('periodo', '<', $hoy->startOfMonth()->toDateString())
            ->update(['estado' => 'atrasada']);

        return response()->json([
            'success' => true,
            'actualizadas' => $rentasAtrasadas,
            'message' => "Se actualizaron {$rentasAtrasadas} rentas a estado atrasada"
        ]);
    }

    /**
     * Obtener detalles de renta
     */
    public function show($id)
    {
        $renta = RentaGenerada::with('configuracion')->findOrFail($id);

        return response()->json([
            'success' => true,
            'renta' => $renta
        ]);
    }

    /**
     * Eliminar renta generada
     */
    public function destroy($id)
    {
        $renta = RentaGenerada::findOrFail($id);
        $renta->delete();

        return response()->json([
            'success' => true,
            'message' => 'Renta eliminada correctamente'
        ]);
    }
}
