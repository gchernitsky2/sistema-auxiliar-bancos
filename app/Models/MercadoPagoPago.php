<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MercadoPagoPago extends Model
{
    protected $table = 'mercadopago_pagos';

    protected $fillable = [
        'mp_payment_id',
        'mp_preference_id',
        'mp_external_reference',
        'estado',
        'estado_detalle',
        'monto',
        'moneda',
        'metodo_pago',
        'tipo_pago',
        'cliente_email',
        'cliente_nombre',
        'descripcion',
        'fecha_aprobacion',
        'fecha_creacion',
        'movimiento_id',
        'renta_id',
        'mp_response',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'fecha_aprobacion' => 'datetime',
        'fecha_creacion' => 'datetime',
        'mp_response' => 'array',
    ];

    // Relaciones
    public function movimiento()
    {
        return $this->belongsTo(Movimiento::class);
    }

    public function renta()
    {
        return $this->belongsTo(RelacionPagoRenta::class, 'renta_id');
    }

    // Scopes
    public function scopeAprobados($query)
    {
        return $query->where('estado', 'approved');
    }

    public function scopePendientes($query)
    {
        return $query->where('estado', 'pending');
    }

    public function scopeRechazados($query)
    {
        return $query->where('estado', 'rejected');
    }

    public function scopePorEmail($query, $email)
    {
        return $query->where('cliente_email', $email);
    }

    // Métodos
    public function estaAprobado()
    {
        return $this->estado === 'approved';
    }

    public function estaPendiente()
    {
        return $this->estado === 'pending' || $this->estado === 'in_process';
    }

    public function estaRechazado()
    {
        return $this->estado === 'rejected' || $this->estado === 'cancelled';
    }
}
