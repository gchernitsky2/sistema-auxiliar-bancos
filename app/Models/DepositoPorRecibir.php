<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DepositoPorRecibir extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'depositos_por_recibir';

    protected $fillable = [
        'concepto',
        'monto',
        'monto_recibido',
        'fecha_esperada',
        'fecha_recibido',
        'fecha_registro',
        'cliente',
        'tipo',
        'estado',
        'notas',
        'notas_recepcion'
    ];

    protected $casts = [
        'fecha_esperada' => 'date',
        'fecha_recibido' => 'date',
        'fecha_registro' => 'datetime',
        'monto' => 'decimal:2',
        'monto_recibido' => 'decimal:2'
    ];

    /**
     * Scope para depósitos pendientes
     */
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    /**
     * Scope para depósitos recibidos
     */
    public function scopeRecibidos($query)
    {
        return $query->where('estado', 'recibido');
    }

    /**
     * Scope para depósitos vencidos
     */
    public function scopeVencidos($query)
    {
        return $query->where('estado', 'pendiente')
            ->whereDate('fecha_esperada', '<', now());
    }

    /**
     * Obtener el badge de estado
     */
    public function getEstadoBadgeAttribute()
    {
        return match($this->estado) {
            'pendiente' => '<span class="badge badge-warning">Pendiente</span>',
            'recibido' => '<span class="badge badge-success">Recibido</span>',
            'cancelado' => '<span class="badge badge-danger">Cancelado</span>',
            default => '<span class="badge badge-secondary">Desconocido</span>'
        };
    }

    /**
     * Obtener el badge de tipo
     */
    public function getTipoBadgeAttribute()
    {
        return match($this->tipo) {
            'deposito' => '<span class="badge badge-info">Depósito</span>',
            'efectivo' => '<span class="badge badge-success">Efectivo</span>',
            'transferencia' => '<span class="badge badge-primary">Transferencia</span>',
            'cheque' => '<span class="badge badge-warning">Cheque</span>',
            default => '<span class="badge badge-secondary">Otro</span>'
        };
    }

    /**
     * Verificar si está vencido
     */
    public function getIsVencidoAttribute()
    {
        return $this->estado === 'pendiente' &&
               $this->fecha_esperada &&
               $this->fecha_esperada->isPast();
    }

    /**
     * Obtener diferencia de monto
     */
    public function getDiferenciaMontoAttribute()
    {
        if (!$this->monto_recibido) {
            return 0;
        }
        return $this->monto_recibido - $this->monto;
    }
}
