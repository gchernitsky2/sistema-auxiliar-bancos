<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permiso extends Model
{
    protected $table = 'permisos';

    protected $fillable = [
        'nombre',
        'slug',
        'modulo',
        'descripcion',
        'es_sistema',
    ];

    protected $casts = [
        'es_sistema' => 'boolean',
    ];

    // Relaciones
    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'rol_permiso', 'permiso_id', 'rol_id')
                    ->withTimestamps();
    }

    public function usuariosEspeciales()
    {
        return $this->hasMany(UserPermisoEspecial::class, 'permiso_id');
    }

    // Scopes
    public function scopePorModulo($query, $modulo)
    {
        return $query->where('modulo', $modulo);
    }

    public function scopePorSlug($query, $slug)
    {
        return $query->where('slug', $slug);
    }

    public function scopeSistema($query)
    {
        return $query->where('es_sistema', true);
    }

    // Métodos
    public static function agrupadosPorModulo()
    {
        return static::all()->groupBy('modulo');
    }
}
