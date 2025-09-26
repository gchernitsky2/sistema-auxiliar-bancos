<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Conciliacion extends Model
{
    protected $table = 'conciliaciones';
    
    protected $fillable = [
        'cuenta_bancaria_id',
        'fecha_inicio',
        'fecha_fin',
        'saldo_inicial',
        'saldo_final',
        'saldo_segun_banco',
        'diferencia',
        'estado',
        'user_id',
        'observaciones',
        'fecha_cierre'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'fecha_cierre' => 'datetime',
        'saldo_inicial' => 'decimal:2',
        'saldo_final' => 'decimal:2',
        'saldo_segun_banco' => 'decimal:2',
        'diferencia' => 'decimal:2'
    ];

    public function cuentaBancaria()
    {
        return $this->belongsTo(CuentaBancaria::class);
    }

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function calcularDiferencia()
    {
        $this->diferencia = $this->saldo_final - $this->saldo_segun_banco;
        $this->save();
    }

    public function cerrar()
    {
        $this->estado = 'cerrada';
        $this->fecha_cierre = now();
        $this->save();
    }
}
