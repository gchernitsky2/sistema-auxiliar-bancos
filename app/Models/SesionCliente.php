<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesionCliente extends Model
{
    protected $table = 'sesiones_clientes';

    protected $fillable = [
        'usuario_cliente_id',
        'token',
        'ip_address',
        'user_agent',
        'expira_en',
        'activa',
    ];

    protected $casts = [
        'expira_en' => 'datetime',
        'activa' => 'boolean',
    ];

    // Relaciones
    public function usuarioCliente()
    {
        return $this->belongsTo(UsuarioCliente::class);
    }

    // Scopes
    public function scopeActivas($query)
    {
        return $query->where('activa', true)
                     ->where('expira_en', '>', now());
    }

    public function scopeExpiradas($query)
    {
        return $query->where('expira_en', '<', now());
    }

    public function scopePorToken($query, $token)
    {
        return $query->where('token', $token);
    }

    // Métodos
    public function estaVigente()
    {
        return $this->activa && $this->expira_en > now();
    }

    public function invalidar()
    {
        $this->update(['activa' => false]);
    }

    public function renovar($horas = 24)
    {
        $this->update([
            'expira_en' => now()->addHours($horas),
        ]);
    }
}
