<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rol;
use App\Models\Permiso;
use App\Models\UserPermisoEspecial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsuariosController extends Controller
{
    /**
     * Mostrar lista de usuarios
     */
    public function index()
    {
        $usuarios = User::with('rol')->orderBy('created_at', 'desc')->paginate(20);
        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Obtener usuarios en formato JSON (para APIs)
     */
    public function obtener()
    {
        $usuarios = User::with(['rol', 'permisosEspeciales.permiso'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'usuarios' => $usuarios
        ]);
    }

    /**
     * Mostrar formulario para crear usuario
     */
    public function create()
    {
        $roles = Rol::activos()->orderBy('nivel', 'desc')->get();
        return view('usuarios.create', compact('roles'));
    }

    /**
     * Guardar nuevo usuario
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'rol_id' => 'required|exists:roles,id',
            'telefono' => 'nullable|string|max:20',
            'activo' => 'nullable|boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['activo'] = $request->has('activo') ? true : false;

        $usuario = User::create($validated);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario creado exitosamente');
    }

    /**
     * Mostrar detalles de un usuario
     */
    public function show($id)
    {
        $usuario = User::with(['rol', 'permisosEspeciales.permiso', 'actividades'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'usuario' => $usuario
        ]);
    }

    /**
     * Mostrar formulario para editar usuario
     */
    public function edit($id)
    {
        $usuario = User::with(['rol', 'permisosEspeciales'])->findOrFail($id);
        $roles = Rol::activos()->orderBy('nivel', 'desc')->get();

        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    /**
     * Actualizar usuario
     */
    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6|confirmed',
            'rol_id' => 'required|exists:roles,id',
            'telefono' => 'nullable|string|max:20',
            'activo' => 'nullable|boolean',
        ]);

        // Si hay contraseña, encriptarla
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['activo'] = $request->has('activo') ? true : false;

        $usuario->update($validated);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario actualizado exitosamente');
    }

    /**
     * Eliminar usuario
     */
    public function destroy($id)
    {
        $usuario = User::findOrFail($id);

        // No permitir eliminar al usuario actual
        if (auth()->id() == $id) {
            return response()->json([
                'success' => false,
                'message' => 'No puedes eliminar tu propio usuario'
            ], 400);
        }

        $usuario->delete();

        return response()->json([
            'success' => true,
            'message' => 'Usuario eliminado exitosamente'
        ]);
    }

    /**
     * Cambiar estado activo/inactivo
     */
    public function toggleActivo($id)
    {
        $usuario = User::findOrFail($id);

        // No permitir desactivar al usuario actual
        if (auth()->id() == $id) {
            return response()->json([
                'success' => false,
                'message' => 'No puedes desactivar tu propio usuario'
            ], 400);
        }

        $usuario->activo = !$usuario->activo;
        $usuario->save();

        return response()->json([
            'success' => true,
            'activo' => $usuario->activo,
            'message' => 'Estado actualizado exitosamente'
        ]);
    }

    /**
     * Gestionar permisos especiales del usuario
     */
    public function gestionarPermisos($id)
    {
        $usuario = User::with(['rol.permisos', 'permisosEspeciales.permiso'])
            ->findOrFail($id);

        $todosLosPermisos = Permiso::agrupadosPorModulo();

        return view('usuarios.permisos', compact('usuario', 'todosLosPermisos'));
    }

    /**
     * Guardar permisos especiales del usuario
     */
    public function guardarPermisos(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $validated = $request->validate([
            'permisos' => 'array',
            'permisos.*.permiso_id' => 'required|exists:permisos,id',
            'permisos.*.tipo' => 'required|in:permitir,denegar',
        ]);

        DB::beginTransaction();
        try {
            // Eliminar permisos especiales anteriores
            $usuario->permisosEspeciales()->delete();

            // Crear nuevos permisos especiales
            if (!empty($validated['permisos'])) {
                foreach ($validated['permisos'] as $permiso) {
                    UserPermisoEspecial::create([
                        'user_id' => $usuario->id,
                        'permiso_id' => $permiso['permiso_id'],
                        'tipo' => $permiso['tipo'],
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permisos actualizados exitosamente'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar permisos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Resetear contraseña de usuario
     */
    public function resetPassword(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $validated = $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $usuario->password = Hash::make($validated['password']);
        $usuario->save();

        return response()->json([
            'success' => true,
            'message' => 'Contraseña actualizada exitosamente'
        ]);
    }
}
