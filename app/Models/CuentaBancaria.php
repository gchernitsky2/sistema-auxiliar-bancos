<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuentaBancaria extends Model
{
    protected $table = 'cuentas_bancarias';
    
    protected $fillable = [
        'banco_id',
        'numero_cuenta',
        'nombre_cuenta',
        'tipo_cuenta',
        'moneda',
        'saldo_inicial',
        'saldo_actual',
        'fecha_apertura',
        'titular',
        'clabe',
        'descripcion',
        'activa',
        'es_principal',
        'es_cuenta_por_defecto'
    ];

    protected $casts = [
        'activa' => 'boolean',
        'es_principal' => 'boolean',
        'es_cuenta_por_defecto' => 'boolean',
        'saldo_inicial' => 'decimal:2',
        'saldo_actual' => 'decimal:2',
        'fecha_apertura' => 'date'
    ];

    public function banco()
    {
        return $this->belongsTo(Banco::class);
    }

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }

    public function conciliaciones()
    {
        return $this->hasMany(Conciliacion::class);
    }

    public function scopeActivas($query)
    {
        return $query->where('activa', true);
    }
    
    public function scopePrincipal($query)
    {
        return $query->where('es_principal', true);
    }

    public function scopePorDefecto($query)
    {
        return $query->where('es_cuenta_por_defecto', true);
    }

    public function actualizarSaldo()
    {
        $totalCargos = $this->movimientos()
            ->where('tipo', 'cargo')
            ->where('estado', '!=', 'cancelado')
            ->sum('monto');
            
        $totalAbonos = $this->movimientos()
            ->where('tipo', 'abono')
            ->where('estado', '!=', 'cancelado')
            ->sum('monto');
            
        $this->saldo_actual = $this->saldo_inicial + $totalAbonos - $totalCargos;
        $this->save();
    }
}
