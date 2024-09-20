<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Comentario;
use App\Models\Persona;
use App\Models\Publicacion;

class ComentarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Comentario::factory(10)->create();

        for ($i = 0; $i < 8; $i++) {
            Comentario::factory()->create([
                "comentario_id" => Comentario::inRandomOrder()->first()->id,
                "persona_id" => Persona::inRandomOrder()->first()->id,
                "publicacion_id" => Publicacion::inRandomOrder()->first()->id,
            ]);
        }
    }
}
