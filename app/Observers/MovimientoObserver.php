<?php

namespace App\Observers;

use App\Models\Movimiento;
use App\Models\HonorarioPago;
use App\Models\ConfiguracionLista;
use Illuminate\Support\Facades\Log;

class MovimientoObserver
{
    /**
     * Handle the Movimiento "created" event.
     */
    public function created(Movimiento $movimiento): void
    {
        // Generar honorario automáticamente si es una renta
        if ($movimiento->es_renta && $movimiento->tipo === 'ingreso') {
            try {
                // Verificar si ya existe un honorario para este movimiento
                $existe = HonorarioPago::where('movimiento_renta_id', $movimiento->id)->first();

                if (!$existe) {
                    // Buscar porcentaje personalizado para el cliente
                    $porcentaje = 10.00; // Porcentaje por defecto

                    if ($movimiento->cliente) {
                        $config = ConfiguracionLista::where('tipo', 'beneficiario')
                            ->where('valor', $movimiento->cliente)
                            ->whereNotNull('porcentaje_honorario')
                            ->first();

                        if ($config && $config->porcentaje_honorario > 0) {
                            $porcentaje = $config->porcentaje_honorario;
                            Log::info("Usando porcentaje personalizado para {$movimiento->cliente}: {$porcentaje}%");
                        }
                    }

                    $montoBase = $movimiento->monto ?? 0;
                    $montoHonorario = HonorarioPago::calcularHonorario($montoBase, $porcentaje);

                    HonorarioPago::create([
                        'movimiento_renta_id' => $movimiento->id,
                        'cliente' => $movimiento->cliente ?? '',
                        'inmueble' => $movimiento->inmueble ?? '',
                        'mes' => $movimiento->mes_renta ?? now()->month,
                        'anio' => $movimiento->ano_renta ?? now()->year,
                        'monto_renta_base' => $montoBase,
                        'porcentaje_honorario' => $porcentaje,
                        'monto_honorario' => $montoHonorario,
                        'monto_pagado' => 0,
                        'saldo_pendiente' => $montoHonorario,
                        'estado' => 'pendiente',
                        'fecha_generacion' => now()
                    ]);

                    Log::info("Honorario generado automáticamente para movimiento ID: {$movimiento->id}");
                }
            } catch (\Exception $e) {
                Log::error("Error al generar honorario automático: " . $e->getMessage());
            }
        }
    }

    /**
     * Handle the Movimiento "updated" event.
     */
    public function updated(Movimiento $movimiento): void
    {
        //
    }

    /**
     * Handle the Movimiento "deleted" event.
     */
    public function deleted(Movimiento $movimiento): void
    {
        //
    }

    /**
     * Handle the Movimiento "restored" event.
     */
    public function restored(Movimiento $movimiento): void
    {
        //
    }

    /**
     * Handle the Movimiento "force deleted" event.
     */
    public function forceDeleted(Movimiento $movimiento): void
    {
        //
    }
}
