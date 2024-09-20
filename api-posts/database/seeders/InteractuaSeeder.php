<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Interactua;

class InteractuaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $interacciones = [
            ['publicacion_id' => 1, 'persona_id' => 1, 'like' => 1],
            ['publicacion_id' => 1, 'persona_id' => 2, 'like' => 0],
            ['publicacion_id' => 2, 'persona_id' => 3, 'like' => 1],
            ['publicacion_id' => 2, 'persona_id' => 4, 'like' => 1],
            ['publicacion_id' => 3, 'persona_id' => 5, 'like' => 0],
            ['publicacion_id' => 3, 'persona_id' => 6, 'like' => 1],
            ['publicacion_id' => 4, 'persona_id' => 7, 'like' => 1],
            ['publicacion_id' => 4, 'persona_id' => 8, 'like' => 0],
            ['publicacion_id' => 5, 'persona_id' => 9, 'like' => 1],
            ['publicacion_id' => 5, 'persona_id' => 10, 'like' => 1],
        ];

        foreach ($interacciones as $interaccion) {
            Interactua::create($interaccion);
        }
    }
}

