<?php

namespace App\Observers;

use App\Models\ConfiguracionLista;
use App\Models\TipoMovimiento;
use Illuminate\Support\Str;

class ConfiguracionListaObserver
{
    /**
     * Handle the ConfiguracionLista "created" event.
     */
    public function created(ConfiguracionLista $configuracionLista): void
    {
        // Solo sincronizar tipos de movimiento
        if ($configuracionLista->tipo === 'tipo_movimiento') {
            $this->syncToTipoMovimiento($configuracionLista);
        }
    }

    /**
     * Handle the ConfiguracionLista "updated" event.
     */
    public function updated(ConfiguracionLista $configuracionLista): void
    {
        // Solo sincronizar tipos de movimiento
        if ($configuracionLista->tipo === 'tipo_movimiento' && $configuracionLista->synced_id) {
            $tipoMovimiento = TipoMovimiento::find($configuracionLista->synced_id);
            if ($tipoMovimiento) {
                $tipoMovimiento->nombre = $configuracionLista->valor;
                $tipoMovimiento->codigo = strtoupper(Str::slug($configuracionLista->valor, '-'));
                $tipoMovimiento->save();
            }
        }
    }

    /**
     * Handle the ConfiguracionLista "deleted" event.
     */
    public function deleted(ConfiguracionLista $configuracionLista): void
    {
        // Solo sincronizar tipos de movimiento
        if ($configuracionLista->tipo === 'tipo_movimiento' && $configuracionLista->synced_id) {
            $tipoMovimiento = TipoMovimiento::find($configuracionLista->synced_id);
            if ($tipoMovimiento) {
                // Usar softDelete si está disponible, sino eliminar permanentemente
                $tipoMovimiento->delete();
            }
        }
    }

    /**
     * Sincronizar ConfiguracionLista a TipoMovimiento
     */
    private function syncToTipoMovimiento(ConfiguracionLista $configuracionLista): void
    {
        // Verificar si ya existe un tipo de movimiento con el mismo nombre
        $existente = TipoMovimiento::where('nombre', $configuracionLista->valor)->first();

        if ($existente) {
            // Si ya existe, solo vincular
            $configuracionLista->synced_id = $existente->id;
            $configuracionLista->saveQuietly(); // Evitar loop infinito
        } else {
            // Crear nuevo tipo de movimiento
            $tipoMovimiento = TipoMovimiento::create([
                'nombre' => $configuracionLista->valor,
                'codigo' => strtoupper(Str::slug($configuracionLista->valor, '-')),
                'tipo' => 'debito', // Default
                'descripcion' => 'Tipo de movimiento creado desde configuración'
            ]);

            // Vincular
            $configuracionLista->synced_id = $tipoMovimiento->id;
            $configuracionLista->saveQuietly(); // Evitar loop infinito
        }
    }
}
