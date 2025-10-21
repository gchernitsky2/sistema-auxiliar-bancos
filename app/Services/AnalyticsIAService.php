<?php

namespace App\Services;

use App\Models\Movimiento;
use App\Models\RelacionPagoRenta;
use App\Models\PrediccionIA;
use App\Models\MetricaSistema;
use App\Models\AlertaInteligente;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class AnalyticsIAService
{
    protected $apiMLUrl = 'http://localhost:5000'; // API Python

    /**
     * Calcular metricas diarias del sistema
     */
    public function calcularMetricasDiarias()
    {
        $fecha = today();

        $ingresos = Movimiento::whereDate('fecha_movimiento', $fecha)
                              ->where('tipo', 'abono')
                              ->sum('monto');

        $egresos = Movimiento::whereDate('fecha_movimiento', $fecha)
                             ->where('tipo', 'cargo')
                             ->sum('monto');

        $rentasGeneradas = RelacionPagoRenta::whereYear('created_at', $fecha->year)
                                           ->whereMonth('created_at', $fecha->month)
                                           ->count();

        $rentasPagadas = RelacionPagoRenta::whereYear('created_at', $fecha->year)
                                         ->whereMonth('created_at', $fecha->month)
                                         ->where('estado', 'pagado')
                                         ->count();

        $tasaOcupacion = $rentasGeneradas > 0 ? ($rentasPagadas / $rentasGeneradas) * 100 : 0;

        $rentasVencidas = RelacionPagoRenta::where('estado', '!=', 'pagado')
                                          ->where('created_at', '<', now()->subDays(30))
                                          ->count();

        $tasaMorosidad = $rentasGeneradas > 0 ? ($rentasVencidas / $rentasGeneradas) * 100 : 0;

        MetricaSistema::updateOrCreate(
            ['fecha' => $fecha],
            [
                'total_ingresos' => $ingresos,
                'total_egresos' => $egresos,
                'utilidad_neta' => $ingresos - $egresos,
                'tasa_ocupacion' => $tasaOcupacion,
                'tasa_morosidad' => $tasaMorosidad,
                'clientes_activos' => DB::table('relacion_pago_rentas')->distinct('cliente')->count('cliente'),
                'propiedades_rentadas' => $rentasGeneradas,
                'renta_promedio' => RelacionPagoRenta::avg('renta_total') ?? 0,
            ]
        );
    }

    /**
     * Predecir morosidad de un cliente
     */
    public function predecirMorosidad($clienteNombre)
    {
        // Obtener historial del cliente
        $historial = Movimiento::where('cliente', $clienteNombre)
                               ->where('es_renta', true)
                               ->orderBy('fecha_movimiento')
                               ->get();

        if ($historial->count() < 3) {
            return ['confianza' => 0, 'riesgo' => 'insuficiente_datos'];
        }

        // Calcular caracteristicas
        $pagosTarde = 0;
        $totalPagos = $historial->count();

        foreach ($historial as $pago) {
            $diasRetraso = $this->calcularDiasRetraso($pago);
            if ($diasRetraso > 5) $pagosTarde++;
        }

        $tasaRetraso = ($pagosTarde / $totalPagos) * 100;

        // Prediccion simple (se puede mejorar con ML real)
        if ($tasaRetraso > 50) {
            $riesgo = 'alto';
            $probabilidad = 75;
        } elseif ($tasaRetraso > 25) {
            $riesgo = 'medio';
            $probabilidad = 40;
        } else {
            $riesgo = 'bajo';
            $probabilidad = 10;
        }

        // Guardar prediccion
        PrediccionIA::create([
            'tipo' => 'morosidad',
            'entidad_tipo' => 'cliente',
            'entidad_id' => null,
            'periodo_prediccion' => now()->addMonth(),
            'valor_predicho' => $probabilidad,
            'confianza' => 85,
            'factores' => [
                'tasa_retraso' => $tasaRetraso,
                'pagos_tarde' => $pagosTarde,
                'total_pagos' => $totalPagos,
            ],
            'calculado_en' => now(),
        ]);

        return [
            'riesgo' => $riesgo,
            'probabilidad' => $probabilidad,
            'confianza' => 85,
            'factores' => [
                'tasa_retraso' => round($tasaRetraso, 2),
                'pagos_tarde' => $pagosTarde,
            ],
        ];
    }

    /**
     * Predecir ingresos futuros
     */
    public function predecirIngresos($meses = 3)
    {
        // Obtener historico de ingresos
        $historico = MetricaSistema::orderBy('fecha', 'desc')
                                   ->take(12)
                                   ->get()
                                   ->reverse();

        if ($historico->count() < 6) {
            return ['error' => 'Datos insuficientes'];
        }

        $ingresos = $historico->pluck('total_ingresos')->toArray();

        // Calcular tendencia (regresion lineal simple)
        $predicciones = [];
        $promedio = array_sum($ingresos) / count($ingresos);
        $tendencia = $this->calcularTendencia($ingresos);

        for ($i = 1; $i <= $meses; $i++) {
            $prediccion = $promedio + ($tendencia * $i);
            $predicciones[] = [
                'mes' => now()->addMonths($i)->format('M Y'),
                'prediccion' => round($prediccion, 2),
                'confianza' => 70 - ($i * 5), // Menos confianza a futuro
            ];

            PrediccionIA::create([
                'tipo' => 'ingreso',
                'entidad_tipo' => 'general',
                'periodo_prediccion' => now()->addMonths($i),
                'valor_predicho' => $prediccion,
                'confianza' => 70 - ($i * 5),
                'calculado_en' => now(),
            ]);
        }

        return $predicciones;
    }

    /**
     * Detectar anomalias en movimientos
     */
    public function detectarAnomalias()
    {
        $ultimasSemanas = Movimiento::where('fecha_movimiento', '>=', now()->subWeeks(4))
                                    ->selectRaw('DATE(fecha_movimiento) as fecha, SUM(monto) as total')
                                    ->groupBy('fecha')
                                    ->get();

        $promedios = $ultimasSemanas->pluck('total')->toArray();
        $promedio = array_sum($promedios) / count($promedios);
        $desviacion = $this->calcularDesviacionEstandar($promedios);

        $alertas = [];

        foreach ($ultimasSemanas as $dia) {
            // Detectar si esta fuera de 2 desviaciones estandar
            if (abs($dia->total - $promedio) > (2 * $desviacion)) {
                $alerta = AlertaInteligente::create([
                    'tipo' => 'anomalia',
                    'severidad' => abs($dia->total - $promedio) > (3 * $desviacion) ? 'alta' : 'media',
                    'titulo' => 'Movimiento Anomalo Detectado',
                    'descripcion' => "El dia {$dia->fecha} hubo movimientos por $" . number_format($dia->total, 2) . " que esta fuera del rango normal.",
                    'datos' => [
                        'fecha' => $dia->fecha,
                        'monto' => $dia->total,
                        'promedio' => $promedio,
                        'desviacion' => $desviacion,
                    ],
                    'accion_recomendada' => 'Revisar movimientos del dia',
                ]);

                $alertas[] = $alerta;
            }
        }

        return $alertas;
    }

    /**
     * Generar recomendaciones inteligentes
     */
    public function generarRecomendaciones()
    {
        $recomendaciones = [];

        // Analizar morosidad
        $tasaMorosidad = MetricaSistema::latest()->first()->tasa_morosidad ?? 0;

        if ($tasaMorosidad > 15) {
            $recomendaciones[] = [
                'tipo' => 'cobranza',
                'prioridad' => 'alta',
                'titulo' => 'Alta Tasa de Morosidad',
                'descripcion' => "La tasa de morosidad es del {$tasaMorosidad}%. Se recomienda intensificar la cobranza.",
                'acciones' => [
                    'Enviar recordatorios automaticos',
                    'Contactar a clientes morosos',
                    'Revisar politica de cobranza',
                ],
            ];
        }

        // Analizar rentabilidad
        $utilidadNeta = MetricaSistema::latest()->first()->utilidad_neta ?? 0;

        if ($utilidadNeta < 0) {
            $recomendaciones[] = [
                'tipo' => 'financiero',
                'prioridad' => 'critica',
                'titulo' => 'Utilidad Negativa',
                'descripcion' => 'Los gastos superan los ingresos. Accion inmediata requerida.',
                'acciones' => [
                    'Revisar gastos operativos',
                    'Aumentar rentas (si es viable)',
                    'Reducir costos innecesarios',
                ],
            ];
        }

        return $recomendaciones;
    }

    /**
     * Calcular dias de retraso de un pago
     */
    protected function calcularDiasRetraso($pago)
    {
        // Logica para calcular dias de retraso
        return 0; // Simplificado
    }

    /**
     * Calcular tendencia lineal
     */
    protected function calcularTendencia($datos)
    {
        $n = count($datos);
        $sumX = array_sum(range(0, $n - 1));
        $sumY = array_sum($datos);
        $sumXY = 0;
        $sumX2 = 0;

        foreach ($datos as $i => $valor) {
            $sumXY += $i * $valor;
            $sumX2 += $i * $i;
        }

        return ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - $sumX * $sumX);
    }

    /**
     * Calcular desviacion estandar
     */
    protected function calcularDesviacionEstandar($datos)
    {
        $promedio = array_sum($datos) / count($datos);
        $varianza = array_sum(array_map(function($x) use ($promedio) {
            return pow($x - $promedio, 2);
        }, $datos)) / count($datos);

        return sqrt($varianza);
    }
}
