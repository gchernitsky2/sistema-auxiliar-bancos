<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HonorarioPagoDetalle extends Model
{
    protected $table = 'honorarios_pagos_detalle';

    protected $fillable = [
        'honorario_pago_id',
        'movimiento_pago_id',
        'fecha_pago',
        'monto',
        'metodo_pago',
        'referencia',
        'notas'
    ];

    protected $casts = [
        'fecha_pago' => 'date',
        'monto' => 'decimal:2'
    ];

    /**
     * Relación con el honorario
     */
    public function honorarioPago()
    {
        return $this->belongsTo(HonorarioPago::class, 'honorario_pago_id');
    }

    /**
     * Relación con el movimiento de pago (si existe)
     */
    public function movimientoPago()
    {
        return $this->belongsTo(Movimiento::class, 'movimiento_pago_id');
    }

    /**
     * Boot method para actualizar saldo automáticamente
     */
    protected static function boot()
    {
        parent::boot();

        static::created(function ($pagoDetalle) {
            $pagoDetalle->honorarioPago->actualizarSaldo();
        });

        static::updated(function ($pagoDetalle) {
            $pagoDetalle->honorarioPago->actualizarSaldo();
        });

        static::deleted(function ($pagoDetalle) {
            $pagoDetalle->honorarioPago->actualizarSaldo();
        });
    }
}
