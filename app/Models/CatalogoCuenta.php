<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CatalogoCuenta extends Model
{
    use SoftDeletes;

    protected $table = 'catalogo_cuentas';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'tipo',
        'naturaleza',
        'nivel',
        'cuenta_padre',
        'afectable',
        'saldo_inicial',
        'saldo_actual',
        'activa',
        'sat_codigo',
        'notas'
    ];

    protected $casts = [
        'afectable' => 'boolean',
        'activa' => 'boolean',
        'saldo_inicial' => 'decimal:2',
        'saldo_actual' => 'decimal:2',
    ];

    // Relaciones
    public function cuentaPadre()
    {
        return $this->belongsTo(CatalogoCuenta::class, 'cuenta_padre', 'codigo');
    }

    public function cuentasHijas()
    {
        return $this->hasMany(CatalogoCuenta::class, 'cuenta_padre', 'codigo');
    }

    public function polizasDetalles()
    {
        return $this->hasMany(PolizaDetalle::class, 'cuenta_codigo', 'codigo');
    }

    // Scopes
    public function scopeActivas($query)
    {
        return $query->where('activa', true);
    }

    public function scopeAfectables($query)
    {
        return $query->where('afectable', true);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorNivel($query, $nivel)
    {
        return $query->where('nivel', $nivel);
    }

    // Métodos
    public function actualizarSaldo($monto, $tipo)
    {
        if ($tipo === 'cargo' && $this->naturaleza === 'deudora') {
            $this->saldo_actual += $monto;
        } elseif ($tipo === 'abono' && $this->naturaleza === 'acreedora') {
            $this->saldo_actual += $monto;
        } elseif ($tipo === 'abono' && $this->naturaleza === 'deudora') {
            $this->saldo_actual -= $monto;
        } elseif ($tipo === 'cargo' && $this->naturaleza === 'acreedora') {
            $this->saldo_actual -= $monto;
        }

        $this->save();
    }

    public function obtenerCuentasArbol()
    {
        return static::where('nivel', 1)
                     ->with('cuentasHijas.cuentasHijas.cuentasHijas')
                     ->orderBy('codigo')
                     ->get();
    }
}
