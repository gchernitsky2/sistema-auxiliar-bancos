<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CuentaBancaria;
use App\Models\Movimiento;
use App\Models\Banco;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $cuentas = CuentaBancaria::with('banco')->get();
        $totalSaldo = $cuentas->sum('saldo_actual');
        
        $movimientosRecientes = Movimiento::with(['cuentaBancaria', 'tipoMovimiento'])
            ->orderBy('fecha_movimiento', 'desc')
            ->limit(10)
            ->get();
        
        $movimientosPorMes = Movimiento::selectRaw('
            strftime("%m", fecha_movimiento) as mes,
            strftime("%Y", fecha_movimiento) as anio,
            SUM(CASE WHEN tipo = "cargo" THEN monto ELSE 0 END) as cargos,
            SUM(CASE WHEN tipo = "abono" THEN monto ELSE 0 END) as abonos
        ')
        ->where('fecha_movimiento', '>=', Carbon::now()->subMonths(6)->format('Y-m-d'))
        ->groupBy('anio', 'mes')
        ->get();
        
        return view('dashboard', compact(
            'cuentas',
            'totalSaldo',
            'movimientosRecientes',
            'movimientosPorMes'
        ));
    }
}
