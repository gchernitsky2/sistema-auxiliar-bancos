<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol_id',
        'activo',
        'telefono',
        'avatar',
        'ultimo_acceso',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
            'ultimo_acceso' => 'datetime',
        ];
    }

    // ========================================
    // RELACIONES
    // ========================================

    /**
     * Relación con el rol del usuario
     */
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    /**
     * Permisos especiales asignados directamente al usuario
     */
    public function permisosEspeciales()
    {
        return $this->hasMany(UserPermisoEspecial::class, 'user_id');
    }

    /**
     * Actividades del usuario (logs)
     */
    public function actividades()
    {
        return $this->hasMany(ActividadUsuario::class, 'user_id');
    }

    /**
     * Notificaciones del usuario
     */
    public function notificaciones()
    {
        return $this->hasMany(Notificacion::class, 'user_id');
    }

    // ========================================
    // SCOPES
    // ========================================

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopePorRol($query, $rolId)
    {
        return $query->where('rol_id', $rolId);
    }

    // ========================================
    // MÉTODOS DE PERMISOS
    // ========================================

    /**
     * Verificar si el usuario tiene un permiso específico
     */
    public function tienePermiso($permisoSlug)
    {
        // Verificar permisos especiales denegados
        $permisoDenegado = $this->permisosEspeciales()
            ->whereHas('permiso', function($q) use ($permisoSlug) {
                $q->where('slug', $permisoSlug);
            })
            ->where('tipo', 'denegar')
            ->exists();

        if ($permisoDenegado) {
            return false;
        }

        // Verificar permisos especiales permitidos
        $permisoPermitido = $this->permisosEspeciales()
            ->whereHas('permiso', function($q) use ($permisoSlug) {
                $q->where('slug', $permisoSlug);
            })
            ->where('tipo', 'permitir')
            ->exists();

        if ($permisoPermitido) {
            return true;
        }

        // Verificar permisos del rol
        if ($this->rol) {
            return $this->rol->tienePermiso($permisoSlug);
        }

        return false;
    }

    /**
     * Verificar si el usuario tiene alguno de los permisos especificados
     */
    public function tieneAlgunPermiso($permisos)
    {
        if (is_string($permisos)) {
            $permisos = [$permisos];
        }

        foreach ($permisos as $permiso) {
            if ($this->tienePermiso($permiso)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Verificar si el usuario tiene todos los permisos especificados
     */
    public function tieneTodosLosPermisos($permisos)
    {
        if (is_string($permisos)) {
            $permisos = [$permisos];
        }

        foreach ($permisos as $permiso) {
            if (!$this->tienePermiso($permiso)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Verificar si el usuario tiene un rol específico
     */
    public function tieneRol($rolSlug)
    {
        if (!$this->rol) {
            return false;
        }

        return $this->rol->slug === $rolSlug;
    }

    /**
     * Verificar si el usuario es administrador
     */
    public function esAdmin()
    {
        return $this->tieneRol('admin') || $this->tieneRol('super-admin');
    }

    /**
     * Obtener nombre completo con rol
     */
    public function getNombreCompletoAttribute()
    {
        $nombre = $this->name;
        if ($this->rol) {
            $nombre .= ' (' . $this->rol->nombre . ')';
        }
        return $nombre;
    }

    /**
     * Registrar último acceso
     */
    public function registrarAcceso()
    {
        $this->update(['ultimo_acceso' => now()]);
    }
}
