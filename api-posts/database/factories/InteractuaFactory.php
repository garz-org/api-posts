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
        return [
            'publicacion_id' => Publicacion::all()->random()->id,
            'persona_id' => Persona::all()->random()->id,
            'like' => $this->faker->boolean,
        ];
    }
}
