<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PagoPorRecibir extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pagos_por_recibir';

    protected $fillable = [
        'concepto',
        'descripcion',
        'monto',
        'fecha_esperada',
        'fecha_recibida',
        'cliente',
        'propiedad',
        'referencia',
        'cuenta_bancaria_id',
        'cuenta_destino',
        'estado',
        'monto_recibido',
        'monto_pendiente',
        'movimiento_id',
        'categoria',
        'clase',
        'prioridad',
        'notas',
        'instrucciones_deposito'
    ];

    protected $casts = [
        'fecha_esperada' => 'date',
        'fecha_recibida' => 'date',
        'monto' => 'decimal:2',
        'monto_recibido' => 'decimal:2',
        'monto_pendiente' => 'decimal:2',
    ];

    /**
     * Relación con cuenta bancaria
     */
    public function cuentaBancaria()
    {
        return $this->belongsTo(CuentaBancaria::class);
    }

    /**
     * Relación con movimiento bancario
     */
    public function movimiento()
    {
        return $this->belongsTo(Movimiento::class);
    }

    /**
     * Scopes
     */
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeVencidos($query)
    {
        return $query->where('estado', 'vencido')
                     ->orWhere(function($q) {
                         $q->where('estado', 'pendiente')
                           ->where('fecha_esperada', '<', now()->toDateString());
                     });
    }

    public function scopeRecibidos($query)
    {
        return $query->where('estado', 'recibido');
    }

    public function scopePorVencer($query, $dias = 7)
    {
        return $query->where('estado', 'pendiente')
                     ->whereBetween('fecha_esperada', [
                         now()->toDateString(),
                         now()->addDays($dias)->toDateString()
                     ]);
    }

    /**
     * Métodos de ayuda
     */
    public function marcarComoRecibido($montoRecibido, $movimientoId = null)
    {
        $this->monto_recibido += $montoRecibido;
        $this->monto_pendiente = $this->monto - $this->monto_recibido;

        if ($this->monto_pendiente <= 0) {
            $this->estado = 'recibido';
            $this->fecha_recibida = now();
        } else {
            $this->estado = 'parcial';
        }

        if ($movimientoId) {
            $this->movimiento_id = $movimientoId;
        }

        $this->save();
        return $this;
    }

    public function verificarVencimiento()
    {
        if ($this->estado == 'pendiente' && $this->fecha_esperada < now()->toDateString()) {
            $this->estado = 'vencido';
            $this->save();
        }
        return $this;
    }

    public function diasRestantes()
    {
        return now()->diffInDays($this->fecha_esperada, false);
    }

    public function estaVencido()
    {
        return $this->estado == 'vencido' || ($this->estado == 'pendiente' && $this->fecha_esperada < now()->toDateString());
    }
}
