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

    public function test_ListarUnPost()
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
}
