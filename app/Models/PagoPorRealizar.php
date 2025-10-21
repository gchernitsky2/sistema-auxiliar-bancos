<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PagoPorRealizar extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pagos_por_realizar';

    protected $fillable = [
        'concepto',
        'descripcion',
        'monto',
        'fecha_vencimiento',
        'fecha_pago',
        'beneficiario',
        'referencia',
        'cuenta_destino',
        'cuenta_bancaria_id',
        'cuenta_origen',
        'estado',
        'monto_pagado',
        'monto_pendiente',
        'movimiento_id',
        'categoria',
        'clase',
        'tipo_gasto',
        'prioridad',
        'es_recurrente',
        'frecuencia',
        'proxima_fecha',
        'metodo_pago',
        'requiere_autorizacion',
        'autorizado',
        'autorizado_por',
        'fecha_autorizacion',
        'notas',
        'instrucciones_pago',
        'documento_url'
    ];

    protected $casts = [
        'fecha_vencimiento' => 'date',
        'fecha_pago' => 'date',
        'proxima_fecha' => 'date',
        'fecha_autorizacion' => 'datetime',
        'monto' => 'decimal:2',
        'monto_pagado' => 'decimal:2',
        'monto_pendiente' => 'decimal:2',
        'es_recurrente' => 'boolean',
        'requiere_autorizacion' => 'boolean',
        'autorizado' => 'boolean',
    ];

    /**
     * Relaciones
     */
    public function cuentaBancaria()
    {
        return $this->belongsTo(CuentaBancaria::class);
    }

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

    public function scopeProgramados($query)
    {
        return $query->where('estado', 'programado');
    }

    public function scopeVencidos($query)
    {
        return $query->where('estado', 'vencido')
                     ->orWhere(function($q) {
                         $q->where('estado', 'pendiente')
                           ->where('fecha_vencimiento', '<', now()->toDateString());
                     });
    }

    public function scopePagados($query)
    {
        return $query->where('estado', 'pagado');
    }

    public function scopePorVencer($query, $dias = 7)
    {
        return $query->whereIn('estado', ['pendiente', 'programado'])
                     ->whereBetween('fecha_vencimiento', [
                         now()->toDateString(),
                         now()->addDays($dias)->toDateString()
                     ]);
    }

    public function scopeUrgentes($query)
    {
        return $query->where('prioridad', 1);
    }

    public function scopeRecurrentes($query)
    {
        return $query->where('es_recurrente', true);
    }

    public function scopePendientesAutorizacion($query)
    {
        return $query->where('requiere_autorizacion', true)
                     ->where('autorizado', false)
                     ->where('estado', '!=', 'cancelado');
    }

    /**
     * Métodos de ayuda
     */
    public function marcarComoPagado($montoPagado, $movimientoId = null)
    {
        $this->monto_pagado += $montoPagado;
        $this->monto_pendiente = $this->monto - $this->monto_pagado;

        if ($this->monto_pendiente <= 0) {
            $this->estado = 'pagado';
            $this->fecha_pago = now();
        }

        if ($movimientoId) {
            $this->movimiento_id = $movimientoId;
        }

        $this->save();

        // Si es recurrente, crear el siguiente pago
        if ($this->es_recurrente && $this->proxima_fecha) {
            $this->crearProximoPago();
        }

        return $this;
    }

    public function autorizar($autorizadoPor)
    {
        $this->autorizado = true;
        $this->autorizado_por = $autorizadoPor;
        $this->fecha_autorizacion = now();
        $this->save();
        return $this;
    }

    public function verificarVencimiento()
    {
        if (in_array($this->estado, ['pendiente', 'programado']) && $this->fecha_vencimiento < now()->toDateString()) {
            $this->estado = 'vencido';
            $this->save();
        }
        return $this;
    }

    public function diasRestantes()
    {
        return now()->diffInDays($this->fecha_vencimiento, false);
    }

    public function estaVencido()
    {
        return $this->estado == 'vencido' || (in_array($this->estado, ['pendiente', 'programado']) && $this->fecha_vencimiento < now()->toDateString());
    }

    protected function crearProximoPago()
    {
        $proximaFecha = $this->calcularProximaFecha();

        if ($proximaFecha) {
            self::create([
                'concepto' => $this->concepto,
                'descripcion' => $this->descripcion,
                'monto' => $this->monto,
                'fecha_vencimiento' => $proximaFecha,
                'beneficiario' => $this->beneficiario,
                'referencia' => $this->referencia,
                'cuenta_destino' => $this->cuenta_destino,
                'cuenta_bancaria_id' => $this->cuenta_bancaria_id,
                'cuenta_origen' => $this->cuenta_origen,
                'categoria' => $this->categoria,
                'clase' => $this->clase,
                'tipo_gasto' => $this->tipo_gasto,
                'prioridad' => $this->prioridad,
                'es_recurrente' => $this->es_recurrente,
                'frecuencia' => $this->frecuencia,
                'proxima_fecha' => $this->calcularProximaFecha($proximaFecha),
                'metodo_pago' => $this->metodo_pago,
                'requiere_autorizacion' => $this->requiere_autorizacion,
                'notas' => $this->notas,
                'instrucciones_pago' => $this->instrucciones_pago,
                'monto_pendiente' => $this->monto,
            ]);
        }
    }

    protected function calcularProximaFecha($fechaBase = null)
    {
        $fecha = $fechaBase ? \Carbon\Carbon::parse($fechaBase) : \Carbon\Carbon::parse($this->proxima_fecha);

        switch ($this->frecuencia) {
            case 'semanal':
                return $fecha->addWeek()->toDateString();
            case 'quincenal':
                return $fecha->addWeeks(2)->toDateString();
            case 'mensual':
                return $fecha->addMonth()->toDateString();
            case 'bimestral':
                return $fecha->addMonths(2)->toDateString();
            case 'trimestral':
                return $fecha->addMonths(3)->toDateString();
            case 'semestral':
                return $fecha->addMonths(6)->toDateString();
            case 'anual':
                return $fecha->addYear()->toDateString();
            default:
                return null;
        }
    }
}
