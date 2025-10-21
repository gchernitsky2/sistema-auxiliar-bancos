<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    protected $table = 'notificaciones';

    protected $fillable = [
        'tipo',
        'destinatario',
        'asunto',
        'mensaje',
        'estado',
        'fecha_envio',
        'fecha_lectura',
        'error',
        'prioridad',
        'categoria',
        'usuario_id',
        'referencia_tipo',
        'referencia_id',
        'metadata',
    ];

    protected $casts = [
        'fecha_envio' => 'datetime',
        'fecha_lectura' => 'datetime',
        'metadata' => 'array',
    ];

    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    // Scopes
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopeEnviadas($query)
    {
        return $query->where('estado', 'enviado');
    }

    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeFallidas($query)
    {
        return $query->where('estado', 'fallido');
    }

    public function scopeLeidas($query)
    {
        return $query->where('estado', 'leido');
    }

    public function scopePorPrioridad($query, $prioridad)
    {
        return $query->where('prioridad', $prioridad);
    }

    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    // Métodos
    public function marcarEnviada()
    {
        $this->update([
            'estado' => 'enviado',
            'fecha_envio' => now(),
        ]);
    }

    public function marcarLeida()
    {
        $this->update([
            'estado' => 'leido',
            'fecha_lectura' => now(),
        ]);
    }

    public function marcarFallida($error)
    {
        $this->update([
            'estado' => 'fallido',
            'error' => $error,
        ]);
    }
}
