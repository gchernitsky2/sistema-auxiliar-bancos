<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetricaSistema extends Model
{
    protected $table = 'metricas_sistema';

    protected $fillable = [
        'fecha',
        'total_ingresos',
        'total_egresos',
        'utilidad_neta',
        'tasa_ocupacion',
        'tasa_morosidad',
        'clientes_activos',
        'propiedades_rentadas',
        'renta_promedio',
        'dias_cobro_promedio',
        'metricas_adicionales',
    ];

    protected $casts = [
        'fecha' => 'date',
        'total_ingresos' => 'decimal:2',
        'total_egresos' => 'decimal:2',
        'utilidad_neta' => 'decimal:2',
        'tasa_ocupacion' => 'decimal:2',
        'tasa_morosidad' => 'decimal:2',
        'clientes_activos' => 'integer',
        'propiedades_rentadas' => 'integer',
        'renta_promedio' => 'decimal:2',
        'dias_cobro_promedio' => 'decimal:2',
        'metricas_adicionales' => 'array',
    ];

    // Scopes
    public function scopePorFecha($query, $fecha)
    {
        return $query->where('fecha', $fecha);
    }

    public function scopePorRangoFechas($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('fecha', [$fechaInicio, $fechaFin]);
    }

    public function scopePorMes($query, $anio, $mes)
    {
        return $query->whereYear('fecha', $anio)
                     ->whereMonth('fecha', $mes);
    }

    public function scopePorAnio($query, $anio)
    {
        return $query->whereYear('fecha', $anio);
    }

    // Métodos
    public function getMargenUtilidadAttribute()
    {
        if ($this->total_ingresos == 0) {
            return 0;
        }

        return ($this->utilidad_neta / $this->total_ingresos) * 100;
    }

    public function getRoeAttribute()
    {
        // Return on Equity básico
        return $this->utilidad_neta;
    }

    public function esRentable()
    {
        return $this->utilidad_neta > 0;
    }

    public function tieneMorosidadAlta($umbral = 15)
    {
        return $this->tasa_morosidad > $umbral;
    }
}
