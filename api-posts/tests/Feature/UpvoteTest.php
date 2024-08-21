<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UpvoteTest extends TestCase
{
    public function test_ListarUpvotes()
    {
        $response = $this->get('/api/upvotes');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'usuario_id',
                'post_id',
                'upvote',
                'created_at',
                'updated_at',
                'deleted_at'
            ]
        ]);
    }

    public function test_CrearUnUpvote()
    {
        $parametros = [
            "usuario_id" => 3,
            "post_id" => 3,
            "upvote" => 1,
        ];

        $response = $this->post('/api/upvotes/', $parametros);
        $response->assertStatus(201);
        $response->dump();


        $this->assertDatabaseHas('upvotes', [
            "usuario_id" => 3,
            "post_id" => 3,
            "upvote" => "1",
        ]);
    }

    public function test_ListarUpvotesDePost()
    {
        $response = $this->get('/api/upvotes/posts/3');
        $response->assertStatus(200);
        $response->dump();
    }

    public function test_ListarUpvotesDeUsuario()
    {
        $response = $this->get('/api/upvotes/usuarios/1');
        $response->assertStatus(200);
    }
}
