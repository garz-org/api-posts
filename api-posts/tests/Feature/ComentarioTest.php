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
                'publicacion_id',
                'persona_id',
                'comentario_id',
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
                'publicacion_id',
                'persona_id',
                'comentario_id',
                'contenido',
                'created_at',
                'updated_at',
                'deleted_at'
            ],
            'status'
        ]);
    }

    public function test_BuscarComentariosPorPublicacion()
    {
        $response = $this->get('/api/comentarios/publicaciones/5000');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'comentario' => [
                '*' => [
                    'id',
                    'publicacion_id',
                    'persona_id',
                    'comentario_id',
                    'contenido',
                    'created_at',
                    'updated_at',
                    'deleted_at',
                ]
            ]
        ]);
    }

    public function test_BuscarComentariosPorPersona()
    {
        $response = $this->get('/api/comentarios/personas/5000');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'comentario' => [
                '*' => [
                    'id',
                    'publicacion_id',
                    'persona_id',
                    'comentario_id',
                    'contenido',
                    'created_at',
                    'updated_at',
                    'deleted_at',
                ]
            ]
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

    public function test_BuscarComentariosDeUnaPersonaQueNoExiste()
    {
        $response = $this->get('/api/comentarios/personas/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }

    public function test_BuscarComentariosDeUnaPublicacionQueNoExiste()
    {
        $response = $this->get('/api/comentarios/publicaciones/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }

    public function test_CrearUnComentario()
    {
        $parametros = [
            "persona_id" => 5000,
            "publicacion_id" => 5000,
            "comentario_id" => 5000,
            "contenido" => "Comentario de prueba"
        ];

        $response = $this->post('/api/comentarios/', $parametros);
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje' => [
                'id',
                'publicacion_id',
                'persona_id',
                'comentario_id',
                'contenido',
                'created_at',
                'updated_at',
            ],
            'status'
        ]);


        $this->assertDatabaseHas('comentarios', [
            "persona_id" => 5000,
            "publicacion_id" => 5000,
            "comentario_id" => 5000,
            "contenido" => "Comentario de prueba"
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
