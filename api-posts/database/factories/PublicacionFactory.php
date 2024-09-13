<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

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
            'persona_id' => DB::table('personas')->inRandomOrder()->value('id'),
            'contenido' => $this->faker->paragraphs(3, true),
            'url' => $this->faker->url,
            'tipo' => $tipo = $this->faker->randomElement(['Review', 'Receta', 'Evento']),

            'estrellas' => $tipo === 'Review' ? $this->faker->numberBetween(1, 5) : null,
            'ubicacion' => $tipo === 'Review' ? $this->faker->address : null,

            'fecha_hora_inicio' => $tipo === 'Evento' ? $this->faker->dateTimeBetween('now', '+1 month') : null,
            'fecha_hora_fin' => $tipo === 'Evento' ? $this->faker->dateTimeBetween('now', '+2 months') : null,
        ];
    }
}
