<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear roles
        $admin = Role::firstOrCreate([
            'name' => 'Administrador',
            'guard_name' => 'web',
        ]);

        $empleado = Role::firstOrCreate([
            'name' => 'Empleado',
            'guard_name' => 'web',
        ]);

        // Crear permisos
        $permisos = [
            'ver productos',
            'crear productos',
            'editar productos',
            'eliminar productos',
            'ver caducidades',
            'registrar caducidades',
            'editar caducidades',
            'eliminar caducidades',
            'ver usuarios',
            'administrar usuarios',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'web',
            ]);
        }

        // Administrador: todos los permisos
        $admin->syncPermissions(Permission::all());

        // Empleado: permisos operativos
        $empleado->syncPermissions([
            'ver productos',
            'crear productos',
            'editar productos',
            'ver caducidades',
            'registrar caducidades',
            'editar caducidades',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
