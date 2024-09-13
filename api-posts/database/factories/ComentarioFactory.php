<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Publicacion;
use Illuminate\Support\Facades\DB;

class ComentarioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'publicacion_id' => Publicacion::all()->random()->id,
            'persona_id' => DB::table('persona')->random()->id,
            'contenido' => $this->faker->sentence,
        ];
    }
}
