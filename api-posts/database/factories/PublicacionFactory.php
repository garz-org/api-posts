<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Persona;
use App\Models\Publicacion;
use App\Models\Evento;
use App\Models\Review;
use App\Models\Grupo;

class PublicacionFactory extends Factory
{
    protected $model = Publicacion::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $personaId = Persona::inRandomOrder()->first()->id;
        $grupoId = Grupo::inRandomOrder()->first()->id;

        $tipo = $this->faker->randomElement(['Review', 'Receta', 'Evento']);

        $publicacionData = [
            'persona_id' => $personaId,
            'grupo_id' => $grupoId,
            'contenido' => $this->faker->paragraphs(3, true),
            'url' => $this->faker->url,
            'tipo' => $tipo,
        ];

        $publicacion = new Publicacion($publicacionData);

        if ($tipo === 'Evento') {
            $publicacion->save();

            Evento::create([
                'publicacion_id' => $publicacion->id,
                'fecha_hora_inicio' => $this->faker->dateTimeBetween('+1 day', '+2 days'),
                'fecha_hora_fin' => $this->faker->dateTimeBetween('+2 days', '+3 days'),
            ]);
        } elseif ($tipo === 'Review') {
            $publicacion->save();

            Review::create([
                'publicacion_id' => $publicacion->id,
                'estrellas' => $this->faker->numberBetween(1, 5),
                'ubicacion' => $this->faker->city,
            ]);
        } else {
            $publicacion->save();
        }

        return $publicacionData;
    }
}
