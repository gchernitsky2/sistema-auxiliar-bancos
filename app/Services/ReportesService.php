<?php

namespace App\Services;

use App\Models\ReportePersonalizado;
use App\Models\ReporteProgramado;
use App\Models\Movimiento;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportesService
{
    /**
     * Generar reporte personalizado
     */
    public function generarReporte($codigoReporte, $filtros = [])
    {
        $reporte = ReportePersonalizado::where('codigo', $codigoReporte)
                                       ->where('activo', true)
                                       ->firstOrFail();

        // Obtener datos segun configuracion
        $datos = $this->obtenerDatosReporte($reporte, $filtros);

        // Generar segun tipo
        switch ($reporte->tipo) {
            case 'tabla':
                return $this->generarReporteTabla($reporte, $datos);
            case 'grafico':
                return $this->generarReporteGrafico($reporte, $datos);
            case 'dashboard':
                return $this->generarReporteDashboard($reporte, $datos);
            case 'exportable':
                return $this->generarReporteExportable($reporte, $datos, $filtros);
            default:
                return ['error' => 'Tipo de reporte no soportado'];
        }
    }

    /**
     * Obtener datos del reporte
     */
    protected function obtenerDatosReporte($reporte, $filtros)
    {
        $configuracion = $reporte->configuracion;

        // Si hay query base, usarla
        if ($reporte->query_base) {
            $query = DB::raw($reporte->query_base);
            return DB::select($query);
        }

        // Si hay modelo principal, construir query
        if ($reporte->modelo_principal) {
            $modelClass = "App\\Models\\" . $reporte->modelo_principal;
            $query = $modelClass::query();

            // Aplicar relaciones
            if ($reporte->relaciones) {
                $query->with($reporte->relaciones);
            }

            // Aplicar filtros
            foreach ($filtros as $campo => $valor) {
                if ($valor !== null && $valor !== '') {
                    $query->where($campo, $valor);
                }
            }

            // Aplicar agrupaciones
            if (isset($configuracion['group_by'])) {
                $query->groupBy($configuracion['group_by']);
            }

            // Aplicar ordenamiento
            if (isset($configuracion['order_by'])) {
                $query->orderBy($configuracion['order_by']['campo'], $configuracion['order_by']['direccion'] ?? 'asc');
            }

            return $query->get();
        }

        return [];
    }

    /**
     * Generar reporte tipo tabla
     */
    protected function generarReporteTabla($reporte, $datos)
    {
        return [
            'tipo' => 'tabla',
            'nombre' => $reporte->nombre,
            'columnas' => $reporte->configuracion['columnas'],
            'datos' => $datos,
        ];
    }

    /**
     * Generar reporte tipo grafico
     */
    protected function generarReporteGrafico($reporte, $datos)
    {
        $configuracion = $reporte->configuracion;

        return [
            'tipo' => 'grafico',
            'nombre' => $reporte->nombre,
            'tipo_grafico' => $configuracion['tipo_grafico'] ?? 'line',
            'labels' => $datos->pluck($configuracion['label_campo'])->toArray(),
            'datasets' => [
                [
                    'label' => $configuracion['dataset_label'] ?? 'Datos',
                    'data' => $datos->pluck($configuracion['data_campo'])->toArray(),
                ],
            ],
        ];
    }

    /**
     * Generar reporte tipo dashboard
     */
    protected function generarReporteDashboard($reporte, $datos)
    {
        return [
            'tipo' => 'dashboard',
            'nombre' => $reporte->nombre,
            'widgets' => $this->generarWidgets($datos),
        ];
    }

    /**
     * Generar reporte exportable
     */
    protected function generarReporteExportable($reporte, $datos, $filtros)
    {
        $formato = $filtros['formato'] ?? 'pdf';

        switch ($formato) {
            case 'pdf':
                return $this->exportarPDF($reporte, $datos);
            case 'excel':
                return $this->exportarExcel($reporte, $datos);
            case 'csv':
                return $this->exportarCSV($reporte, $datos);
            default:
                return ['error' => 'Formato no soportado'];
        }
    }

    /**
     * Programar reporte
     */
    public function programarReporte($datos)
    {
        // Calcular proxima ejecucion
        $proximaEjecucion = $this->calcularProximaEjecucion(
            $datos['frecuencia'],
            $datos['dia_semana'] ?? null,
            $datos['dia_mes'] ?? null,
            $datos['hora']
        );

        return ReporteProgramado::create([
            'reporte_id' => $datos['reporte_id'],
            'nombre' => $datos['nombre'],
            'frecuencia' => $datos['frecuencia'],
            'dia_semana' => $datos['dia_semana'] ?? null,
            'dia_mes' => $datos['dia_mes'] ?? null,
            'hora' => $datos['hora'],
            'destinatarios' => $datos['destinatarios'],
            'formato' => $datos['formato'] ?? 'pdf',
            'filtros' => $datos['filtros'] ?? null,
            'activo' => true,
            'proxima_ejecucion' => $proximaEjecucion,
        ]);
    }

    /**
     * Exportar a PDF
     */
    public function exportar($reporteId, $formato, $filtros = [])
    {
        $reporte = ReportePersonalizado::findOrFail($reporteId);
        $datos = $this->obtenerDatosReporte($reporte, $filtros);

        switch ($formato) {
            case 'pdf':
                return $this->exportarPDF($reporte, $datos);
            case 'excel':
                return $this->exportarExcel($reporte, $datos);
            case 'csv':
                return $this->exportarCSV($reporte, $datos);
            default:
                return ['error' => 'Formato no soportado'];
        }
    }

    /**
     * Exportar a PDF
     */
    protected function exportarPDF($reporte, $datos)
    {
        $pdf = Pdf::loadView('reportes.pdf', [
            'reporte' => $reporte,
            'datos' => $datos,
        ]);

        $nombreArchivo = "reporte_{$reporte->codigo}_" . now()->format('YmdHis') . ".pdf";

        return [
            'success' => true,
            'pdf' => $pdf,
            'nombre_archivo' => $nombreArchivo,
        ];
    }

    /**
     * Exportar a Excel
     */
    protected function exportarExcel($reporte, $datos)
    {
        // Implementar con PhpSpreadsheet o Laravel Excel
        return [
            'success' => true,
            'tipo' => 'excel',
            'datos' => $datos,
        ];
    }

    /**
     * Exportar a CSV
     */
    protected function exportarCSV($reporte, $datos)
    {
        $csv = [];

        // Headers
        if (isset($reporte->configuracion['columnas'])) {
            $csv[] = array_values($reporte->configuracion['columnas']);
        }

        // Data
        foreach ($datos as $fila) {
            $csv[] = array_values((array) $fila);
        }

        return [
            'success' => true,
            'tipo' => 'csv',
            'data' => $csv,
        ];
    }

    /**
     * Calcular proxima ejecucion
     */
    protected function calcularProximaEjecucion($frecuencia, $diaSemana, $diaMes, $hora)
    {
        $proximaEjecucion = Carbon::now();

        switch ($frecuencia) {
            case 'diario':
                $proximaEjecucion->addDay();
                break;
            case 'semanal':
                $proximaEjecucion->next($diaSemana);
                break;
            case 'quincenal':
                $proximaEjecucion->addDays(15);
                break;
            case 'mensual':
                $proximaEjecucion->day($diaMes);
                if ($proximaEjecucion->isPast()) {
                    $proximaEjecucion->addMonth();
                }
                break;
            case 'trimestral':
                $proximaEjecucion->addMonths(3);
                break;
        }

        // Agregar hora
        list($horas, $minutos) = explode(':', $hora);
        $proximaEjecucion->hour($horas)->minute($minutos)->second(0);

        return $proximaEjecucion;
    }

    /**
     * Generar widgets para dashboard
     */
    protected function generarWidgets($datos)
    {
        // Implementar logica de widgets
        return [];
    }
}
