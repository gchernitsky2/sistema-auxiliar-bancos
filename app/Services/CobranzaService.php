<?php

namespace App\Services;

use App\Models\ClienteScore;
use App\Models\EstrategiaCobranza;
use App\Models\AccionCobranza;
use App\Models\PlanPago;
use App\Models\ParcialidadPago;
use App\Models\RelacionPagoRenta;
use App\Models\Movimiento;
use Carbon\Carbon;

class CobranzaService
{
    /**
     * Calcular score de credito de un cliente
     */
    public function calcularScore($clienteNombre)
    {
        // Obtener historial de pagos
        $pagos = Movimiento::where('cliente', $clienteNombre)
                          ->where('es_renta', true)
                          ->orderBy('fecha_movimiento')
                          ->get();

        $pagosTiempo = 0;
        $pagosTarde = 0;
        $pagosMuyTarde = 0;
        $montoTotal = 0;

        foreach ($pagos as $pago) {
            $montoTotal += $pago->monto;
            $diasRetraso = $this->calcularDiasRetraso($pago);

            if ($diasRetraso <= 2) {
                $pagosTiempo++;
            } elseif ($diasRetraso <= 10) {
                $pagosTarde++;
            } else {
                $pagosMuyTarde++;
            }
        }

        // Calcular score (0-100)
        $score = 100;
        $score -= ($pagosTarde * 5);
        $score -= ($pagosMuyTarde * 15);
        $score = max(0, min(100, $score));

        // Determinar categoria
        if ($score >= 90) {
            $categoria = 'excelente';
        } elseif ($score >= 70) {
            $categoria = 'bueno';
        } elseif ($score >= 50) {
            $categoria = 'regular';
        } elseif ($score >= 30) {
            $categoria = 'malo';
        } else {
            $categoria = 'critico';
        }

        // Obtener adeudo actual
        $adeudoActual = RelacionPagoRenta::where('cliente', $clienteNombre)
                                        ->where('estado', '!=', 'pagado')
                                        ->sum('saldo_pendiente');

        // Guardar o actualizar score
        $clienteScore = ClienteScore::updateOrCreate(
            ['cliente_nombre' => $clienteNombre],
            [
                'score' => $score,
                'categoria' => $categoria,
                'pagos_tiempo' => $pagosTiempo,
                'pagos_tarde' => $pagosTarde,
                'pagos_muy_tarde' => $pagosMuyTarde,
                'monto_total_pagado' => $montoTotal,
                'monto_adeudo_actual' => $adeudoActual,
                'ultimo_pago' => $pagos->last()->fecha_movimiento ?? null,
            ]
        );

        return [
            'score' => $score,
            'categoria' => $categoria,
            'adeudo_actual' => $adeudoActual,
        ];
    }

    /**
     * Crear estrategia de cobranza
     */
    public function crearEstrategia($datos)
    {
        return EstrategiaCobranza::create([
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'] ?? null,
            'dias_vencido_min' => $datos['dias_vencido_min'],
            'dias_vencido_max' => $datos['dias_vencido_max'] ?? null,
            'tipo_accion' => $datos['tipo_accion'],
            'canal' => $datos['canal'] ?? null,
            'mensaje_template' => $datos['mensaje_template'] ?? null,
            'automatica' => $datos['automatica'] ?? true,
            'frecuencia_dias' => $datos['frecuencia_dias'] ?? 7,
            'activa' => true,
        ]);
    }

    /**
     * Ejecutar acciones de cobranza automaticas
     */
    public function ejecutarAcciones()
    {
        // Obtener rentas vencidas
        $rentasVencidas = RelacionPagoRenta::where('estado', '!=', 'pagado')
                                          ->where('created_at', '<', now())
                                          ->get();

        $accionesCreadas = 0;

        foreach ($rentasVencidas as $renta) {
            $diasVencido = now()->diffInDays($renta->created_at);

            // Buscar estrategia aplicable
            $estrategia = EstrategiaCobranza::where('activa', true)
                                           ->where('dias_vencido_min', '<=', $diasVencido)
                                           ->where(function($q) use ($diasVencido) {
                                               $q->whereNull('dias_vencido_max')
                                                 ->orWhere('dias_vencido_max', '>=', $diasVencido);
                                           })
                                           ->first();

            if ($estrategia) {
                // Verificar si ya existe accion reciente
                $accionReciente = AccionCobranza::where('cliente_nombre', $renta->cliente)
                                                ->where('renta_id', $renta->id)
                                                ->where('estrategia_id', $estrategia->id)
                                                ->where('created_at', '>=', now()->subDays($estrategia->frecuencia_dias))
                                                ->exists();

                if (!$accionReciente) {
                    AccionCobranza::create([
                        'cliente_nombre' => $renta->cliente,
                        'renta_id' => $renta->id,
                        'estrategia_id' => $estrategia->id,
                        'tipo' => $estrategia->tipo_accion,
                        'estado' => 'pendiente',
                        'detalle' => $estrategia->mensaje_template,
                        'monto_adeudo' => $renta->saldo_pendiente,
                        'dias_vencido' => $diasVencido,
                        'programada_para' => now(),
                    ]);

                    $accionesCreadas++;
                }
            }
        }

        return [
            'acciones_creadas' => $accionesCreadas,
            'rentas_vencidas' => $rentasVencidas->count(),
        ];
    }

    /**
     * Crear plan de pago
     */
    public function crearPlanPago($clienteNombre, $montoTotal, $numeroParcialidades, $fechaInicio)
    {
        $montoParcialidad = $montoTotal / $numeroParcialidades;
        $fechaInicio = Carbon::parse($fechaInicio);
        $fechaFin = $fechaInicio->copy()->addMonths($numeroParcialidades - 1);

        $plan = PlanPago::create([
            'cliente_nombre' => $clienteNombre,
            'monto_total' => $montoTotal,
            'monto_pagado' => 0,
            'monto_pendiente' => $montoTotal,
            'numero_parcialidades' => $numeroParcialidades,
            'monto_parcialidad' => $montoParcialidad,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'estado' => 'activo',
            'autorizado_por' => auth()->id(),
        ]);

        // Crear parcialidades
        for ($i = 1; $i <= $numeroParcialidades; $i++) {
            $fechaVencimiento = $fechaInicio->copy()->addMonths($i - 1);

            ParcialidadPago::create([
                'plan_pago_id' => $plan->id,
                'numero_parcialidad' => $i,
                'monto' => $montoParcialidad,
                'fecha_vencimiento' => $fechaVencimiento,
                'estado' => 'pendiente',
            ]);
        }

        return $plan;
    }

    /**
     * Registrar pago de parcialidad
     */
    public function registrarPagoParcialidad($parcialidadId, $movimientoId)
    {
        $parcialidad = ParcialidadPago::findOrFail($parcialidadId);
        $movimiento = Movimiento::findOrFail($movimientoId);

        $parcialidad->update([
            'fecha_pago' => now(),
            'monto_pagado' => $movimiento->monto,
            'estado' => 'pagado',
            'movimiento_id' => $movimientoId,
        ]);

        // Actualizar plan de pago
        $plan = $parcialidad->planPago;
        $plan->monto_pagado += $movimiento->monto;
        $plan->monto_pendiente -= $movimiento->monto;

        if ($plan->monto_pendiente <= 0) {
            $plan->estado = 'completado';
        }

        $plan->save();

        return $parcialidad;
    }

    /**
     * Calcular dias de retraso
     */
    protected function calcularDiasRetraso($pago)
    {
        // Implementacion simplificada
        // Aqui iria la logica real para calcular retraso basado en fecha esperada
        return 0;
    }
}
