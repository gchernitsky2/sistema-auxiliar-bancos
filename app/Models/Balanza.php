<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Balanza extends Model
{
    protected $table = 'balanzas';

    protected $fillable = [
        'periodo_contable_id',
        'cuenta_codigo',
        'cuenta_nombre',
        'tipo_cuenta',
        'saldo_inicial',
        'cargos',
        'abonos',
        'saldo_final',
        'naturaleza',
    ];

    protected $casts = [
        'saldo_inicial' => 'decimal:2',
        'cargos' => 'decimal:2',
        'abonos' => 'decimal:2',
        'saldo_final' => 'decimal:2',
    ];

    // Relaciones
    public function periodo()
    {
        return $this->belongsTo(PeriodoContable::class, 'periodo_contable_id');
    }

    public function cuenta()
    {
        return $this->belongsTo(CatalogoCuenta::class, 'cuenta_codigo', 'codigo');
    }

    // Scopes
    public function scopePorPeriodo($query, $periodoId)
    {
        return $query->where('periodo_contable_id', $periodoId);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo_cuenta', $tipo);
    }

    public function scopePorNaturaleza($query, $naturaleza)
    {
        return $query->where('naturaleza', $naturaleza);
    }

    // Métodos
    public function getMovimientoNetoAttribute()
    {
        return $this->cargos - $this->abonos;
    }

    public function calcularSaldoFinal()
    {
        if ($this->naturaleza === 'deudora') {
            $this->saldo_final = $this->saldo_inicial + $this->cargos - $this->abonos;
        } else {
            $this->saldo_final = $this->saldo_inicial + $this->abonos - $this->cargos;
        }

        $this->save();
    }
}
