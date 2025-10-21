<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PolizaDetalle extends Model
{
    protected $table = 'polizas_detalles';

    protected $fillable = [
        'poliza_contable_id',
        'cuenta_codigo',
        'cuenta_nombre',
        'concepto',
        'debe',
        'haber',
        'referencia',
        'movimiento_id',
        'orden',
    ];

    protected $casts = [
        'debe' => 'decimal:2',
        'haber' => 'decimal:2',
        'orden' => 'integer',
    ];

    // Relaciones
    public function polizaContable()
    {
        return $this->belongsTo(PolizaContable::class);
    }

    public function cuenta()
    {
        return $this->belongsTo(CatalogoCuenta::class, 'cuenta_codigo', 'codigo');
    }

    public function movimiento()
    {
        return $this->belongsTo(Movimiento::class);
    }

    public function asientos()
    {
        return $this->hasMany(AsientoContable::class, 'poliza_detalle_id');
    }

    // Scopes
    public function scopePorPoliza($query, $polizaId)
    {
        return $query->where('poliza_contable_id', $polizaId);
    }

    public function scopePorCuenta($query, $codigoCuenta)
    {
        return $query->where('cuenta_codigo', $codigoCuenta);
    }

    // Métodos
    public function getMontoDiferenciaAttribute()
    {
        return abs($this->debe - $this->haber);
    }
}
