<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentaConfiguracion extends Model
{
    use SoftDeletes;

    protected $table = 'configuracion_rentas';

    protected $fillable = [
        'cliente',
        'fecha_contrato',
        'vigencia_contrato',
        'vencimiento_contrato',
        'inmueble',
        'interior',
        'importe_neto',
        'iva',
        'total',
        'forma_pago',
        'sin_iva',
        'inpc',
        'puntos_adicionales',
        'importe_aumento',
        'porcentaje_aumento',
        'fecha_aumento_renta',
        'activo'
    ];

    protected $casts = [
        'fecha_contrato' => 'date',
        'vencimiento_contrato' => 'date',
        'fecha_aumento_renta' => 'date',
        'importe_neto' => 'decimal:2',
        'iva' => 'decimal:2',
        'total' => 'decimal:2',
        'inpc' => 'decimal:2',
        'puntos_adicionales' => 'decimal:2',
        'importe_aumento' => 'decimal:2',
        'porcentaje_aumento' => 'decimal:2',
        'activo' => 'boolean',
        'sin_iva' => 'boolean'
    ];

    // Relaciones
    public function rentasGeneradas()
    {
        return $this->hasMany(RentaGenerada::class, 'configuracion_renta_id');
    }

    // Métodos auxiliares
    public function calcularTotal()
    {
        $this->total = $this->importe_neto + $this->iva;
        return $this->total;
    }

    public function calcularIva($tasa = 16)
    {
        $this->iva = $this->importe_neto * ($tasa / 100);
        return $this->iva;
    }
}
