<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genres = [
            'Acción' => 'accion',
            'Aventura' => 'aventura',
            'RPG' => 'rpg',
            'Estrategia' => 'estrategia',
            'Deportes' => 'deportes',
            'Carreras' => 'carreras',
            'Simulación' => 'simulacion',
            'Terror' => 'terror',
            'Plataformas' => 'plataformas',
            'Puzles' => 'puzles',
        ];

        foreach ($genres as $name => $slug) {
            Genre::firstOrCreate(
                ['name' => $name],
                ['slug' => $slug],
            );
        }
    }
}
