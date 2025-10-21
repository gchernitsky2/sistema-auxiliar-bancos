<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CfdiComplementoPago extends Model
{
    protected $table = 'cfdi_complementos_pago';

    protected $fillable = [
        'cfdi_id',
        'uuid_relacionado',
        'importe_pagado',
        'num_parcialidad',
        'importe_saldo_anterior',
        'importe_saldo_insoluto',
    ];

    protected $casts = [
        'importe_pagado' => 'decimal:2',
        'num_parcialidad' => 'integer',
        'importe_saldo_anterior' => 'decimal:2',
        'importe_saldo_insoluto' => 'decimal:2',
    ];

    // Relaciones
    public function cfdi()
    {
        return $this->belongsTo(CfdiFactura::class, 'cfdi_id');
    }

    // Scopes
    public function scopePorUuidRelacionado($query, $uuid)
    {
        return $query->where('uuid_relacionado', $uuid);
    }

    public function scopePorParcialidad($query, $numParcialidad)
    {
        return $query->where('num_parcialidad', $numParcialidad);
    }
}
