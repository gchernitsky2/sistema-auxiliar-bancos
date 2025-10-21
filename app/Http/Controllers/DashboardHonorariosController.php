<?php

namespace App\Http\Controllers;

use App\Models\HonorarioPago;
use App\Models\HonorarioPagoDetalle;
use App\Models\Movimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardHonorariosController extends Controller
{
    public function index()
    {
        return view('administracion.dashboard-honorarios');
    }

    public function obtenerEstadisticas(Request $request)
    {
        try {
            // Obtener mes y año del request o usar el actual
            $mesSeleccionado = $request->input('mes', now()->month);
            $anioSeleccionado = $request->input('anio', now()->year);

            $mesActual = now()->month;
            $anioActual = now()->year;

            // Estadísticas generales
            $totalHonorarios = HonorarioPago::sum('monto_honorario');
            $totalPagado = HonorarioPago::sum('monto_pagado');
            $totalPendiente = HonorarioPago::sum('saldo_pendiente');

            $honorariosPendientes = HonorarioPago::where('estado', 'pendiente')->count();
            $honorariosPagados = HonorarioPago::where('estado', 'pagado_completo')->count();
            $honorariosParciales = HonorarioPago::where('estado', 'pagado_parcial')->count();

            // Honorarios del mes actual
            $honorariosMesActual = HonorarioPago::where('mes', $mesActual)
                ->where('anio', $anioActual)
                ->get();

            $totalMesActual = $honorariosMesActual->sum('monto_honorario');
            $pagadoMesActual = $honorariosMesActual->sum('monto_pagado');
            $pendienteMesActual = $honorariosMesActual->sum('saldo_pendiente');

            // NUEVO: Total de RENTAS cobradas en el mes seleccionado
            $rentasCobradasMes = Movimiento::where('es_renta', true)
                ->whereNotNull('cliente')
                ->where('mes_renta', $mesSeleccionado)
                ->where('ano_renta', $anioSeleccionado)
                ->sum('monto');

            // Cantidad de rentas cobradas en el mes
            $cantidadRentasCobradasMes = Movimiento::where('es_renta', true)
                ->whereNotNull('cliente')
                ->where('mes_renta', $mesSeleccionado)
                ->where('ano_renta', $anioSeleccionado)
                ->count();

            // Honorarios por cliente (Top 10)
            $honorariosPorCliente = HonorarioPago::select('cliente',
                    DB::raw('SUM(monto_honorario) as total_honorarios'),
                    DB::raw('SUM(monto_pagado) as total_pagado'),
                    DB::raw('SUM(saldo_pendiente) as total_pendiente'))
                ->groupBy('cliente')
                ->orderByDesc('total_honorarios')
                ->limit(10)
                ->get();

            // Tendencia últimos 6 meses
            $tendencia = [];
            for ($i = 5; $i >= 0; $i--) {
                $fecha = now()->subMonths($i);
                $mes = $fecha->month;
                $anio = $fecha->year;

                $stats = HonorarioPago::where('mes', $mes)
                    ->where('anio', $anio)
                    ->selectRaw('
                        SUM(monto_honorario) as total,
                        SUM(monto_pagado) as pagado,
                        SUM(saldo_pendiente) as pendiente
                    ')
                    ->first();

                $tendencia[] = [
                    'mes' => $fecha->format('M Y'),
                    'total' => floatval($stats->total ?? 0),
                    'pagado' => floatval($stats->pagado ?? 0),
                    'pendiente' => floatval($stats->pendiente ?? 0)
                ];
            }

            // Próximos vencimientos (honorarios antiguos pendientes)
            $vencimientos = HonorarioPago::where('estado', '!=', 'pagado_completo')
                ->orderBy('anio')
                ->orderBy('mes')
                ->limit(10)
                ->get()
                ->map(function($h) {
                    return [
                        'id' => $h->id,
                        'cliente' => $h->cliente,
                        'periodo' => $h->mes . '/' . $h->anio,
                        'monto' => $h->saldo_pendiente,
                        'dias_vencido' => now()->diffInDays(Carbon::createFromDate($h->anio, $h->mes, 1), false)
                    ];
                });

            // Tasa de cobro (eficiencia de cobro)
            $tasaCobro = 0;
            if ($totalHonorarios > 0) {
                $tasaCobro = round(($totalPagado / $totalHonorarios) * 100, 2);
            }

            return response()->json([
                'success' => true,
                'estadisticas' => [
                    'general' => [
                        'total_honorarios' => floatval($totalHonorarios),
                        'total_pagado' => floatval($totalPagado),
                        'total_pendiente' => floatval($totalPendiente),
                        'honorarios_pendientes' => $honorariosPendientes,
                        'honorarios_pagados' => $honorariosPagados,
                        'honorarios_parciales' => $honorariosParciales,
                        'tasa_cobro' => $tasaCobro
                    ],
                    'mes_actual' => [
                        'total' => floatval($totalMesActual),
                        'pagado' => floatval($pagadoMesActual),
                        'pendiente' => floatval($pendienteMesActual)
                    ],
                    'mes_seleccionado' => [
                        'mes' => intval($mesSeleccionado),
                        'anio' => intval($anioSeleccionado),
                        'rentas_cobradas' => floatval($rentasCobradasMes),
                        'cantidad_rentas' => intval($cantidadRentasCobradasMes)
                    ],
                    'por_cliente' => $honorariosPorCliente,
                    'tendencia' => $tendencia,
                    'vencimientos' => $vencimientos
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
            ], 500);
        }
    }

    public function obtenerPagosRecientes(Request $request)
    {
        try {
            $pagos = HonorarioPagoDetalle::with(['honorarioPago', 'movimientoPago'])
                ->orderByDesc('fecha_pago')
                ->limit(20)
                ->get()
                ->map(function($pago) {
                    return [
                        'id' => $pago->id,
                        'fecha' => $pago->fecha_pago->format('Y-m-d'),
                        'cliente' => $pago->honorarioPago->cliente ?? '',
                        'periodo' => $pago->honorarioPago->mes . '/' . $pago->honorarioPago->anio,
                        'monto' => floatval($pago->monto),
                        'metodo' => $pago->metodo_pago ?? 'No especificado',
                        'referencia' => $pago->referencia ?? ''
                    ];
                });

            return response()->json([
                'success' => true,
                'pagos' => $pagos
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener pagos: ' . $e->getMessage()
            ], 500);
        }
    }
}
