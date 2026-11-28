<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class GastoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'fecha' => fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d'),
            'descripcion' => fake()->sentence(3),
            'forma_pago' => fake()->randomElement(['efectivo', 'credito', 'debito']),
            'monto' => fake()->randomFloat(2, 20, 2500),
            'imagen' => null,
        ];
    }
}