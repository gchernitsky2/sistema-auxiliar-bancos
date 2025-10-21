<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;
use App\Models\Permiso;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesPermisosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ========================================
        // CREAR PERMISOS
        // ========================================

        $permisos = [
            // Usuarios
            ['nombre' => 'Ver Usuarios', 'slug' => 'usuarios.ver', 'modulo' => 'Usuarios', 'descripcion' => 'Permite ver la lista de usuarios'],
            ['nombre' => 'Crear Usuarios', 'slug' => 'usuarios.crear', 'modulo' => 'Usuarios', 'descripcion' => 'Permite crear nuevos usuarios'],
            ['nombre' => 'Editar Usuarios', 'slug' => 'usuarios.editar', 'modulo' => 'Usuarios', 'descripcion' => 'Permite editar usuarios existentes'],
            ['nombre' => 'Eliminar Usuarios', 'slug' => 'usuarios.eliminar', 'modulo' => 'Usuarios', 'descripcion' => 'Permite eliminar usuarios'],

            // Roles y Permisos
            ['nombre' => 'Gestionar Roles', 'slug' => 'roles.gestionar', 'modulo' => 'Roles', 'descripcion' => 'Permite gestionar roles y permisos'],

            // Bancos
            ['nombre' => 'Ver Bancos', 'slug' => 'bancos.ver', 'modulo' => 'Bancos', 'descripcion' => 'Permite ver la lista de bancos'],
            ['nombre' => 'Crear Bancos', 'slug' => 'bancos.crear', 'modulo' => 'Bancos', 'descripcion' => 'Permite crear nuevos bancos'],
            ['nombre' => 'Editar Bancos', 'slug' => 'bancos.editar', 'modulo' => 'Bancos', 'descripcion' => 'Permite editar bancos'],
            ['nombre' => 'Eliminar Bancos', 'slug' => 'bancos.eliminar', 'modulo' => 'Bancos', 'descripcion' => 'Permite eliminar bancos'],

            // Cuentas Bancarias
            ['nombre' => 'Ver Cuentas', 'slug' => 'cuentas.ver', 'modulo' => 'Cuentas', 'descripcion' => 'Permite ver cuentas bancarias'],
            ['nombre' => 'Crear Cuentas', 'slug' => 'cuentas.crear', 'modulo' => 'Cuentas', 'descripcion' => 'Permite crear cuentas bancarias'],
            ['nombre' => 'Editar Cuentas', 'slug' => 'cuentas.editar', 'modulo' => 'Cuentas', 'descripcion' => 'Permite editar cuentas bancarias'],
            ['nombre' => 'Eliminar Cuentas', 'slug' => 'cuentas.eliminar', 'modulo' => 'Cuentas', 'descripcion' => 'Permite eliminar cuentas bancarias'],

            // Movimientos
            ['nombre' => 'Ver Movimientos', 'slug' => 'movimientos.ver', 'modulo' => 'Movimientos', 'descripcion' => 'Permite ver movimientos bancarios'],
            ['nombre' => 'Crear Movimientos', 'slug' => 'movimientos.crear', 'modulo' => 'Movimientos', 'descripcion' => 'Permite crear movimientos bancarios'],
            ['nombre' => 'Editar Movimientos', 'slug' => 'movimientos.editar', 'modulo' => 'Movimientos', 'descripcion' => 'Permite editar movimientos bancarios'],
            ['nombre' => 'Eliminar Movimientos', 'slug' => 'movimientos.eliminar', 'modulo' => 'Movimientos', 'descripcion' => 'Permite eliminar movimientos bancarios'],
            ['nombre' => 'Restaurar Movimientos', 'slug' => 'movimientos.restaurar', 'modulo' => 'Movimientos', 'descripcion' => 'Permite restaurar movimientos eliminados'],

            // Rentas
            ['nombre' => 'Ver Rentas', 'slug' => 'rentas.ver', 'modulo' => 'Rentas', 'descripcion' => 'Permite ver rentas'],
            ['nombre' => 'Generar Rentas', 'slug' => 'rentas.generar', 'modulo' => 'Rentas', 'descripcion' => 'Permite generar rentas mensuales'],
            ['nombre' => 'Editar Rentas', 'slug' => 'rentas.editar', 'modulo' => 'Rentas', 'descripcion' => 'Permite editar rentas'],
            ['nombre' => 'Eliminar Rentas', 'slug' => 'rentas.eliminar', 'modulo' => 'Rentas', 'descripcion' => 'Permite eliminar rentas'],
            ['nombre' => 'Configurar Rentas', 'slug' => 'rentas.configurar', 'modulo' => 'Rentas', 'descripcion' => 'Permite configurar rentas predeterminadas'],

            // Reportes
            ['nombre' => 'Ver Reportes', 'slug' => 'reportes.ver', 'modulo' => 'Reportes', 'descripcion' => 'Permite ver reportes'],
            ['nombre' => 'Exportar Reportes', 'slug' => 'reportes.exportar', 'modulo' => 'Reportes', 'descripcion' => 'Permite exportar reportes a PDF/Excel'],

            // Pagos
            ['nombre' => 'Ver Pagos', 'slug' => 'pagos.ver', 'modulo' => 'Pagos', 'descripcion' => 'Permite ver pagos pendientes'],
            ['nombre' => 'Gestionar Pagos', 'slug' => 'pagos.gestionar', 'modulo' => 'Pagos', 'descripcion' => 'Permite gestionar pagos'],

            // Propiedades
            ['nombre' => 'Ver Propiedades', 'slug' => 'propiedades.ver', 'modulo' => 'Propiedades', 'descripcion' => 'Permite ver propiedades'],
            ['nombre' => 'Crear Propiedades', 'slug' => 'propiedades.crear', 'modulo' => 'Propiedades', 'descripcion' => 'Permite crear propiedades'],
            ['nombre' => 'Editar Propiedades', 'slug' => 'propiedades.editar', 'modulo' => 'Propiedades', 'descripcion' => 'Permite editar propiedades'],
            ['nombre' => 'Eliminar Propiedades', 'slug' => 'propiedades.eliminar', 'modulo' => 'Propiedades', 'descripcion' => 'Permite eliminar propiedades'],

            // Configuración
            ['nombre' => 'Ver Configuración', 'slug' => 'configuracion.ver', 'modulo' => 'Configuración', 'descripcion' => 'Permite ver configuración del sistema'],
            ['nombre' => 'Editar Configuración', 'slug' => 'configuracion.editar', 'modulo' => 'Configuración', 'descripcion' => 'Permite editar configuración del sistema'],

            // Dashboard
            ['nombre' => 'Ver Dashboard', 'slug' => 'dashboard.ver', 'modulo' => 'Dashboard', 'descripcion' => 'Permite ver el dashboard principal'],
        ];

        foreach ($permisos as $permiso) {
            Permiso::firstOrCreate(
                ['slug' => $permiso['slug']],
                $permiso
            );
        }

        // ========================================
        // CREAR ROLES
        // ========================================

        // Super Admin
        $superAdmin = Rol::firstOrCreate(
            ['slug' => 'super-admin'],
            [
                'nombre' => 'Super Administrador',
                'descripcion' => 'Acceso total al sistema sin restricciones',
                'nivel' => 100,
                'es_sistema' => true,
                'activo' => true,
            ]
        );

        // Admin
        $admin = Rol::firstOrCreate(
            ['slug' => 'admin'],
            [
                'nombre' => 'Administrador',
                'descripcion' => 'Administrador con acceso completo excepto gestión de usuarios',
                'nivel' => 90,
                'es_sistema' => true,
                'activo' => true,
            ]
        );

        // Contador
        $contador = Rol::firstOrCreate(
            ['slug' => 'contador'],
            [
                'nombre' => 'Contador',
                'descripcion' => 'Acceso a reportes financieros y movimientos',
                'nivel' => 70,
                'es_sistema' => false,
                'activo' => true,
            ]
        );

        // Operador
        $operador = Rol::firstOrCreate(
            ['slug' => 'operador'],
            [
                'nombre' => 'Operador',
                'descripcion' => 'Acceso básico para operaciones diarias',
                'nivel' => 50,
                'es_sistema' => false,
                'activo' => true,
            ]
        );

        // Consultor
        $consultor = Rol::firstOrCreate(
            ['slug' => 'consultor'],
            [
                'nombre' => 'Consultor',
                'descripcion' => 'Solo lectura de información',
                'nivel' => 30,
                'es_sistema' => false,
                'activo' => true,
            ]
        );

        // ========================================
        // ASIGNAR PERMISOS A ROLES
        // ========================================

        // Super Admin - Todos los permisos
        $todosLosPermisos = Permiso::all()->pluck('id');
        $superAdmin->permisos()->sync($todosLosPermisos);

        // Admin - Todos excepto gestión de usuarios
        $permisosAdmin = Permiso::whereNotIn('slug', [
            'usuarios.crear',
            'usuarios.eliminar',
            'roles.gestionar'
        ])->pluck('id');
        $admin->permisos()->sync($permisosAdmin);

        // Contador - Acceso a reportes, movimientos y rentas
        $permisosContador = Permiso::whereIn('modulo', [
            'Reportes',
            'Movimientos',
            'Rentas',
            'Bancos',
            'Cuentas',
            'Dashboard'
        ])->where('slug', 'not like', '%eliminar%')
        ->pluck('id');
        $contador->permisos()->sync($permisosContador);

        // Operador - Acceso a operaciones diarias
        $permisosOperador = Permiso::whereIn('slug', [
            'dashboard.ver',
            'movimientos.ver',
            'movimientos.crear',
            'rentas.ver',
            'rentas.generar',
            'pagos.ver',
            'pagos.gestionar',
            'bancos.ver',
            'cuentas.ver',
            'reportes.ver',
        ])->pluck('id');
        $operador->permisos()->sync($permisosOperador);

        // Consultor - Solo lectura
        $permisosConsultor = Permiso::where('slug', 'like', '%.ver')
            ->pluck('id');
        $consultor->permisos()->sync($permisosConsultor);

        // ========================================
        // CREAR USUARIO SUPER ADMIN POR DEFECTO
        // ========================================

        User::firstOrCreate(
            ['email' => 'admin@sistema.com'],
            [
                'name' => 'Super Administrador',
                'password' => Hash::make('admin123'),
                'rol_id' => $superAdmin->id,
                'activo' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('✅ Roles y permisos creados exitosamente');
        $this->command->info('📧 Usuario Super Admin: admin@sistema.com');
        $this->command->info('🔑 Contraseña: admin123');
    }
}
