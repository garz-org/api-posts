<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Post::factory(10)->create();
        \App\Models\Post::factory(1)->create([
            "id" => 5000,
            "deleted_at" => null
        ]);
        \App\Models\Post::factory(1)->create([
            "id" => 5001,
            "deleted_at" => null
        ]);

        \App\Models\Comentario::factory(10)->create();
        \App\Models\Comentario::factory(1)->create([
            "id" => 5000,
            "deleted_at" => null
        ]);
        \App\Models\Comentario::factory(1)->create([
            "id" => 5001,
            "deleted_at" => null
        ]);
    }
}
