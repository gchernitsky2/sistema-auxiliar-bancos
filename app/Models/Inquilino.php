<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquilino extends Model
{
    protected $table = 'inquilinos';

    protected $fillable = [
        'propiedad_id',
        'nombre',
        'apellido',
        'email',
        'telefono',
        'telefono_emergencia',
        'estado',
        'fecha_inicio',
        'fecha_fin',
        'renta_mensual',
        'deposito',
        'estado_pago',
        'dia_pago',
        'notas',
        'referencia_1',
        'referencia_2'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'renta_mensual' => 'decimal:2',
        'deposito' => 'decimal:2',
    ];

    public function propiedad()
    {
        return $this->belongsTo(Propiedad::class);
    }

    public function getNombreCompletoAttribute()
    {
        return $this->nombre . ' ' . $this->apellido;
    }
}
