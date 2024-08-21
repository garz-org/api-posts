<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'contenido' => Str::random(20),
            'publico' => random_int(0, 1),
            'usuario_id' => random_int(1, 3)
        ];
    }
}
