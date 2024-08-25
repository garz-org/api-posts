<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class PersonaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $userId = User::pluck('id')->unique()->random();

        return [
            'user_id' => $userId,
            'nombre' => $this->faker->firstName,
            'apellido' => $this->faker->lastName,
            'biografia' => $this->faker->sentence,
            'foto' => optional()->randomElement([null, 'txtDePrueba.jpg']),
            'publico' => $this->faker->boolean,
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null,
        ];
    }
}
