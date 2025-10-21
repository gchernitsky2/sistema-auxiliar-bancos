<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsientoContable extends Model
{
    protected $table = 'asientos_contables';

    protected $fillable = [
        'poliza_detalle_id',
        'cuenta_codigo',
        'fecha',
        'tipo',
        'monto',
        'saldo',
        'concepto',
        'referencia',
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2',
        'saldo' => 'decimal:2',
    ];

    // Relaciones
    public function polizaDetalle()
    {
        return $this->belongsTo(PolizaDetalle::class);
    }

    public function cuenta()
    {
        return $this->belongsTo(CatalogoCuenta::class, 'cuenta_codigo', 'codigo');
    }

    // Scopes
    public function scopePorCuenta($query, $codigoCuenta)
    {
        return $query->where('cuenta_codigo', $codigoCuenta);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorFecha($query, $fechaInicio, $fechaFin = null)
    {
        if ($fechaFin) {
            return $query->whereBetween('fecha', [$fechaInicio, $fechaFin]);
        }
        return $query->whereDate('fecha', $fechaInicio);
    }

    public function scopeCargos($query)
    {
        return $query->where('tipo', 'cargo');
    }

    public function scopeAbonos($query)
    {
        return $query->where('tipo', 'abono');
    }

    // Métodos
    public function calcularSaldo($saldoAnterior)
    {
        $cuenta = $this->cuenta;

        if ($cuenta->naturaleza === 'deudora') {
            if ($this->tipo === 'cargo') {
                $this->saldo = $saldoAnterior + $this->monto;
            } else {
                $this->saldo = $saldoAnterior - $this->monto;
            }
        } else {
            if ($this->tipo === 'abono') {
                $this->saldo = $saldoAnterior + $this->monto;
            } else {
                $this->saldo = $saldoAnterior - $this->monto;
            }
        }

        $this->save();
    }
}
