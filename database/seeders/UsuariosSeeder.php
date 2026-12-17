<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsuariosSeeder extends Seeder
{
    public function run(): void
    {
        
        $admin = User::firstOrCreate(
            ['email' => 'admin@tienda.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('Admin_Tienda2026!'),
            ]
        );

        $admin->syncRoles(['Administrador']);


        $empleado = User::firstOrCreate(
            ['email' => 'empleado@tienda.com'],
            [
                'name' => 'Empleado',
                'password' => Hash::make('Empleado_Tienda2026!'),
            ]
        );

        $empleado->syncRoles(['Empleado']);

        $consultor = User::firstOrCreate(
            ['email' => 'consultor@tienda.com'],
            [
                'name' => 'Consultor',
                'password' => Hash::make('Consultor_Tienda2026!'),
            ]
        );

        $consultor->syncRoles(['Consultor']);
    }
}
