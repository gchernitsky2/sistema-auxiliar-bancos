<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Propiedad extends Model
{
    protected $table = 'propiedades';

    protected $fillable = [
        'nombre',
        'direccion',
        'ciudad',
        'estado',
        'codigo_postal',
        'tipo',
        'estado_ocupacion',
        'habitaciones',
        'banos',
        'metros_cuadrados',
        'precio_renta',
        'renta_neto',
        'iva_porcentaje',
        'incluye_iva',
        'renta_total',
        'dia_pago',
        'proxima_fecha_pago',
        'precio_venta',
        'descripcion',
        'imagen_url',
        'fecha_adquisicion',
        'valor_catastral',
        'notas'
    ];

    protected $casts = [
        'fecha_adquisicion' => 'date',
        'proxima_fecha_pago' => 'date',
        'incluye_iva' => 'boolean',
        'metros_cuadrados' => 'decimal:2',
        'precio_renta' => 'decimal:2',
        'renta_neto' => 'decimal:2',
        'iva_porcentaje' => 'decimal:2',
        'renta_total' => 'decimal:2',
        'precio_venta' => 'decimal:2',
        'valor_catastral' => 'decimal:2',
    ];

    public function inquilinos()
    {
        return $this->hasMany(Inquilino::class);
    }

    public function inquilino()
    {
        return $this->hasOne(Inquilino::class)->where('estado', 'activo');
    }

    public function inquilinoActual()
    {
        return $this->hasOne(Inquilino::class)->where('estado', 'activo');
    }

    // Accessor para renta_mensual (usa renta_total si está definida, sino precio_renta)
    public function getRentaMensualAttribute()
    {
        return $this->renta_total ?? $this->precio_renta ?? 0;
    }

    // Método para calcular renta total con IVA
    public function calcularRentaTotal()
    {
        if ($this->renta_neto) {
            $iva = ($this->renta_neto * $this->iva_porcentaje) / 100;
            return $this->renta_neto + $iva;
        }
        return $this->precio_renta ?? 0;
    }
}
