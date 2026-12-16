<?php

namespace Database\Factories;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

class CaducidadFactory extends Factory
{
    public function definition(): array
    {
        return [
            'producto_id' => Producto::factory(),
            'fecha_caducidad' => fake()->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
            'cantidad' => fake()->numberBetween(1, 100),
        ];
    }
}