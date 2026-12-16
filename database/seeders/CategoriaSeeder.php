<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Bebidas',
                'descripcion' => 'Refrescos, agua y jugos.',
            ],
            [
                'nombre' => 'Lacteos',
                'descripcion' => 'Leche, yogur y productos lacteos.',
            ],
            [
                'nombre' => 'Botanas',
                'descripcion' => 'Papas, frituras y snacks.',
            ],
            [
                'nombre' => 'Dulces',
                'descripcion' => 'Chocolates y golosinas.',
            ],
            [
                'nombre' => 'Panaderia',
                'descripcion' => 'Pan dulce y productos de panaderia.',
            ],
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}