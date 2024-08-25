<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicacionController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\UpvoteController;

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


/*
Route::get('/upvotes', [UpvoteController::class, 'listar']);

Route::get('/upvotes/{id}', [UpvoteController::class, 'buscar']);

Route::post('/upvotes', [UpvoteController::class, 'alta']);

Route::put('/upvotes/{id}', [UpvoteController::class, 'modificar']);

Route::patch('/upvotes/{id}', [UpvoteController::class, 'semiModificar']);

Route::delete('/upvotes/{id}', [UpvoteController::class, 'baja']);

Route::get('/upvotes/usuarios/{usuario_id}', [UpvoteController::class, 'buscarPorUsuario']);

Route::get('/upvote/{post_id}', [UpvoteController::class, 'buscarPorPost']);
*/