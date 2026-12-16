<?php

namespace Database\Seeders;

use App\Models\Caducidad;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class CaducidadSeeder extends Seeder
{
    public function run(): void
    {
        $productos = Producto::all();

        foreach ($productos as $producto) {
            Caducidad::factory()->create([
                'producto_id' => $producto->id,
            ]);
        }
    }
}