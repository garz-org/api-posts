<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Publicacion;
use App\Models\Persona;

class InteractuaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $publicacion = Publicacion::inRandomOrder()->first();
        $persona = Persona::inRandomOrder()->first();

        return [
            'publicacion_id' => $publicacion->id,
            'persona_id' => $persona->id,
            'like' => $this->faker->boolean,
        ];
    }
}

