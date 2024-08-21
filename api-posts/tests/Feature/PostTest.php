<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PostTest extends TestCase
{
    public function test_ListarPosts()
    {
        $response = $this->get('/api/posts');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'contenido',
                'publico',
                'usuario_id',
                'created_at',
                'updated_at',
                'deleted_at'
            ]
        ]);
    }

    public function test_BuscarUnPost()
    {
        $response = $this->get('/api/posts/5000');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'post' => [
                'id',
                'contenido',
                'publico',
                'usuario_id',
                'created_at',
                'updated_at',
                'deleted_at',
            ],
            'status'
        ]);
    }

    public function test_BuscarUnPostQueNoExiste()
    {
        $response = $this->get('/api/posts/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }

    public function test_CrearUnPost()
    {
        $parametros = [
            "contenido" => "test de post",
            "publico" => 0,
            "usuario_id" => 1
        ];

        $response = $this->post('/api/posts/', $parametros);
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje' => [
                'id',
                'contenido',
                'publico',
                'usuario_id',
                'created_at',
                'updated_at',
            ],
            'status'
        ]);


        $this->assertDatabaseHas('posts', [
            "contenido" => "test de post",
            "publico" => 0,
            "usuario_id" => 1
        ]);
    }

    public function test_EliminarUnPost()
    {
        $response = $this->delete('/api/posts/5001');
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
        $this->assertDatabaseMissing('posts', [
            "id" => "5001",
            "deleted_at" => null,
        ]);
    }

    public function test_EliminarUnPostQueNoExiste()
    {
        $response = $this->delete('/api/posts/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }
}
