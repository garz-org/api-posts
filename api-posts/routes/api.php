<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicacionController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\InteractuaController;

Route::prefix('personas')->group(function () {
    Route::get('/', [PersonaController::class, 'listar']);
    Route::get('/{id}', [PersonaController::class, 'buscar']);

    Route::post('/', [PersonaController::class, 'alta']);

    Route::put('/{id}', [PersonaController::class, 'modificar']);
    Route::patch('/{id}', [PersonaController::class, 'semiModificar']);

    Route::delete('/{id}', [PersonaController::class, 'baja']);
});

Route::prefix('publicaciones')->group(function () {
    Route::get('/', [PublicacionController::class, 'listar']);
    Route::get('/{id}', [PublicacionController::class, 'buscar']);
    Route::get('/personas/{persona_id}', [PublicacionController::class, 'buscarPorPersona']);

    Route::post('/', [PublicacionController::class, 'alta']);

    Route::put('/{id}', [PublicacionController::class, 'modificar']);
    Route::patch('/{id}', [PublicacionController::class, 'semiModificar']);

    Route::delete('/{id}', [PublicacionController::class, 'baja']);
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