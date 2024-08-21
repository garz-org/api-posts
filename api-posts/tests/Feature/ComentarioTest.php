<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ComentarioTest extends TestCase
{
    public function test_ListarComentarios()
    {
        $response = $this->get('/api/comentarios');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'usuario_id',
                'post_id',
                'contenido',
                'created_at',
                'updated_at',
                'deleted_at'
            ]
        ]);
    }

    public function test_BuscarUnComentario()
    {
        $response = $this->get('/api/comentarios/5000');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'comentario' => [
                'id',
                'usuario_id',
                'post_id',
                'contenido',
                'created_at',
                'updated_at',
                'deleted_at',
            ],
            'status'
        ]);
    }

    public function test_BuscarUnComentarioQueNoExiste()
    {
        $response = $this->get('/api/comentarios/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }

    public function test_CrearUnComentario()
    {
        $parametros = [
            "usuario_id" => 1,
            "post_id" => 1,
            "contenido" => "test de comentario",
        ];

        $response = $this->post('/api/comentarios/', $parametros);
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje' => [
                'id',
                'usuario_id',
                'post_id',
                'contenido',
                'created_at',
                'updated_at',
            ],
            'status'
        ]);


        $this->assertDatabaseHas('comentarios', [
            "usuario_id" => 1,
            "post_id" => 1,
            "contenido" => "test de comentario",
        ]);
    }

    public function test_EliminarUnComentario()
    {
        $response = $this->delete('/api/comentarios/5001');
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
        $this->assertDatabaseMissing('comentarios', [
            "id" => "5001",
            "deleted_at" => null,
        ]);
    }

    public function test_EliminarUnComentarioQueNoExiste()
    {
        $response = $this->delete('/api/comentarios/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }
}
