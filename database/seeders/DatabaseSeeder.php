<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Gasto;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Cargar catálogo de categorías
        $this->call(CategoriaSeeder::class);

        // 2. Crear usuario de prueba (correo: test@example.com | pass: password)
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Usuario Prueba',
                'password' => bcrypt('password'),
            ]
        );

        // 3. Crear 10 gastos de prueba para ese usuario y asignarles categorías
        $categorias = Categoria::all();

        Gasto::factory(10)->create([
            'user_id' => $user->id,
        ])->each(function ($gasto) use ($categorias) {
            $gasto->categorias()->attach(
                $categorias->random(rand(1, 2))->pluck('id')->toArray()
            );
        });
    }
}