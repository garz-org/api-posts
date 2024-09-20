<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Comentario;
use App\Models\Publicacion;
use App\Models\Persona;

class ComentarioFactory extends Factory
{
    protected $model = Comentario::class;

    public function definition()
    {
        $publicacionId = Publicacion::inRandomOrder()->first()->id ?? null;
        $personaId = Persona::inRandomOrder()->first()->id ?? null;

        return [
            'publicacion_id' => $publicacionId,
            'persona_id' => $personaId,
            'contenido' => $this->faker->sentence,
        ];
    }
}

