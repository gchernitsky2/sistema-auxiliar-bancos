<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movimiento;
use App\Models\CuentaBancaria;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FlujoProyeccionesController extends Controller
{
    public function index()
    {
        return view('flujo-proyecciones.index-gray');
    }

    public function obtener(Request $request)
    {
        try {
            $mes = $request->input('mes', date('n'));
            $anio = $request->input('anio', date('Y'));
            $cuentaId = $request->input('cuenta_id');

            // Calcular saldo inicial (saldo al final del mes anterior)
            $primerDiaMes = Carbon::create($anio, $mes, 1)->startOfDay();
            $ultimoDiaMesAnterior = $primerDiaMes->copy()->subDay()->endOfDay();

            // Query para movimientos
            $query = Movimiento::whereYear('fecha_movimiento', $anio)
                ->whereMonth('fecha_movimiento', $mes)
                ->whereNull('deleted_at');

            if ($cuentaId) {
                $query->where('cuenta_bancaria_id', $cuentaId);
            }

            // Obtener movimientos con información de cuenta
            $movimientos = $query->with('cuentaBancaria')
                ->orderBy('fecha_movimiento', 'asc')
                ->get()
                ->map(function($mov) {
                    return [
                        'id' => $mov->id,
                        'fecha_movimiento' => $mov->fecha_movimiento->format('Y-m-d'),
                        'concepto' => $mov->concepto,
                        'categoria' => $mov->categoria,
                        'clase' => $mov->clase,
                        'monto' => floatval($mov->monto),
                        'tipo' => $mov->tipo,
                        'banco' => $mov->cuentaBancaria->banco ?? 'Sin banco',
                        'numero_cuenta' => $mov->cuentaBancaria->numero_cuenta ?? '',
                    ];
                });

            // Calcular saldo inicial (sumar todos los movimientos hasta el mes anterior)
            $queryInicial = Movimiento::where('fecha_movimiento', '<=', $ultimoDiaMesAnterior)
                ->whereNull('deleted_at');

            if ($cuentaId) {
                $queryInicial->where('cuenta_bancaria_id', $cuentaId);
            }

            $movimientosAnteriores = $queryInicial->get();

            $saldoInicial = 0;
            foreach ($movimientosAnteriores as $mov) {
                if ($mov->tipo === 'ingreso') {
                    $saldoInicial += floatval($mov->monto);
                } else {
                    $saldoInicial -= floatval($mov->monto);
                }
            }

            return response()->json([
                'success' => true,
                'movimientos' => $movimientos,
                'saldo_inicial' => $saldoInicial,
                'mes' => $mes,
                'anio' => $anio,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar flujo de caja: ' . $e->getMessage()
            ], 500);
        }
    }
}