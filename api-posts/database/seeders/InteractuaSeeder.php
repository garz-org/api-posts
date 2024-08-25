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
        Interactua::factory(10)->create();

        Interactua::factory(1)->create([
            "persona_id" => 5000,
            "publicacion_id" => 5000,
        ]);

        Interactua::factory(1)->create([
            "persona_id" => 5001,
            "publicacion_id" => 5001,
        ]);

    }
}
