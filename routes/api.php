<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicacionController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\InteractuaController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\ReviewController;

Route::prefix('publicaciones')->group(function () {
    Route::get('/', [PublicacionController::class, 'listar']);
    Route::get('/{id}', [PublicacionController::class, 'buscar']);
    Route::get('/personas/{persona_id}', [PublicacionController::class, 'buscarPorPersona']);

    Route::post('/', [PublicacionController::class, 'alta']);
    Route::get('/contar/{personaId}', [PublicacionController::class, 'contarPublicaciones']);


    Route::put('/{id}', [PublicacionController::class, 'modificar']);
    Route::patch('/{id}', [PublicacionController::class, 'semiModificar']);

    Route::delete('/{id}', [PublicacionController::class, 'baja']);
});

Route::prefix('eventos')->group(function () {
    Route::get('/', [EventoController::class, 'listar']);
    Route::get('/{id}', [EventoController::class, 'buscar']);
    Route::get('/personas/{persona_id}', [EventoController::class, 'buscarPorPersona']);

    Route::put('/{id}', [EventoController::class, 'modificar']);

    Route::delete('/{id}', [EventoController::class, 'baja']);
});

Route::prefix('reviews')->group(function () {
    Route::get('/', [ReviewController::class, 'listar']);
    Route::get('/{id}', [ReviewController::class, 'buscar']);
    Route::get('/personas/{persona_id}', [ReviewController::class, 'buscarPorPersona']);

    Route::put('/{id}', [ReviewController::class, 'modificar']);

    Route::delete('/{id}', [ReviewController::class, 'baja']);
});

Route::prefix('comentarios')->group(function () {
    Route::get('/', [ComentarioController::class, 'listar']);
    Route::get('/{id}', [ComentarioController::class, 'buscar']);
    Route::get('/personas/{persona_id}', [ComentarioController::class, 'buscarPorPersona']);
    Route::get('/publicaciones/{publicacion_id}', [ComentarioController::class, 'buscarPorPublicacion']);

    Route::post('/', [ComentarioController::class, 'alta']);

    Route::put('/{id}', [ComentarioController::class, 'modificar']);
    Route::patch('/{id}', [ComentarioController::class, 'semiModificar']);

    Route::delete('/{id}', [ComentarioController::class, 'baja']);
});

Route::prefix('interacciones')->group(function () {
    Route::get('/', [InteractuaController::class, 'listar']);
    Route::get('/{id}', [InteractuaController::class, 'buscar']);
    Route::get('/personas/{persona_id}', [InteractuaController::class, 'buscarPorPersona']);
    Route::get('/publicaciones/{publicacion_id}', [InteractuaController::class, 'buscarPorPublicacion']);

    Route::post('/', [InteractuaController::class, 'alta']);

    Route::delete('/{id}', [InteractuaController::class, 'baja']);
});