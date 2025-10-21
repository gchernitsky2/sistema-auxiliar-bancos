<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParcialidadPago extends Model
{
    protected $table = 'parcialidades_pago';

    protected $fillable = [
        'plan_pago_id',
        'numero_parcialidad',
        'monto',
        'fecha_vencimiento',
        'fecha_pago',
        'monto_pagado',
        'estado',
        'movimiento_id',
    ];

    protected $casts = [
        'numero_parcialidad' => 'integer',
        'monto' => 'decimal:2',
        'fecha_vencimiento' => 'date',
        'fecha_pago' => 'date',
        'monto_pagado' => 'decimal:2',
    ];

    // Relaciones
    public function planPago()
    {
        return $this->belongsTo(PlanPago::class, 'plan_pago_id');
    }

    public function movimiento()
    {
        return $this->belongsTo(Movimiento::class);
    }

    // Scopes
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopePagadas($query)
    {
        return $query->where('estado', 'pagado');
    }

    public function scopeVencidas($query)
    {
        return $query->where('estado', 'vencido')
                     ->orWhere(function($q) {
                         $q->where('estado', 'pendiente')
                           ->where('fecha_vencimiento', '<', now());
                     });
    }

    public function scopePorVencer($query, $dias = 7)
    {
        return $query->where('estado', 'pendiente')
                     ->whereBetween('fecha_vencimiento', [now(), now()->addDays($dias)]);
    }

    // Métodos
    public function marcarPagada($monto, $movimientoId = null)
    {
        $this->update([
            'estado' => 'pagado',
            'fecha_pago' => now(),
            'monto_pagado' => $monto,
            'movimiento_id' => $movimientoId,
        ]);

        $this->planPago->actualizarMontos();
    }

    public function verificarVencimiento()
    {
        if ($this->estado === 'pendiente' && $this->fecha_vencimiento < now()) {
            $this->update(['estado' => 'vencido']);
        }
    }

    public function getDiasParaVencerAttribute()
    {
        if ($this->estado !== 'pendiente') {
            return null;
        }

        return now()->diffInDays($this->fecha_vencimiento, false);
    }

    public function estaVencida()
    {
        return $this->estado === 'vencido' ||
               ($this->estado === 'pendiente' && $this->fecha_vencimiento < now());
    }
}
