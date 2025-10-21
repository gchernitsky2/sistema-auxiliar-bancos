<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movimiento;
use App\Models\RentaMes;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AguaController extends Controller
{
    public function index()
    {
        // Agua generada - Buscar en rentas_mes o crear una lógica específica
        // Por ahora vamos a buscar en los movimientos que tengan "agua" en el concepto

        // Agua pendiente de cobro (generada pero no pagada)
        $aguaGenerada = Movimiento::where(function($q) {
            $q->where('concepto', 'like', '%agua%')
              ->orWhere('descripcion', 'like', '%agua%');
        })
        ->whereHas('tipoMovimiento', function($q) {
            // Movimientos que representan cargos pendientes
            $q->where('tipo', 'egreso'); // o puede ser un tipo específico
        })
        ->orderBy('fecha', 'desc')
        ->get();

        // Agua pagada (ingresos de agua)
        $aguaPagada = Movimiento::where(function($q) {
            $q->where('concepto', 'like', '%agua%')
              ->orWhere('descripcion', 'like', '%agua%');
        })
        ->whereHas('tipoMovimiento', function($q) {
            $q->where('tipo', 'ingreso');
        })
        ->orderBy('fecha', 'desc')
        ->get();

        $totalAguaGenerada = $aguaGenerada->sum('monto');
        $totalAguaPagada = $aguaPagada->sum('monto');
        $totalAdeudoAgua = $totalAguaGenerada - $totalAguaPagada;

        // Agua por cliente
        $aguaPorCliente = Movimiento::where(function($q) {
            $q->where('concepto', 'like', '%agua%')
              ->orWhere('descripcion', 'like', '%agua%');
        })
        ->select('cliente', DB::raw('SUM(monto) as total'), DB::raw('COUNT(*) as cantidad'))
        ->whereNotNull('cliente')
        ->groupBy('cliente')
        ->orderBy('total', 'desc')
        ->get();

        return view('rentas.agua-generada', compact(
            'aguaGenerada',
            'aguaPagada',
            'totalAguaGenerada',
            'totalAguaPagada',
            'totalAdeudoAgua',
            'aguaPorCliente'
        ));
    }

    public function obtener(Request $request)
    {
        $query = Movimiento::query()
            ->where(function($q) {
                $q->where('concepto', 'like', '%agua%')
                  ->orWhere('descripcion', 'like', '%agua%');
            })
            ->with(['cuentaBancaria', 'tipoMovimiento']);

        // Filtros opcionales
        if ($request->has('tipo')) {
            $query->whereHas('tipoMovimiento', function($q) use ($request) {
                $q->where('tipo', $request->tipo);
            });
        }

        if ($request->has('cliente')) {
            $query->where('cliente', $request->cliente);
        }

        $movimientos = $query->orderBy('fecha', 'desc')->get();

        return response()->json(['data' => $movimientos]);
    }
}
