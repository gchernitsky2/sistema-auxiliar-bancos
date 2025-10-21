<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPermisoEspecial extends Model
{
    protected $table = 'user_permisos_especiales';

    protected $fillable = [
        'user_id',
        'permiso_id',
        'tipo',
    ];

    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function permiso()
    {
        return $this->belongsTo(Permiso::class, 'permiso_id');
    }

    // Scopes
    public function scopePermitidos($query)
    {
        return $query->where('tipo', 'permitir');
    }

    public function scopeDenegados($query)
    {
        return $query->where('tipo', 'denegar');
    }

    public function scopePorUsuario($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Métodos
    public function esPermitido()
    {
        return $this->tipo === 'permitir';
    }

    public function esDenegado()
    {
        return $this->tipo === 'denegar';
    }
}
