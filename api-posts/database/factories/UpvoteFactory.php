<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Post;
use App\Models\Upvote;

class UpvoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $usuarioId =  random_int(1, 3);
        $postId = Post::all()->random()->id;

        while (Upvote::where('usuario_id', $usuarioId)->where('post_id', $postId)->exists()) {
            $postId = Post::all()->random()->id;
        }

        return [
            'usuario_id' => $usuarioId,
            'post_id' => $postId,
        ];
    }
}
