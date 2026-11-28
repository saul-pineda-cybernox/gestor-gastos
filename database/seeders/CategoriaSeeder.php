<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            'Alimentación',
            'Transporte',
            'Vivienda',
            'Servicios',
            'Salud',
            'Entretenimiento',
            'Educación',
            'Ropa y Calzado',
            'Otros',
        ];

        foreach ($categorias as $nombre) {
            Categoria::firstOrCreate(['nombre' => $nombre]);
        }
    }
}