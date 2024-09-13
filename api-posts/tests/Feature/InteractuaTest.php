<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class InteractuaTest extends TestCase
{
    public function test_ListarInteracciones()
    {
        $response = $this->get('/api/interacciones');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'persona_id',
                'publicacion_id',
                'like',
                'created_at',
                'updated_at',
                'deleted_at'
            ]
        ]);
    }

    public function test_BuscarInteraccionesPorPersona()
    {
        $response = $this->get('/api/interacciones/personas/1');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'interaccion' => [
                '*' => [
                    'persona_id',
                    'publicacion_id',
                    'like',
                    'created_at',
                    'updated_at',
                    'deleted_at'
                ]
            ]
        ]);
    }

    public function test_BuscarInteraccionesPorPublicacion()
    {
        $response = $this->get('/api/interacciones/publicaciones/1');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'interaccion' => [
                '*' => [
                    'persona_id',
                    'publicacion_id',
                    'like',
                    'created_at',
                    'updated_at',
                    'deleted_at'
                ]
            ]
        ]);
    }

    public function test_BuscarInteraccionesDeUnaPersonaQueNoExiste()
    {
        $response = $this->get('/api/interacciones/personas/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }

    public function test_BuscarInteraccionesDeUnaPublicacionQueNoExiste()
    {
        $response = $this->get('/api/interacciones/publicaciones/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }

    public function test_CrearUnaInteraccion()
    {
        $parametros = [
            "persona_id" => 2,
            "publicacion_id" => 2,
            "like" => 0,
        ];

        $response = $this->post('/api/interacciones/', $parametros);
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje' => [
                'persona_id',
                'publicacion_id',
                'like',
                'created_at',
                'updated_at'
            ],
            'status'
        ]);


        $this->assertDatabaseHas('interactuan', [
            "persona_id" => 2,
            "publicacion_id" => 2,
            "like" => 0,
        ]);
    }
}
