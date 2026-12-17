<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesYPermisosSeeder extends Seeder
{
    public function run(): void
    {
        
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        
        $permisos = [
            'ver-categorias',
            'crear-categorias',
            'ver-productos',
            'crear-productos',
            'editar-productos',
            'eliminar-productos',
            'ver-caducidades',
            'crear-caducidades',
            'editar-caducidades',
            'eliminar-caducidades',
            'editar-categorias',
            'eliminar-categorias',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'web',
            ]);
        }

    
        $administrador = Role::firstOrCreate([
            'name' => 'Administrador',
            'guard_name' => 'web',
        ]);

        $empleado = Role::firstOrCreate([
            'name' => 'Empleado',
            'guard_name' => 'web',
        ]);

        $consultor = Role::firstOrCreate([
            'name' => 'Consultor',
            'guard_name' => 'web',
        ]);

        
        $administrador->syncPermissions($permisos);

        
        $empleado->syncPermissions([
            'ver-categorias',
            'ver-productos',
            'crear-productos',
            'ver-caducidades',
            'crear-caducidades',
            'editar-caducidades',
        ]);

        
        $consultor->syncPermissions([
            'ver-categorias',
            'ver-productos',
            'ver-caducidades',
        ]);

        
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}