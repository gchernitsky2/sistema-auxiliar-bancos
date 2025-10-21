<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CuentaBancaria;
use App\Models\Movimiento;
use Illuminate\Support\Facades\DB;
use App\Exports\AuxiliarBancarioExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AuxiliarController extends Controller
{
    public function index(Request $request)
    {
        $cuentas = CuentaBancaria::with('banco')->get();
        $cuentaPrincipal = CuentaBancaria::principal()->first();
        $cuentaId = $request->cuenta_id ?: ($cuentaPrincipal ? $cuentaPrincipal->id : null);
        $fechaDesde = $request->fecha_desde;
        $fechaHasta = $request->fecha_hasta;

        // Nuevos filtros
        $busqueda = $request->busqueda;
        $tipoFiltro = $request->tipo_filtro;
        $montoMin = $request->monto_min;
        $montoMax = $request->monto_max;
        $estadoConciliacion = $request->estado_conciliacion;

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

                // Filtro de búsqueda por concepto o beneficiario
                if ($busqueda) {
                    $query->where(function($q) use ($busqueda) {
                        $q->where('concepto', 'like', "%{$busqueda}%")
                          ->orWhere('beneficiario', 'like', "%{$busqueda}%")
                          ->orWhere('referencia', 'like', "%{$busqueda}%");
                    });
                }

                // Filtro por tipo de movimiento
                if ($tipoFiltro && $tipoFiltro !== 'todos') {
                    $query->where('tipo', $tipoFiltro);
                }

                // Filtro por rango de monto
                if ($montoMin) {
                    $query->where('monto', '>=', $montoMin);
                }
                if ($montoMax) {
                    $query->where('monto', '<=', $montoMax);
                }

                // Filtro por estado de conciliación
                if ($estadoConciliacion && $estadoConciliacion !== 'todos') {
                    $query->where('estado', $estadoConciliacion);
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
        
        return view('auxiliar.index', compact(
            'cuentas',
            'auxiliar',
            'movimientos',
            'cuentaId',
            'fechaDesde',
            'fechaHasta',
            'busqueda',
            'tipoFiltro',
            'montoMin',
            'montoMax',
            'estadoConciliacion'
        ));
    }
    
    public function exportar(Request $request)
    {
        $formato = $request->formato ?? 'excel';
        $cuentaId = $request->cuenta_id;
        $fechaDesde = $request->fecha_desde;
        $fechaHasta = $request->fecha_hasta;

        if (!$cuentaId) {
            return redirect()->back()->with('error', 'Debe seleccionar una cuenta bancaria');
        }

        $cuenta = CuentaBancaria::with('banco')->find($cuentaId);

        if (!$cuenta) {
            return redirect()->back()->with('error', 'Cuenta no encontrada');
        }

        // Calcular auxiliar (mismo código que en index)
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

        // Calcular saldo inicial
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

        $auxiliar = [
            'cuenta' => $cuenta,
            'saldo_inicial' => $saldoInicial,
            'total_ingresos' => $totalIngresos,
            'total_egresos' => $totalEgresos,
            'saldo_final' => $saldoInicial + $totalIngresos - $totalEgresos,
        ];

        // Calcular saldo acumulado
        $saldoAcumulado = $saldoInicial;
        foreach ($movimientos as $movimiento) {
            if ($movimiento->tipo == 'abono') {
                $saldoAcumulado += $movimiento->monto;
            } else {
                $saldoAcumulado -= $movimiento->monto;
            }
            $movimiento->saldo_acumulado = $saldoAcumulado;
        }

        $filename = 'auxiliar_' . $cuenta->banco->nombre . '_' . $cuenta->numero_cuenta . '_' . date('Y-m-d');

        if ($formato === 'excel') {
            return Excel::download(
                new AuxiliarBancarioExport($cuentaId, $fechaDesde, $fechaHasta, $auxiliar, $cuenta),
                $filename . '.xlsx'
            );
        } elseif ($formato === 'pdf') {
            $pdf = Pdf::loadView('auxiliar.pdf', compact('auxiliar', 'movimientos', 'fechaDesde', 'fechaHasta'));
            return $pdf->download($filename . '.pdf');
        }

        return redirect()->back()->with('error', 'Formato no válido');
    }

    public function toggleConciliacion(Request $request, $id)
    {
        try {
            $movimiento = Movimiento::findOrFail($id);

            // Cambiar estado de conciliación
            if ($movimiento->estado === 'conciliado') {
                $movimiento->estado = 'pendiente';
            } else {
                $movimiento->estado = 'conciliado';
            }

            $movimiento->save();

            return response()->json([
                'success' => true,
                'estado' => $movimiento->estado,
                'message' => $movimiento->estado === 'conciliado'
                    ? 'Movimiento marcado como conciliado'
                    : 'Movimiento marcado como pendiente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el estado'
            ], 500);
        }
    }

    public function conciliarMasivo(Request $request)
    {
        try {
            $movimientoIds = $request->movimiento_ids;
            $accion = $request->accion; // 'conciliar' o 'desconciliar'

            if (!$movimientoIds || count($movimientoIds) === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se seleccionaron movimientos'
                ], 400);
            }

            $nuevoEstado = $accion === 'conciliar' ? 'conciliado' : 'pendiente';

            Movimiento::whereIn('id', $movimientoIds)
                ->update(['estado' => $nuevoEstado]);

            return response()->json([
                'success' => true,
                'message' => count($movimientoIds) . ' movimientos actualizados correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar los movimientos'
            ], 500);
        }
    }
}