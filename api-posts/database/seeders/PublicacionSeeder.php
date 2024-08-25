<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Publicacion;

class PublicacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Publicacion::factory(20)->create();

        Publicacion::factory(1)->create([
            "id" => 5000,
            "persona_id" => 5000,
        ]);

        Publicacion::factory(1)->create([
            "id" => 5001,
            "persona_id" => 5001,
        ]);
    }
}
