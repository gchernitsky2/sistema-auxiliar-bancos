<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketSoporte extends Model
{
    protected $table = 'tickets_soporte';

    protected $fillable = [
        'numero_ticket',
        'usuario_cliente_id',
        'asunto',
        'descripcion',
        'prioridad',
        'estado',
        'categoria',
        'asignado_a',
        'fecha_cierre',
    ];

    protected $casts = [
        'fecha_cierre' => 'datetime',
    ];

    // Relaciones
    public function usuarioCliente()
    {
        return $this->belongsTo(UsuarioCliente::class);
    }

    public function asignadoA()
    {
        return $this->belongsTo(User::class, 'asignado_a');
    }

    public function mensajes()
    {
        return $this->hasMany(TicketMensaje::class, 'ticket_id');
    }

    // Scopes
    public function scopeAbiertos($query)
    {
        return $query->where('estado', 'abierto');
    }

    public function scopeEnProceso($query)
    {
        return $query->where('estado', 'en_proceso');
    }

    public function scopeResueltos($query)
    {
        return $query->where('estado', 'resuelto');
    }

    public function scopeCerrados($query)
    {
        return $query->where('estado', 'cerrado');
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
    public function asignar($userId)
    {
        $this->update([
            'asignado_a' => $userId,
            'estado' => 'en_proceso',
        ]);
    }

    public function resolver()
    {
        $this->update([
            'estado' => 'resuelto',
        ]);
    }

    public function cerrar()
    {
        $this->update([
            'estado' => 'cerrado',
            'fecha_cierre' => now(),
        ]);
    }

    public function reabrir()
    {
        $this->update([
            'estado' => 'abierto',
            'fecha_cierre' => null,
        ]);
    }
}
