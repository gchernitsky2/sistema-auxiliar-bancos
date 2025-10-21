<?php

namespace App\Http\Controllers;

use App\Models\PagoPorRealizar;
use App\Models\CuentaBancaria;
use App\Models\PagoPorRecibir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PagosPorRealizarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PagoPorRealizar::with('cuentaBancaria');

        // Filtros
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('beneficiario')) {
            $query->where('beneficiario', 'like', '%' . $request->beneficiario . '%');
        }

        if ($request->filled('prioridad')) {
            $query->where('prioridad', $request->prioridad);
        }

        if ($request->filled('fecha_desde')) {
            $query->where('fecha_vencimiento', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('fecha_vencimiento', '<=', $request->fecha_hasta);
        }

        // Ordenar por prioridad y fecha
        $pagos = $query->orderBy('prioridad', 'asc')
                      ->orderBy('fecha_vencimiento', 'asc')
                      ->paginate(20);

        // Estadísticas
        $stats = [
            'total_pendiente' => PagoPorRealizar::whereIn('estado', ['pendiente', 'programado'])->sum('monto_pendiente'),
            'total_urgente' => PagoPorRealizar::urgentes()->whereIn('estado', ['pendiente', 'programado'])->sum('monto'),
            'proximos_7_dias' => PagoPorRealizar::porVencer(7)->sum('monto'),
            'count_pendientes' => PagoPorRealizar::pendientes()->count(),
            'count_urgentes' => PagoPorRealizar::urgentes()->whereIn('estado', ['pendiente', 'programado'])->count(),
            'pendientes_autorizacion' => PagoPorRealizar::pendientesAutorizacion()->count(),
        ];

        $cuentasBancarias = CuentaBancaria::where('activa', true)->get();

        return view('pagos-por-realizar.index', compact('pagos', 'stats', 'cuentasBancarias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cuentasBancarias = CuentaBancaria::where('activa', true)->get();
        return view('pagos-por-realizar.create', compact('cuentasBancarias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'concepto' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'monto' => 'required|numeric|min:0.01',
            'fecha_vencimiento' => 'required|date',
            'beneficiario' => 'required|string|max:255',
            'referencia' => 'nullable|string|max:255',
            'cuenta_destino' => 'nullable|string|max:255',
            'cuenta_bancaria_id' => 'nullable|exists:cuentas_bancarias,id',
            'cuenta_origen' => 'nullable|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'clase' => 'nullable|string|max:255',
            'tipo_gasto' => 'nullable|string|max:255',
            'prioridad' => 'nullable|integer|min:1|max:4',
            'es_recurrente' => 'nullable|boolean',
            'frecuencia' => 'nullable|string|in:semanal,quincenal,mensual,bimestral,trimestral,semestral,anual',
            'proxima_fecha' => 'nullable|date',
            'metodo_pago' => 'nullable|string|max:255',
            'requiere_autorizacion' => 'nullable|boolean',
            'notas' => 'nullable|string',
            'instrucciones_pago' => 'nullable|string',
        ]);

        $validated['monto_pendiente'] = $validated['monto'];
        $validated['estado'] = 'pendiente';

        PagoPorRealizar::create($validated);

        return redirect()->route('pagos-por-realizar.index')
                        ->with('success', 'Pago por realizar registrado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(PagoPorRealizar $pagosPorRealizar)
    {
        return view('pagos-por-realizar.show', compact('pagosPorRealizar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PagoPorRealizar $pagosPorRealizar)
    {
        $cuentasBancarias = CuentaBancaria::where('activa', true)->get();
        return view('pagos-por-realizar.edit', compact('pagosPorRealizar', 'cuentasBancarias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PagoPorRealizar $pagosPorRealizar)
    {
        $validated = $request->validate([
            'concepto' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'monto' => 'required|numeric|min:0.01',
            'fecha_vencimiento' => 'required|date',
            'beneficiario' => 'required|string|max:255',
            'referencia' => 'nullable|string|max:255',
            'cuenta_destino' => 'nullable|string|max:255',
            'cuenta_bancaria_id' => 'nullable|exists:cuentas_bancarias,id',
            'cuenta_origen' => 'nullable|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'clase' => 'nullable|string|max:255',
            'tipo_gasto' => 'nullable|string|max:255',
            'prioridad' => 'nullable|integer|min:1|max:4',
            'es_recurrente' => 'nullable|boolean',
            'frecuencia' => 'nullable|string|in:semanal,quincenal,mensual,bimestral,trimestral,semestral,anual',
            'proxima_fecha' => 'nullable|date',
            'metodo_pago' => 'nullable|string|max:255',
            'requiere_autorizacion' => 'nullable|boolean',
            'notas' => 'nullable|string',
            'instrucciones_pago' => 'nullable|string',
        ]);

        // Recalcular monto pendiente si cambió el monto total
        if ($validated['monto'] != $pagosPorRealizar->monto) {
            $diferencia = $validated['monto'] - $pagosPorRealizar->monto;
            $validated['monto_pendiente'] = $pagosPorRealizar->monto_pendiente + $diferencia;
        }

        $pagosPorRealizar->update($validated);

        return redirect()->route('pagos-por-realizar.index')
                        ->with('success', 'Pago por realizar actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PagoPorRealizar $pagosPorRealizar)
    {
        $pagosPorRealizar->delete();

        return redirect()->route('pagos-por-realizar.index')
                        ->with('success', 'Pago por realizar eliminado exitosamente');
    }

    /**
     * Marcar como pagado
     */
    public function marcarPagado(Request $request, PagoPorRealizar $pagosPorRealizar)
    {
        $validated = $request->validate([
            'monto_pagado' => 'required|numeric|min:0.01',
            'movimiento_id' => 'nullable|exists:movimientos,id',
            'fecha_pago' => 'nullable|date',
        ]);

        $pagosPorRealizar->marcarComoPagado(
            $validated['monto_pagado'],
            $validated['movimiento_id'] ?? null
        );

        if (isset($validated['fecha_pago'])) {
            $pagosPorRealizar->fecha_pago = $validated['fecha_pago'];
            $pagosPorRealizar->save();
        }

        return redirect()->route('pagos-por-realizar.index')
                        ->with('success', 'Pago marcado como realizado');
    }

    /**
     * Autorizar pago
     */
    public function autorizar(Request $request, PagoPorRealizar $pagosPorRealizar)
    {
        $autorizadoPor = $request->user()->name ?? 'Sistema';
        $pagosPorRealizar->autorizar($autorizadoPor);

        return redirect()->route('pagos-por-realizar.index')
                        ->with('success', 'Pago autorizado exitosamente');
    }

    /**
     * Análisis IA - Dashboard de decisiones
     */
    public function analisisIA()
    {
        // Obtener datos para análisis
        $pagosPendientes = PagoPorRealizar::whereIn('estado', ['pendiente', 'programado'])
                                         ->orderBy('fecha_vencimiento')
                                         ->get();

        $pagosRecibir = PagoPorRecibir::whereIn('estado', ['pendiente', 'parcial'])
                                      ->orderBy('fecha_esperada')
                                      ->get();

        $cuentas = CuentaBancaria::where('activa', true)
                                 ->get()
                                 ->map(function($cuenta) {
                                     return [
                                         'id' => $cuenta->id,
                                         'banco' => $cuenta->banco->nombre ?? 'N/A',
                                         'numero_cuenta' => $cuenta->numero_cuenta,
                                         'saldo_actual' => $cuenta->saldo_actual,
                                     ];
                                 });

        // Análisis de flujo de efectivo
        $analisis = $this->generarAnalisisFlujoCaja($pagosPendientes, $pagosRecibir, $cuentas);

        // Recomendaciones IA
        $recomendaciones = $this->generarRecomendacionesIA($analisis, $pagosPendientes, $pagosRecibir);

        return view('pagos-por-realizar.analisis-ia', compact('analisis', 'recomendaciones', 'pagosPendientes', 'pagosRecibir', 'cuentas'));
    }

    /**
     * Generar análisis de flujo de caja
     */
    private function generarAnalisisFlujoCaja($pagosPendientes, $pagosRecibir, $cuentas)
    {
        $totalDisponible = $cuentas->sum('saldo_actual');
        $totalPorPagar = $pagosPendientes->sum('monto_pendiente');
        $totalPorRecibir = $pagosRecibir->sum('monto_pendiente');

        // Proyección por semana (próximas 4 semanas)
        $proyeccion = [];
        for ($i = 0; $i < 4; $i++) {
            $fechaInicio = now()->addWeeks($i)->startOfWeek();
            $fechaFin = now()->addWeeks($i)->endOfWeek();

            $pagarSemana = $pagosPendientes->filter(function($pago) use ($fechaInicio, $fechaFin) {
                return $pago->fecha_vencimiento >= $fechaInicio->toDateString() &&
                       $pago->fecha_vencimiento <= $fechaFin->toDateString();
            })->sum('monto_pendiente');

            $recibirSemana = $pagosRecibir->filter(function($pago) use ($fechaInicio, $fechaFin) {
                return $pago->fecha_esperada >= $fechaInicio->toDateString() &&
                       $pago->fecha_esperada <= $fechaFin->toDateString();
            })->sum('monto_pendiente');

            $proyeccion[] = [
                'semana' => 'Semana ' . ($i + 1),
                'fecha_inicio' => $fechaInicio->format('d/m/Y'),
                'fecha_fin' => $fechaFin->format('d/m/Y'),
                'por_pagar' => $pagarSemana,
                'por_recibir' => $recibirSemana,
                'flujo_neto' => $recibirSemana - $pagarSemana,
            ];
        }

        // Capacidad de pago
        $capacidadPago = $totalDisponible + $totalPorRecibir;
        $deficit = max(0, $totalPorPagar - $capacidadPago);
        $superavit = max(0, $capacidadPago - $totalPorPagar);

        return [
            'saldo_actual' => $totalDisponible,
            'total_por_pagar' => $totalPorPagar,
            'total_por_recibir' => $totalPorRecibir,
            'capacidad_pago' => $capacidadPago,
            'deficit' => $deficit,
            'superavit' => $superavit,
            'ratio_liquidez' => $totalPorPagar > 0 ? ($capacidadPago / $totalPorPagar) * 100 : 100,
            'proyeccion_semanal' => $proyeccion,
        ];
    }

    /**
     * Generar recomendaciones con IA
     */
    private function generarRecomendacionesIA($analisis, $pagosPendientes, $pagosRecibir)
    {
        $recomendaciones = [];

        // 1. Análisis de liquidez
        if ($analisis['ratio_liquidez'] < 100) {
            $recomendaciones[] = [
                'tipo' => 'alerta',
                'titulo' => 'Déficit de Liquidez Detectado',
                'mensaje' => 'No tienes suficiente liquidez para cubrir todos los pagos pendientes.',
                'monto' => $analisis['deficit'],
                'prioridad' => 'alta',
                'acciones' => [
                    'Priorizar pagos urgentes y de alta prioridad',
                    'Contactar clientes con pagos vencidos',
                    'Considerar línea de crédito o financiamiento temporal',
                ]
            ];
        } elseif ($analisis['ratio_liquidez'] < 120) {
            $recomendaciones[] = [
                'tipo' => 'advertencia',
                'titulo' => 'Liquidez Ajustada',
                'mensaje' => 'Tu liquidez es suficiente pero ajustada. Se recomienda precaución.',
                'prioridad' => 'media',
                'acciones' => [
                    'Monitorear pagos entrantes diariamente',
                    'Preparar plan de contingencia',
                ]
            ];
        } else {
            $recomendaciones[] = [
                'tipo' => 'exito',
                'titulo' => 'Liquidez Saludable',
                'mensaje' => 'Tienes suficiente liquidez para cubrir todos los pagos pendientes.',
                'monto' => $analisis['superavit'],
                'prioridad' => 'baja',
            ];
        }

        // 2. Pagos urgentes
        $pagosUrgentes = $pagosPendientes->filter(function($pago) {
            return $pago->prioridad == 1 || $pago->diasRestantes() <= 3;
        });

        if ($pagosUrgentes->count() > 0) {
            $recomendaciones[] = [
                'tipo' => 'urgente',
                'titulo' => 'Pagos Urgentes Detectados',
                'mensaje' => 'Tienes ' . $pagosUrgentes->count() . ' pago(s) urgente(s) que requieren atención inmediata.',
                'count' => $pagosUrgentes->count(),
                'monto_total' => $pagosUrgentes->sum('monto_pendiente'),
                'prioridad' => 'alta',
                'pagos' => $pagosUrgentes->take(5)->map(function($pago) {
                    return [
                        'concepto' => $pago->concepto,
                        'beneficiario' => $pago->beneficiario,
                        'monto' => $pago->monto,
                        'vencimiento' => $pago->fecha_vencimiento->format('d/m/Y'),
                        'dias_restantes' => $pago->diasRestantes(),
                    ];
                }),
            ];
        }

        // 3. Optimización de cuentas
        $distribucionOptima = $this->calcularDistribucionOptima($pagosPendientes, $analisis);
        if ($distribucionOptima) {
            $recomendaciones[] = $distribucionOptima;
        }

        // 4. Cobros atrasados
        $cobrosAtrasados = $pagosRecibir->filter(function($pago) {
            return $pago->estaVencido();
        });

        if ($cobrosAtrasados->count() > 0) {
            $recomendaciones[] = [
                'tipo' => 'alerta',
                'titulo' => 'Cobros Atrasados',
                'mensaje' => 'Tienes ' . $cobrosAtrasados->count() . ' cobro(s) atrasado(s) por un total de $' . number_format($cobrosAtrasados->sum('monto_pendiente'), 2),
                'count' => $cobrosAtrasados->count(),
                'monto_total' => $cobrosAtrasados->sum('monto_pendiente'),
                'prioridad' => 'media',
                'acciones' => [
                    'Contactar clientes con pagos vencidos',
                    'Enviar recordatorios de pago',
                    'Revisar condiciones de pago',
                ]
            ];
        }

        // 5. Análisis de tendencias semanales
        $tendencia = $this->analizarTendenciaFlujo($analisis['proyeccion_semanal']);
        if ($tendencia) {
            $recomendaciones[] = $tendencia;
        }

        return $recomendaciones;
    }

    /**
     * Calcular distribución óptima de pagos
     */
    private function calcularDistribucionOptima($pagosPendientes, $analisis)
    {
        $saldoDisponible = $analisis['saldo_actual'];

        // Ordenar pagos por prioridad y fecha
        $pagosOrdenados = $pagosPendientes->sortBy(function($pago) {
            return $pago->prioridad * 1000 + $pago->diasRestantes();
        });

        $pagosPrioritarios = [];
        $saldoRestante = $saldoDisponible;

        foreach ($pagosOrdenados as $pago) {
            if ($saldoRestante >= $pago->monto_pendiente) {
                $pagosPrioritarios[] = $pago;
                $saldoRestante -= $pago->monto_pendiente;
            }
        }

        if (count($pagosPrioritarios) < $pagosPendientes->count()) {
            return [
                'tipo' => 'info',
                'titulo' => 'Distribución Óptima de Pagos',
                'mensaje' => 'Con el saldo actual, puedes cubrir ' . count($pagosPrioritarios) . ' de ' . $pagosPendientes->count() . ' pagos pendientes.',
                'prioridad' => 'media',
                'pagos_cubiertos' => count($pagosPrioritarios),
                'pagos_totales' => $pagosPendientes->count(),
                'saldo_restante' => $saldoRestante,
            ];
        }

        return null;
    }

    /**
     * Analizar tendencia de flujo
     */
    private function analizarTendenciaFlujo($proyeccion)
    {
        $semanasNegativas = collect($proyeccion)->filter(function($semana) {
            return $semana['flujo_neto'] < 0;
        })->count();

        if ($semanasNegativas > 2) {
            return [
                'tipo' => 'advertencia',
                'titulo' => 'Tendencia Negativa en Flujo de Efectivo',
                'mensaje' => 'Se detectan ' . $semanasNegativas . ' semanas con flujo negativo en las próximas 4 semanas.',
                'prioridad' => 'alta',
                'acciones' => [
                    'Acelerar cobros pendientes',
                    'Diferir pagos no urgentes si es posible',
                    'Revisar estrategia de flujo de caja',
                ]
            ];
        }

        return null;
    }

    /**
     * Verificar vencimientos
     */
    public function verificarVencimientos()
    {
        $pagos = PagoPorRealizar::whereIn('estado', ['pendiente', 'programado'])
                               ->where('fecha_vencimiento', '<', now()->toDateString())
                               ->get();

        foreach ($pagos as $pago) {
            $pago->verificarVencimiento();
        }

        return redirect()->route('pagos-por-realizar.index')
                        ->with('success', 'Vencimientos verificados');
    }
}
