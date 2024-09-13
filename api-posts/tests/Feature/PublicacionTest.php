<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PublicacionTest extends TestCase
{
    public function test_ListarPublicaciones()
    {
        $response = $this->get('/api/publicaciones');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'persona_id',
                'contenido',
                'url',
                'tipo',
                'created_at',
                'updated_at',
                'deleted_at'
            ]
        ]);
    }

    public function test_BuscarUnaPublicacion()
    {
        $response = $this->get('/api/publicaciones/1');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'publicacion' => [
                'id',
                'persona_id',
                'contenido',
                'url',
                'tipo',
                'created_at',
                'updated_at',
                'deleted_at'
            ],
            'status'
        ]);
    }

    public function test_BuscarPublicacionesPorPersona()
    {
        $response = $this->get('/api/publicaciones/personas/1');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'publicacion' => [
                '*' => [
                    'id',
                    'persona_id',
                    'contenido',
                    'url',
                    'tipo',
                    'created_at',
                    'updated_at',
                    'deleted_at'
                ]
            ]
        ]);
    }

    public function test_BuscarUnaPublicacionQueNoExiste()
    {
        $response = $this->get('/api/publicaciones/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }

    public function test_BuscarPublicacionesDeUnaPersonaQueNoExiste()
    {
        $response = $this->get('/api/publicaciones/personas/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }

    public function test_CrearUnaPublicacion()
    {
        $parametros = [
            "persona_id" => 1,
            "contenido" => "prueba",
            "url" => "prueba.comi",
            "tipo" => "Review",
            "estrellas" => "2",
            "ubicacion"=> "lugar de prueba"
        ];

        $response = $this->post('/api/publicaciones/', $parametros);
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje' => [
                'id',
                'persona_id',
                'contenido',
                'url',
                'tipo',
                'created_at',
                'updated_at'
            ],
            'status'
        ]);


        $this->assertDatabaseHas('publicaciones', [
            "persona_id" => 1,
            "contenido" => "prueba",
            "url" => "prueba.comi",
            "tipo" => "Review"
        ]);
    }

    public function test_EliminarUnaPublicacion()
    {
        $response = $this->delete('/api/publicaciones/5001');
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
        $this->assertDatabaseMissing('publicaciones', [
            "id" => "5001",
            "deleted_at" => null,
        ]);
    }

    public function test_EliminarUnaPublicacionQueNoExiste()
    {
        $response = $this->delete('/api/publicaciones/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }
}
