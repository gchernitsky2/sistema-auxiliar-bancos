<?php

namespace App\Http\Controllers;

use App\Models\MovimientoBancarioMejorado;
use App\Models\CuentaBancaria;
use App\Models\ConfiguracionLista;
use App\Models\RentaConfiguracion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DepositosGastosController extends Controller
{
    /**
     * Resumen General - Vista principal con estadísticas
     */
    public function resumen(Request $request)
    {
        $fechaInicio = $request->fecha_inicio ?? Carbon::now()->startOfMonth()->toDateString();
        $fechaFin = $request->fecha_fin ?? Carbon::now()->endOfMonth()->toDateString();

        // Estadísticas generales
        $totalIngresos = MovimientoBancarioMejorado::activos()
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->sum('ingreso');

        $totalEgresos = MovimientoBancarioMejorado::activos()
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->sum('egreso');

        $saldo = $totalIngresos - $totalEgresos;

        // Saldo actual de todas las cuentas
        $cuentas = CuentaBancaria::activas()->with('banco')->get();
        $saldoTotal = $cuentas->sum('saldo_actual');

        // Ingresos por clase
        $ingresosPorClase = MovimientoBancarioMejorado::activos()
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->where('tipo_movimiento', 'ingreso')
            ->select('clase', DB::raw('SUM(ingreso) as total'))
            ->groupBy('clase')
            ->orderByDesc('total')
            ->get();

        // Egresos por clase
        $egresosPorClase = MovimientoBancarioMejorado::activos()
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->where('tipo_movimiento', 'egreso')
            ->select('clase', DB::raw('SUM(egreso) as total'))
            ->groupBy('clase')
            ->orderByDesc('total')
            ->get();

        // Egresos por categoría
        $egresosPorCategoria = MovimientoBancarioMejorado::activos()
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->where('tipo_movimiento', 'egreso')
            ->select('categoria', DB::raw('SUM(egreso) as total'))
            ->groupBy('categoria')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Movimientos recientes
        $movimientosRecientes = MovimientoBancarioMejorado::with(['cuentaBancaria.banco'])
            ->activos()
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->orderBy('fecha', 'desc')
            ->limit(10)
            ->get();

        return view('depositos-gastos.resumen', compact(
            'totalIngresos',
            'totalEgresos',
            'saldo',
            'saldoTotal',
            'cuentas',
            'ingresosPorClase',
            'egresosPorClase',
            'egresosPorCategoria',
            'movimientosRecientes',
            'fechaInicio',
            'fechaFin'
        ));
    }

    /**
     * Ingresos por Recibir - Registro de ingresos esperados
     */
    public function ingresosPorRecibir(Request $request)
    {
        // Por ahora mostramos rentas pendientes de cobro
        $query = RentaConfiguracion::where('activo', true);

        if ($request->filled('cliente')) {
            $query->where('cliente', 'like', '%' . $request->cliente . '%');
        }

        $rentasActivas = $query->orderBy('cliente')->get();

        // Calcular ingresos esperados del mes actual
        $mesActual = Carbon::now()->format('F');
        $anioActual = Carbon::now()->year;

        $ingresosEsperados = $rentasActivas->map(function ($renta) use ($mesActual, $anioActual) {
            // Verificar si ya se cobró este mes
            $yaCobrado = MovimientoBancarioMejorado::activos()
                ->where('configuracion_renta_id', $renta->id)
                ->where('mes_renta', $mesActual)
                ->where('anio_renta', $anioActual)
                ->exists();

            return [
                'renta' => $renta,
                'monto_esperado' => $renta->sin_iva ? $renta->importe_neto : ($renta->importe_neto + $renta->iva),
                'ya_cobrado' => $yaCobrado,
                'mes' => $mesActual,
                'anio' => $anioActual
            ];
        });

        $totalEsperado = $ingresosEsperados->where('ya_cobrado', false)->sum('monto_esperado');
        $totalCobrado = $ingresosEsperados->where('ya_cobrado', true)->sum('monto_esperado');

        return view('depositos-gastos.ingresos-por-recibir', compact(
            'ingresosEsperados',
            'totalEsperado',
            'totalCobrado',
            'mesActual',
            'anioActual'
        ));
    }

    /**
     * Pagos por Realizar - Lista de pagos pendientes y próximos
     */
    public function pagosPorRealizar(Request $request)
    {
        // Lista de pagos recurrentes (facturas, servicios, etc.)
        $pagosRecurrentes = ConfiguracionLista::tipo('pago_recurrente')
            ->activo()
            ->ordenado()
            ->get();

        // Egresos del mes actual para comparar
        $mesActual = Carbon::now();
        $egresosDelMes = MovimientoBancarioMejorado::activos()
            ->where('tipo_movimiento', 'egreso')
            ->whereYear('fecha', $mesActual->year)
            ->whereMonth('fecha', $mesActual->month)
            ->select('concepto', 'beneficiario', 'categoria', DB::raw('SUM(egreso) as total'))
            ->groupBy('concepto', 'beneficiario', 'categoria')
            ->get();

        // Calcular pagos pendientes (esto es un sistema simple, después se puede mejorar)
        $pagosPendientes = [];

        // Saldo disponible en cuentas
        $cuentas = CuentaBancaria::activas()->get();
        $saldoDisponible = $cuentas->sum('saldo_actual');

        return view('depositos-gastos.pagos-por-realizar', compact(
            'pagosRecurrentes',
            'egresosDelMes',
            'pagosPendientes',
            'saldoDisponible',
            'cuentas'
        ));
    }

    /**
     * Sugerencias IA - Análisis y recomendaciones
     */
    public function sugerenciasIA(Request $request)
    {
        $mesActual = Carbon::now();
        $mesAnterior = Carbon::now()->subMonth();

        // Análisis del mes actual vs mes anterior
        $ingresosEsteMes = MovimientoBancarioMejorado::activos()
            ->whereYear('fecha', $mesActual->year)
            ->whereMonth('fecha', $mesActual->month)
            ->sum('ingreso');

        $ingresosMesAnterior = MovimientoBancarioMejorado::activos()
            ->whereYear('fecha', $mesAnterior->year)
            ->whereMonth('fecha', $mesAnterior->month)
            ->sum('ingreso');

        $egresosEsteMes = MovimientoBancarioMejorado::activos()
            ->whereYear('fecha', $mesActual->year)
            ->whereMonth('fecha', $mesActual->month)
            ->sum('egreso');

        $egresosMesAnterior = MovimientoBancarioMejorado::activos()
            ->whereYear('fecha', $mesAnterior->year)
            ->whereMonth('fecha', $mesAnterior->month)
            ->sum('egreso');

        // Calcular variaciones
        $variacionIngresos = $ingresosEsteMes - $ingresosMesAnterior;
        $variacionEgresos = $egresosEsteMes - $egresosMesAnterior;
        $porcentajeVariacionIngresos = $ingresosMesAnterior > 0
            ? (($variacionIngresos / $ingresosMesAnterior) * 100)
            : 0;
        $porcentajeVariacionEgresos = $egresosMesAnterior > 0
            ? (($variacionEgresos / $egresosMesAnterior) * 100)
            : 0;

        // Categorías con mayor gasto
        $topCategorias = MovimientoBancarioMejorado::activos()
            ->whereYear('fecha', $mesActual->year)
            ->whereMonth('fecha', $mesActual->month)
            ->where('tipo_movimiento', 'egreso')
            ->select('categoria', DB::raw('SUM(egreso) as total'))
            ->groupBy('categoria')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Rentas pendientes de cobro
        $rentasPendientes = RentaConfiguracion::where('activo', true)
            ->get()
            ->filter(function ($renta) use ($mesActual) {
                $yaCobrado = MovimientoBancarioMejorado::activos()
                    ->where('configuracion_renta_id', $renta->id)
                    ->where('mes_renta', $mesActual->format('F'))
                    ->where('anio_renta', $mesActual->year)
                    ->exists();
                return !$yaCobrado;
            });

        $totalRentasPendientes = $rentasPendientes->sum(function ($renta) {
            return $renta->sin_iva ? $renta->importe_neto : ($renta->importe_neto + $renta->iva);
        });

        // Generar sugerencias
        $sugerencias = [];

        // Sugerencia 1: Rentas pendientes
        if ($rentasPendientes->count() > 0) {
            $sugerencias[] = [
                'tipo' => 'warning',
                'titulo' => 'Rentas Pendientes de Cobro',
                'descripcion' => "Tienes {$rentasPendientes->count()} renta(s) pendiente(s) de cobro por un total de $" . number_format($totalRentasPendientes, 2),
                'accion' => 'Registrar cobros pendientes',
                'icono' => 'fas fa-exclamation-triangle'
            ];
        }

        // Sugerencia 2: Variación de ingresos
        if ($porcentajeVariacionIngresos < -10) {
            $sugerencias[] = [
                'tipo' => 'danger',
                'titulo' => 'Disminución de Ingresos',
                'descripcion' => "Los ingresos disminuyeron " . number_format(abs($porcentajeVariacionIngresos), 1) . "% respecto al mes anterior",
                'accion' => 'Revisar causas de la disminución',
                'icono' => 'fas fa-arrow-down'
            ];
        } elseif ($porcentajeVariacionIngresos > 10) {
            $sugerencias[] = [
                'tipo' => 'success',
                'titulo' => 'Incremento de Ingresos',
                'descripcion' => "Los ingresos aumentaron " . number_format($porcentajeVariacionIngresos, 1) . "% respecto al mes anterior",
                'accion' => 'Continuar con la estrategia actual',
                'icono' => 'fas fa-arrow-up'
            ];
        }

        // Sugerencia 3: Variación de egresos
        if ($porcentajeVariacionEgresos > 15) {
            $sugerencias[] = [
                'tipo' => 'warning',
                'titulo' => 'Aumento de Egresos',
                'descripcion' => "Los egresos aumentaron " . number_format($porcentajeVariacionEgresos, 1) . "% respecto al mes anterior",
                'accion' => 'Revisar y optimizar gastos',
                'icono' => 'fas fa-chart-line'
            ];
        }

        // Sugerencia 4: Saldo bajo
        $saldoTotal = CuentaBancaria::activas()->sum('saldo_actual');
        $promedioEgresosMensuales = MovimientoBancarioMejorado::activos()
            ->where('tipo_movimiento', 'egreso')
            ->whereYear('fecha', '>=', Carbon::now()->subMonths(3)->year)
            ->avg('egreso');

        if ($promedioEgresosMensuales > 0 && $saldoTotal < ($promedioEgresosMensuales * 0.5)) {
            $sugerencias[] = [
                'tipo' => 'danger',
                'titulo' => 'Saldo Bajo',
                'descripcion' => "El saldo actual es menor al 50% del promedio de egresos mensuales",
                'accion' => 'Considerar incrementar reservas de efectivo',
                'icono' => 'fas fa-wallet'
            ];
        }

        // Si no hay sugerencias críticas
        if (empty($sugerencias)) {
            $sugerencias[] = [
                'tipo' => 'info',
                'titulo' => 'Todo en Orden',
                'descripcion' => 'No se detectaron alertas importantes en este momento',
                'accion' => 'Continuar monitoreando',
                'icono' => 'fas fa-check-circle'
            ];
        }

        return view('depositos-gastos.sugerencias-ia', compact(
            'sugerencias',
            'ingresosEsteMes',
            'ingresosMesAnterior',
            'egresosEsteMes',
            'egresosMesAnterior',
            'variacionIngresos',
            'variacionEgresos',
            'porcentajeVariacionIngresos',
            'porcentajeVariacionEgresos',
            'topCategorias',
            'rentasPendientes',
            'totalRentasPendientes'
        ));
    }
}
