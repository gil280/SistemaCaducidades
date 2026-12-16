<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            ['nombre' => 'Coca Cola 600 ml', 'precio' => 20.00],
            ['nombre' => 'Agua natural 1 L', 'precio' => 15.00],
            ['nombre' => 'Leche entera 1 L', 'precio' => 28.00],
            ['nombre' => 'Papas fritas', 'precio' => 22.00],
            ['nombre' => 'Chocolate', 'precio' => 18.00],
            ['nombre' => 'Pan dulce', 'precio' => 16.00],
        ];

        $categorias = Categoria::all();

        foreach ($productos as $producto) {
            Producto::factory()->create([
                'categoria_id' => $categorias->random()->id,
                'nombre' => $producto['nombre'],
                'precio' => $producto['precio'],
            ]);
        }
    }
}