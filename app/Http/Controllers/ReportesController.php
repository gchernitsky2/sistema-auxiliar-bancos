<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movimiento;
use App\Models\CuentaBancaria;
use App\Models\TipoMovimiento;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportesController extends Controller
{
    public function index(Request $request)
    {
        $cuentas = CuentaBancaria::with('banco')->get();
        $tiposMovimiento = TipoMovimiento::all();
        
        // Inicializar datos de reporte
        $reportData = [];
        $chartData = [];
        
        if ($request->filled('tipo_reporte')) {
            switch ($request->tipo_reporte) {
                case 'flujo_fechas':
                    $reportData = $this->reporteFlujoFechas($request);
                    break;
                case 'flujo_mensual':
                    $reportData = $this->reporteFlujoMensual($request);
                    break;
                case 'ingresos_categoria':
                    $reportData = $this->reporteIngresosPorCategoria($request);
                    $chartData = $this->getChartData($reportData, 'categoria', 'total_ingresos');
                    break;
                case 'egresos_categoria':
                    $reportData = $this->reporteEgresosPorCategoria($request);
                    $chartData = $this->getChartData($reportData, 'categoria', 'total_egresos');
                    break;
                case 'por_clase':
                    $reportData = $this->reportePorClase($request);
                    $chartData = $this->getChartData($reportData, 'clase', 'total');
                    break;
                case 'por_cliente':
                    $reportData = $this->reportePorCliente($request);
                    $chartData = $this->getChartData($reportData, 'cliente', 'total');
                    break;
                case 'por_inmueble':
                    $reportData = $this->reportePorInmueble($request);
                    $chartData = $this->getChartData($reportData, 'inmueble', 'total');
                    break;
                case 'www':
                    $reportData = $this->reporteWWW($request);
                    break;
                case 'prestamo_socios':
                    $reportData = $this->reportePrestamoSocios($request);
                    break;
                case 'iva_desglosado':
                    $reportData = $this->reporteIVADesglosado($request);
                    break;
            }
        }
        
        return view('reportes.index-gray', compact('cuentas', 'tiposMovimiento', 'reportData', 'chartData'));
    }
    
    private function reporteFlujoFechas(Request $request)
    {
        $query = Movimiento::with(['cuentaBancaria', 'tipoMovimiento'])
            ->whereBetween('fecha_movimiento', [$request->fecha_desde, $request->fecha_hasta]);
            
        if ($request->filled('cuenta_id')) {
            $query->where('cuenta_bancaria_id', $request->cuenta_id);
        }
        
        return $query->orderBy('fecha_movimiento')->get();
    }
    
    private function reporteFlujoMensual(Request $request)
    {
        $year = $request->año ?? Carbon::now()->year;
        
        $query = Movimiento::select(
            DB::raw("CAST(strftime('%m', fecha_movimiento) AS INTEGER) as mes"),
            DB::raw('SUM(CASE WHEN tipo = "abono" THEN monto ELSE 0 END) as ingresos'),
            DB::raw('SUM(CASE WHEN tipo = "cargo" THEN monto ELSE 0 END) as egresos'),
            DB::raw('COUNT(*) as total_movimientos')
        )
        ->whereRaw("strftime('%Y', fecha_movimiento) = ?", [$year])
        ->groupBy(DB::raw("strftime('%m', fecha_movimiento)"))
        ->orderBy('mes');
        
        if ($request->filled('cuenta_id')) {
            $query->where('cuenta_bancaria_id', $request->cuenta_id);
        }
        
        return $query->get();
    }
    
    private function reporteIngresosPorCategoria(Request $request)
    {
        $query = Movimiento::select('categoria', DB::raw('SUM(monto) as total_ingresos'), DB::raw('COUNT(*) as cantidad'))
            ->where('tipo', 'abono')
            ->whereNotNull('categoria')
            ->groupBy('categoria')
            ->orderBy('total_ingresos', 'desc');
            
        $this->applyDateFilters($query, $request);
        $this->applyAccountFilter($query, $request);
        
        return $query->get();
    }
    
    private function reporteEgresosPorCategoria(Request $request)
    {
        $query = Movimiento::select('categoria', DB::raw('SUM(monto) as total_egresos'), DB::raw('COUNT(*) as cantidad'))
            ->where('tipo', 'cargo')
            ->whereNotNull('categoria')
            ->groupBy('categoria')
            ->orderBy('total_egresos', 'desc');
            
        $this->applyDateFilters($query, $request);
        $this->applyAccountFilter($query, $request);
        
        return $query->get();
    }
    
    private function reportePorClase(Request $request)
    {
        $query = Movimiento::select(
            'clase',
            DB::raw('SUM(CASE WHEN tipo = "abono" THEN monto ELSE 0 END) as ingresos'),
            DB::raw('SUM(CASE WHEN tipo = "cargo" THEN monto ELSE 0 END) as egresos'),
            DB::raw('SUM(CASE WHEN tipo = "abono" THEN monto ELSE -monto END) as total'),
            DB::raw('COUNT(*) as cantidad')
        )
        ->whereNotNull('clase')
        ->groupBy('clase')
        ->orderBy('total', 'desc');
        
        $this->applyDateFilters($query, $request);
        $this->applyAccountFilter($query, $request);
        
        return $query->get();
    }
    
    private function reportePorCliente(Request $request)
    {
        $query = Movimiento::select(
            'cliente',
            DB::raw('SUM(CASE WHEN tipo = "abono" THEN monto ELSE 0 END) as ingresos'),
            DB::raw('SUM(CASE WHEN tipo = "cargo" THEN monto ELSE 0 END) as egresos'),
            DB::raw('SUM(CASE WHEN tipo = "abono" THEN monto ELSE -monto END) as total'),
            DB::raw('COUNT(*) as cantidad')
        )
        ->whereNotNull('cliente')
        ->where('cliente', '!=', '')
        ->groupBy('cliente')
        ->orderBy('total', 'desc');
        
        $this->applyDateFilters($query, $request);
        $this->applyAccountFilter($query, $request);
        
        return $query->get();
    }
    
    private function reportePorInmueble(Request $request)
    {
        $query = Movimiento::select(
            'inmueble',
            DB::raw('SUM(CASE WHEN tipo = "abono" THEN monto ELSE 0 END) as ingresos'),
            DB::raw('SUM(CASE WHEN tipo = "cargo" THEN monto ELSE 0 END) as egresos'),
            DB::raw('SUM(CASE WHEN tipo = "abono" THEN monto ELSE -monto END) as total'),
            DB::raw('COUNT(*) as cantidad')
        )
        ->whereNotNull('inmueble')
        ->where('inmueble', '!=', '')
        ->groupBy('inmueble')
        ->orderBy('total', 'desc');
        
        $this->applyDateFilters($query, $request);
        $this->applyAccountFilter($query, $request);
        
        return $query->get();
    }
    
    private function reporteWWW(Request $request)
    {
        $query = Movimiento::select(
            DB::raw('CASE WHEN es_www = 1 THEN "WWW" ELSE "No WWW" END as tipo_www'),
            DB::raw('SUM(CASE WHEN tipo = "abono" THEN monto ELSE 0 END) as ingresos'),
            DB::raw('SUM(CASE WHEN tipo = "cargo" THEN monto ELSE 0 END) as egresos'),
            DB::raw('COUNT(*) as cantidad')
        )
        ->groupBy('es_www');
        
        $this->applyDateFilters($query, $request);
        $this->applyAccountFilter($query, $request);
        
        return $query->get();
    }
    
    private function reportePrestamoSocios(Request $request)
    {
        $query = Movimiento::where('es_prestamo_socio', true)
            ->with(['cuentaBancaria', 'tipoMovimiento']);
            
        $this->applyDateFilters($query, $request);
        $this->applyAccountFilter($query, $request);
        
        return $query->orderBy('fecha_movimiento', 'desc')->get();
    }
    
    private function reporteIVADesglosado(Request $request)
    {
        $query = Movimiento::select(
            'concepto',
            'fecha_movimiento',
            'monto',
            'monto_neto',
            'monto_iva',
            'porcentaje_iva',
            'cliente',
            'categoria'
        )
        ->where('tiene_iva', true)
        ->whereNotNull('monto_iva');
        
        $this->applyDateFilters($query, $request);
        $this->applyAccountFilter($query, $request);
        
        return $query->orderBy('fecha_movimiento', 'desc')->get();
    }
    
    private function applyDateFilters($query, Request $request)
    {
        if ($request->filled('fecha_desde')) {
            $query->where('fecha_movimiento', '>=', $request->fecha_desde);
        }
        
        if ($request->filled('fecha_hasta')) {
            $query->where('fecha_movimiento', '<=', $request->fecha_hasta);
        }
    }
    
    private function applyAccountFilter($query, Request $request)
    {
        if ($request->filled('cuenta_id')) {
            $query->where('cuenta_bancaria_id', $request->cuenta_id);
        }
    }
    
    private function getChartData($data, $labelField, $valueField)
    {
        return $data->map(function ($item) use ($labelField, $valueField) {
            return [
                'label' => $item->$labelField ?: 'Sin especificar',
                'value' => floatval($item->$valueField)
            ];
        })->toArray();
    }
}
