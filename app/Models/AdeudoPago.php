<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdeudoPago extends Model
{
    use HasFactory;

    protected $table = 'adeudos_pagos';

    protected $fillable = [
        'adeudo_consolidado_id',
        'movimiento_id',
        'monto',
        'fecha_pago',
        'metodo_pago',
        'referencia',
        'notas'
    ];

    protected $casts = [
        'fecha_pago' => 'date',
        'monto' => 'decimal:2',
    ];

    public function adeudo()
    {
        return $this->belongsTo(AdeudoConsolidado::class, 'adeudo_consolidado_id');
    }

    public function movimiento()
    {
        return $this->belongsTo(Movimiento::class);
    }
}
