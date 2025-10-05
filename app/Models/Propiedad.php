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
        'precio_venta',
        'descripcion',
        'imagen_url',
        'fecha_adquisicion',
        'valor_catastral',
        'notas'
    ];

    protected $casts = [
        'fecha_adquisicion' => 'date',
        'metros_cuadrados' => 'decimal:2',
        'precio_renta' => 'decimal:2',
        'precio_venta' => 'decimal:2',
        'valor_catastral' => 'decimal:2',
    ];

    public function inquilinos()
    {
        return $this->hasMany(Inquilino::class);
    }

    public function inquilinoActual()
    {
        return $this->hasOne(Inquilino::class)->where('estado', 'activo');
    }
}
