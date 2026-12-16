<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::query()
                ->inRandomOrder()
                ->value('id'),

            'nombre' => fake()->unique()->words(2, true),

            'codigo_barras' => fake()->unique()->numerify('#############'),

            'precio' => fake()->randomFloat(2, 10, 150),
        ];
    }
}