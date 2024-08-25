<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Persona;

class PublicacionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'persona_id' => Persona::all()->random()->id,
            'contenido' => $this->faker->paragraphs(3, true),
            'url' => $this->faker->url,
            'tipo' => $this->faker->randomElement(['Review', 'Receta', 'Evento']),
        ];
    }
}
