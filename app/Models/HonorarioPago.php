<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HonorarioPago extends Model
{
    protected $table = 'honorarios_pagos';

    protected $fillable = [
        'movimiento_renta_id',
        'cliente',
        'inmueble',
        'mes',
        'anio',
        'monto_renta_base',
        'porcentaje_honorario',
        'monto_honorario',
        'monto_pagado',
        'saldo_pendiente',
        'estado',
        'fecha_generacion',
        'fecha_ultimo_pago',
        'notas'
    ];

    protected $casts = [
        'mes' => 'integer',
        'anio' => 'integer',
        'monto_renta_base' => 'decimal:2',
        'porcentaje_honorario' => 'decimal:2',
        'monto_honorario' => 'decimal:2',
        'monto_pagado' => 'decimal:2',
        'saldo_pendiente' => 'decimal:2',
        'fecha_generacion' => 'datetime',
        'fecha_ultimo_pago' => 'datetime'
    ];

    /**
     * Relación con el movimiento de renta
     */
    public function movimientoRenta()
    {
        return $this->belongsTo(Movimiento::class, 'movimiento_renta_id');
    }

    /**
     * Relación con los pagos detallados
     */
    public function pagosDetalle()
    {
        return $this->hasMany(HonorarioPagoDetalle::class, 'honorario_pago_id');
    }

    /**
     * Scope para honorarios pendientes
     */
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    /**
     * Scope para honorarios pagados
     */
    public function scopePagados($query)
    {
        return $query->where('estado', 'pagado_completo');
    }

    /**
     * Calcular honorario basado en porcentaje
     */
    public static function calcularHonorario($montoRenta, $porcentaje = 10.00)
    {
        return round($montoRenta * ($porcentaje / 100), 2);
    }

    /**
     * Actualizar saldo después de un pago
     */
    public function actualizarSaldo()
    {
        $this->monto_pagado = $this->pagosDetalle()->sum('monto');
        $this->saldo_pendiente = $this->monto_honorario - $this->monto_pagado;

        // Actualizar estado
        if ($this->saldo_pendiente <= 0) {
            $this->estado = 'pagado_completo';
        } else if ($this->monto_pagado > 0) {
            $this->estado = 'pagado_parcial';
        } else {
            $this->estado = 'pendiente';
        }

        // Actualizar fecha último pago
        $ultimoPago = $this->pagosDetalle()->latest('fecha_pago')->first();
        if ($ultimoPago) {
            $this->fecha_ultimo_pago = $ultimoPago->fecha_pago;
        }

        $this->save();
    }
}
