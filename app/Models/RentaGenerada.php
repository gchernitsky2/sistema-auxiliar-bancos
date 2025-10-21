<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class RentaGenerada extends Model
{
    use SoftDeletes;

    protected $table = 'rentas_generadas';

    protected $fillable = [
        'configuracion_renta_id',
        'periodo',
        'cliente',
        'inmueble',
        'interior',
        'importe_neto',
        'iva',
        'total',
        'fecha_generacion',
        'estado',
        'fecha_pago',
        'monto_pagado',
        'notas'
    ];

    protected $casts = [
        'periodo' => 'date',
        'importe_neto' => 'decimal:2',
        'iva' => 'decimal:2',
        'total' => 'decimal:2',
        'fecha_generacion' => 'datetime',
        'fecha_pago' => 'datetime',
        'monto_pagado' => 'decimal:2'
    ];

    // Relaciones
    public function configuracion()
    {
        return $this->belongsTo(RentaConfiguracion::class, 'configuracion_renta_id');
    }

    // Scopes
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopePagadas($query)
    {
        return $query->where('estado', 'pagada');
    }

    public function scopeAtrasadas($query)
    {
        return $query->where('estado', 'atrasada');
    }

    public function scopeDelMes($query, $mes = null, $anio = null)
    {
        $mes = $mes ?? Carbon::now()->month;
        $anio = $anio ?? Carbon::now()->year;

        return $query->whereMonth('periodo', $mes)
                    ->whereYear('periodo', $anio);
    }

    // Métodos auxiliares
    public function estaAtrasada()
    {
        return $this->estado === 'pendiente' &&
               Carbon::parse($this->periodo)->addMonth()->isPast();
    }

    public function obtenerAdeudo()
    {
        if ($this->estado === 'pagada') {
            return 0;
        }

        return $this->total - ($this->monto_pagado ?? 0);
    }

    public function marcarComoPagada($monto = null, $fecha = null)
    {
        $this->estado = 'pagada';
        $this->monto_pagado = $monto ?? $this->total;
        $this->fecha_pago = $fecha ?? Carbon::now();
        $this->save();
    }
}
