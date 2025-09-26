<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CuentaBancaria;
use App\Models\Movimiento;
use Illuminate\Support\Facades\DB;

class AuxiliarController extends Controller
{
    public function index(Request $request)
    {
        $cuentas = CuentaBancaria::with('banco')->get();
        $cuentaPrincipal = CuentaBancaria::principal()->first();
        $cuentaId = $request->cuenta_id ?: ($cuentaPrincipal ? $cuentaPrincipal->id : null);
        $fechaDesde = $request->fecha_desde;
        $fechaHasta = $request->fecha_hasta;
        
        $auxiliar = null;
        $movimientos = collect();
        
        if ($cuentaId) {
            $cuenta = CuentaBancaria::with('banco')->find($cuentaId);
            
            if ($cuenta) {
                $query = Movimiento::where('cuenta_bancaria_id', $cuentaId)
                    ->with(['tipoMovimiento', 'user'])
                    ->orderBy('fecha_movimiento', 'asc')
                    ->orderBy('created_at', 'asc');
                
                if ($fechaDesde) {
                    $query->where('fecha_movimiento', '>=', $fechaDesde);
                }
                
                if ($fechaHasta) {
                    $query->where('fecha_movimiento', '<=', $fechaHasta);
                }
                
                $movimientos = $query->get();
                
                // Calcular saldo inicial (todos los movimientos antes de fecha_desde)
                $saldoInicial = 0;
                if ($fechaDesde) {
                    $movimientosAnteriores = Movimiento::where('cuenta_bancaria_id', $cuentaId)
                        ->where('fecha_movimiento', '<', $fechaDesde)
                        ->get();
                    
                    foreach ($movimientosAnteriores as $mov) {
                        if ($mov->tipo == 'abono') {
                            $saldoInicial += $mov->monto;
                        } else {
                            $saldoInicial -= $mov->monto;
                        }
                    }
                }
                
                // Calcular totales
                $totalIngresos = $movimientos->where('tipo', 'abono')->sum('monto');
                $totalEgresos = $movimientos->where('tipo', 'cargo')->sum('monto');
                
                // Calcular préstamos socios
                $prestamosMovimientos = $movimientos->filter(function ($mov) {
                    return $mov->es_prestamo_socio == true;
                });
                $totalPrestamos = $prestamosMovimientos->where('tipo', 'abono')->sum('monto') - 
                                 $prestamosMovimientos->where('tipo', 'cargo')->sum('monto');
                
                // Calcular movimientos www
                $wwwMovimientos = $movimientos->filter(function ($mov) {
                    return $mov->es_www == true;
                });
                $totalWWW = $wwwMovimientos->where('tipo', 'abono')->sum('monto') - 
                           $wwwMovimientos->where('tipo', 'cargo')->sum('monto');
                
                // Calcular saldo acumulado para cada movimiento
                $saldoAcumulado = $saldoInicial;
                foreach ($movimientos as $movimiento) {
                    if ($movimiento->tipo == 'abono') {
                        $saldoAcumulado += $movimiento->monto;
                    } else {
                        $saldoAcumulado -= $movimiento->monto;
                    }
                    $movimiento->saldo_acumulado = $saldoAcumulado;
                }
                
                $auxiliar = [
                    'cuenta' => $cuenta,
                    'saldo_inicial' => $saldoInicial,
                    'total_ingresos' => $totalIngresos,
                    'total_egresos' => $totalEgresos,
                    'saldo_final' => $saldoInicial + $totalIngresos - $totalEgresos,
                    'total_prestamos' => $totalPrestamos,
                    'total_www' => $totalWWW,
                    'cantidad_movimientos' => $movimientos->count(),
                    'cantidad_ingresos' => $movimientos->where('tipo', 'abono')->count(),
                    'cantidad_egresos' => $movimientos->where('tipo', 'cargo')->count(),
                ];
            }
        }
        
        return view('auxiliar.index', compact('cuentas', 'auxiliar', 'movimientos', 'cuentaId', 'fechaDesde', 'fechaHasta'));
    }
    
    public function exportar(Request $request)
    {
        // Implementar exportación a Excel/PDF
        return redirect()->back()->with('info', 'Función de exportación en desarrollo');
    }
}