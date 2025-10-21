<?php

namespace App\Http\Controllers;

use App\Models\CatalogoCuenta;
use App\Models\PolizaContable;
use App\Models\PeriodoContable;
use App\Models\Balanza;
use Illuminate\Http\Request;
use DB;

class ContabilidadController extends Controller
{
    public function dashboard()
    {
        $periodoActual = PeriodoContable::where('activo', true)->first();

        $estadisticas = [
            'total_polizas' => PolizaContable::where('periodo_contable_id', $periodoActual->id)->count(),
            'polizas_aprobadas' => PolizaContable::where('periodo_contable_id', $periodoActual->id)
                                                  ->where('estado', 'aprobada')
                                                  ->count(),
            'total_ingresos' => Balanza::where('periodo_contable_id', $periodoActual->id)
                                        ->where('tipo_cuenta', 'ingreso')
                                        ->sum('abonos'),
            'total_egresos' => Balanza::where('periodo_contable_id', $periodoActual->id)
                                       ->where('tipo_cuenta', 'egreso')
                                       ->sum('cargos'),
        ];

        $utilidadNeta = $estadisticas['total_ingresos'] - $estadisticas['total_egresos'];

        return view('contabilidad.dashboard', compact('periodoActual', 'estadisticas', 'utilidadNeta'));
    }

    public function balanza(Request $request)
    {
        $periodoId = $request->input('periodo_id');
        $periodo = PeriodoContable::findOrFail($periodoId);

        $balanza = Balanza::where('periodo_contable_id', $periodoId)
                          ->with('cuenta')
                          ->orderBy('cuenta_codigo')
                          ->get();

        // Agrupar por tipo
        $balanzaAgrupada = $balanza->groupBy('tipo_cuenta');

        return view('contabilidad.balanza', compact('periodo', 'balanza', 'balanzaAgrupada'));
    }

    public function estadoResultados(Request $request)
    {
        $periodoId = $request->input('periodo_id');
        $periodo = PeriodoContable::findOrFail($periodoId);

        // Ingresos
        $ingresos = Balanza::where('periodo_contable_id', $periodoId)
                           ->where('tipo_cuenta', 'ingreso')
                           ->get();

        // Egresos
        $egresos = Balanza::where('periodo_contable_id', $periodoId)
                          ->where('tipo_cuenta', 'egreso')
                          ->get();

        $totalIngresos = $ingresos->sum('abonos');
        $totalEgresos = $egresos->sum('cargos');
        $utilidadNeta = $totalIngresos - $totalEgresos;

        return view('contabilidad.estado-resultados', compact(
            'periodo',
            'ingresos',
            'egresos',
            'totalIngresos',
            'totalEgresos',
            'utilidadNeta'
        ));
    }

    public function balanceGeneral(Request $request)
    {
        $periodoId = $request->input('periodo_id');
        $periodo = PeriodoContable::findOrFail($periodoId);

        // Activos
        $activos = Balanza::where('periodo_contable_id', $periodoId)
                          ->where('tipo_cuenta', 'activo')
                          ->get();

        // Pasivos
        $pasivos = Balanza::where('periodo_contable_id', $periodoId)
                          ->where('tipo_cuenta', 'pasivo')
                          ->get();

        // Capital
        $capital = Balanza::where('periodo_contable_id', $periodoId)
                          ->where('tipo_cuenta', 'capital')
                          ->get();

        $totalActivos = $activos->sum('saldo_final');
        $totalPasivos = $pasivos->sum('saldo_final');
        $totalCapital = $capital->sum('saldo_final');

        return view('contabilidad.balance-general', compact(
            'periodo',
            'activos',
            'pasivos',
            'capital',
            'totalActivos',
            'totalPasivos',
            'totalCapital'
        ));
    }

    public function generarBalanza($periodoId)
    {
        $periodo = PeriodoContable::findOrFail($periodoId);

        // Limpiar balanza anterior si existe
        Balanza::where('periodo_contable_id', $periodoId)->delete();

        // Obtener todas las cuentas afectables
        $cuentas = CatalogoCuenta::where('afectable', true)->get();

        foreach ($cuentas as $cuenta) {
            // Calcular movimientos del período
            $movimientos = DB::table('polizas_detalles')
                             ->join('polizas_contables', 'polizas_detalles.poliza_contable_id', '=', 'polizas_contables.id')
                             ->where('polizas_contables.periodo_contable_id', $periodoId)
                             ->where('polizas_contables.estado', 'aprobada')
                             ->where('polizas_detalles.cuenta_codigo', $cuenta->codigo)
                             ->selectRaw('SUM(debe) as total_cargos, SUM(haber) as total_abonos')
                             ->first();

            $cargos = $movimientos->total_cargos ?? 0;
            $abonos = $movimientos->total_abonos ?? 0;

            // Calcular saldo final
            if ($cuenta->naturaleza === 'deudora') {
                $saldoFinal = $cuenta->saldo_inicial + $cargos - $abonos;
            } else {
                $saldoFinal = $cuenta->saldo_inicial + $abonos - $cargos;
            }

            Balanza::create([
                'periodo_contable_id' => $periodoId,
                'cuenta_codigo' => $cuenta->codigo,
                'cuenta_nombre' => $cuenta->nombre,
                'tipo_cuenta' => $cuenta->tipo,
                'saldo_inicial' => $cuenta->saldo_inicial,
                'cargos' => $cargos,
                'abonos' => $abonos,
                'saldo_final' => $saldoFinal,
                'naturaleza' => $cuenta->naturaleza,
            ]);
        }

        return redirect()->back()->with('success', 'Balanza generada correctamente');
    }
}
