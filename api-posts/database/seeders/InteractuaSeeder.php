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
            ['publicacion_id' => 1, 'persona_id' => 10, 'like' => 1],
            ['publicacion_id' => 2, 'persona_id' => 10, 'like' => 0],
            ['publicacion_id' => 3, 'persona_id' => 10, 'like' => 1],
            ['publicacion_id' => 4, 'persona_id' => 10, 'like' => 1],
            ['publicacion_id' => 6, 'persona_id' => 10, 'like' => 0],
            ['publicacion_id' => 7, 'persona_id' => 10, 'like' => 1],
            ['publicacion_id' => 8, 'persona_id' => 10, 'like' => 1],
            ['publicacion_id' => 9, 'persona_id' => 10, 'like' => 0],
        ];

        foreach ($interacciones as $interaccion) {
            Interactua::create($interaccion);
        }
    }
}

