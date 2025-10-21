<?php

namespace App\Services;

use App\Models\Rol;
use App\Models\Permiso;
use App\Models\User;
use App\Models\ActividadUsuario;
use Illuminate\Support\Facades\Auth;

class PermisosService
{
    /**
     * Verificar si un usuario tiene un permiso
     */
    public function verificarPermiso($userId, $permisoSlug)
    {
        $usuario = User::with('rol.permisos', 'permisosEspeciales')->findOrFail($userId);

        // Super admin tiene todos los permisos
        if ($usuario->rol && $usuario->rol->slug === 'super-admin') {
            return true;
        }

        // Verificar permisos especiales (pueden denegar acceso)
        $permisoEspecial = $usuario->permisosEspeciales()
                                   ->where('permiso_id', function($query) use ($permisoSlug) {
                                       $query->select('id')
                                             ->from('permisos')
                                             ->where('slug', $permisoSlug)
                                             ->limit(1);
                                   })
                                   ->first();

        if ($permisoEspecial) {
            return $permisoEspecial->tipo === 'permitir';
        }

        // Verificar permisos del rol
        if ($usuario->rol) {
            return $usuario->rol->permisos()
                                ->where('slug', $permisoSlug)
                                ->exists();
        }

        return false;
    }

    /**
     * Verificar multiples permisos (requiere TODOS)
     */
    public function verificarPermisos($userId, array $permisosSlugs)
    {
        foreach ($permisosSlugs as $permisoSlug) {
            if (!$this->verificarPermiso($userId, $permisoSlug)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Verificar si tiene alguno de los permisos (requiere AL MENOS UNO)
     */
    public function tieneAlgunPermiso($userId, array $permisosSlugs)
    {
        foreach ($permisosSlugs as $permisoSlug) {
            if ($this->verificarPermiso($userId, $permisoSlug)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Asignar rol a usuario
     */
    public function asignarRol($userId, $rolId)
    {
        $usuario = User::findOrFail($userId);
        $rol = Rol::findOrFail($rolId);

        $usuario->update(['rol_id' => $rolId]);

        $this->registrarActividad(
            $userId,
            'asignar_rol',
            'usuarios',
            "Rol '{$rol->nombre}' asignado al usuario {$usuario->name}"
        );

        return $usuario;
    }

    /**
     * Asignar permiso especial a usuario
     */
    public function asignarPermisoEspecial($userId, $permisoId, $tipo = 'permitir')
    {
        $usuario = User::findOrFail($userId);
        $permiso = Permiso::findOrFail($permisoId);

        $usuario->permisosEspeciales()->updateOrCreate(
            ['permiso_id' => $permisoId],
            ['tipo' => $tipo]
        );

        $this->registrarActividad(
            $userId,
            'asignar_permiso_especial',
            'usuarios',
            "Permiso especial '{$permiso->nombre}' ({$tipo}) asignado al usuario {$usuario->name}"
        );

        return true;
    }

    /**
     * Obtener todos los permisos de un usuario
     */
    public function obtenerPermisos($userId)
    {
        $usuario = User::with('rol.permisos', 'permisosEspeciales.permiso')->findOrFail($userId);

        $permisos = collect();

        // Permisos del rol
        if ($usuario->rol) {
            $permisos = $permisos->merge($usuario->rol->permisos);
        }

        // Aplicar permisos especiales
        foreach ($usuario->permisosEspeciales as $especial) {
            if ($especial->tipo === 'permitir') {
                if (!$permisos->contains('id', $especial->permiso->id)) {
                    $permisos->push($especial->permiso);
                }
            } else {
                $permisos = $permisos->reject(function($permiso) use ($especial) {
                    return $permiso->id === $especial->permiso->id;
                });
            }
        }

        return $permisos->unique('id')->values();
    }

    /**
     * Registrar actividad de usuario
     */
    public function registrarActividad($userId, $accion, $modulo, $descripcion, $datosBefore = null, $datosAfter = null)
    {
        return ActividadUsuario::create([
            'user_id' => $userId,
            'accion' => $accion,
            'modulo' => $modulo,
            'descripcion' => $descripcion,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'datos_antes' => $datosBefore ? json_encode($datosBefore) : null,
            'datos_despues' => $datosAfter ? json_encode($datosAfter) : null,
        ]);
    }

    /**
     * Crear nuevo rol
     */
    public function crearRol($datos)
    {
        $rol = Rol::create([
            'nombre' => $datos['nombre'],
            'slug' => \Str::slug($datos['nombre']),
            'descripcion' => $datos['descripcion'] ?? null,
            'nivel' => $datos['nivel'] ?? 50,
            'es_sistema' => false,
            'activo' => true,
        ]);

        // Asignar permisos si se proporcionan
        if (isset($datos['permisos']) && is_array($datos['permisos'])) {
            $rol->permisos()->attach($datos['permisos']);
        }

        $this->registrarActividad(
            Auth::id(),
            'crear_rol',
            'roles',
            "Rol '{$rol->nombre}' creado"
        );

        return $rol;
    }

    /**
     * Crear nuevo permiso
     */
    public function crearPermiso($datos)
    {
        $permiso = Permiso::create([
            'nombre' => $datos['nombre'],
            'slug' => \Str::slug($datos['nombre']),
            'modulo' => $datos['modulo'],
            'descripcion' => $datos['descripcion'] ?? null,
            'es_sistema' => false,
        ]);

        $this->registrarActividad(
            Auth::id(),
            'crear_permiso',
            'permisos',
            "Permiso '{$permiso->nombre}' creado en modulo '{$permiso->modulo}'"
        );

        return $permiso;
    }

    /**
     * Asignar permisos a rol
     */
    public function asignarPermisosARol($rolId, array $permisosIds)
    {
        $rol = Rol::findOrFail($rolId);

        if ($rol->es_sistema) {
            throw new \Exception('No se pueden modificar permisos de roles del sistema');
        }

        $rol->permisos()->sync($permisosIds);

        $this->registrarActividad(
            Auth::id(),
            'asignar_permisos_rol',
            'roles',
            "Permisos actualizados para rol '{$rol->nombre}'"
        );

        return $rol;
    }

    /**
     * Obtener historial de actividad de usuario
     */
    public function obtenerHistorialActividad($userId, $limite = 50)
    {
        return ActividadUsuario::where('user_id', $userId)
                              ->orderBy('created_at', 'desc')
                              ->limit($limite)
                              ->get();
    }

    /**
     * Verificar si un usuario puede acceder a un modulo
     */
    public function puedeAccederModulo($userId, $modulo)
    {
        $permisos = $this->obtenerPermisos($userId);

        return $permisos->where('modulo', $modulo)->isNotEmpty();
    }

    /**
     * Obtener usuarios por rol
     */
    public function obtenerUsuariosPorRol($rolId)
    {
        return User::where('rol_id', $rolId)
                   ->where('activo', true)
                   ->get();
    }

    /**
     * Obtener roles disponibles para asignacion
     */
    public function obtenerRolesDisponibles()
    {
        return Rol::where('activo', true)
                  ->orderBy('nivel', 'desc')
                  ->get();
    }

    /**
     * Obtener permisos agrupados por modulo
     */
    public function obtenerPermisosAgrupados()
    {
        return Permiso::all()->groupBy('modulo');
    }
}
