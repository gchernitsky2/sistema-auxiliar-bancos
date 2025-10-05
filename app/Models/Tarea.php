<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $table = 'tareas';

    protected $fillable = [
        'titulo',
        'descripcion',
        'propiedad_id',
        'tipo',
        'prioridad',
        'estado',
        'fecha_inicio',
        'fecha_vencimiento',
        'fecha_completada',
        'asignado_a',
        'costo_estimado',
        'costo_real',
        'notas'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_vencimiento' => 'date',
        'fecha_completada' => 'date',
        'costo_estimado' => 'decimal:2',
        'costo_real' => 'decimal:2',
    ];

    public function propiedad()
    {
        return $this->belongsTo(Propiedad::class);
    }
}
