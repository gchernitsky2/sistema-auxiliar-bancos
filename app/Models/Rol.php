<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles';

    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'nivel',
        'es_sistema',
        'activo',
    ];

    protected $casts = [
        'nivel' => 'integer',
        'es_sistema' => 'boolean',
        'activo' => 'boolean',
    ];

    // Relaciones
    public function permisos()
    {
        return $this->belongsToMany(Permiso::class, 'rol_permiso', 'rol_id', 'permiso_id')
                    ->withTimestamps();
    }

    public function usuarios()
    {
        return $this->hasMany(User::class, 'rol_id');
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeSistema($query)
    {
        return $query->where('es_sistema', true);
    }

    public function scopePorSlug($query, $slug)
    {
        return $query->where('slug', $slug);
    }

    // Métodos
    public function tienePermiso($permisoSlug)
    {
        return $this->permisos()->where('slug', $permisoSlug)->exists();
    }

    public function agregarPermiso($permisoId)
    {
        if (!$this->permisos()->where('permiso_id', $permisoId)->exists()) {
            $this->permisos()->attach($permisoId);
        }
    }

    public function removerPermiso($permisoId)
    {
        $this->permisos()->detach($permisoId);
    }

    public function sincronizarPermisos($permisosIds)
    {
        $this->permisos()->sync($permisosIds);
    }
}
