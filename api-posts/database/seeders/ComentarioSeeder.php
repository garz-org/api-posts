<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Comentario;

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

        for ($i = 0; $i < 10; $i++) {
            Comentario::factory(1)->create([
                "comentario_id" => Comentario::all()->random()->id,
            ]);
        }

        Comentario::factory(1)->create([
            "id" => 5000,
            "persona_id" => 5000,
            "publicacion_id" => 5000,
        ]);

        Comentario::factory(1)->create([
            "id" => 5001,
            "persona_id" => 5001,
            "publicacion_id" => 5001,
            "comentario_id" => 5000
        ]);
    }
}
