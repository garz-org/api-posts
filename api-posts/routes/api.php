<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/posts', [PostController::class, 'listar']);

Route::get('/posts/{id}', [PostController::class, 'buscar']);

Route::post('/posts', [PostController::class, 'alta']);

Route::put('/posts/{id}', [PostController::class, 'modificar']);

Route::patch('/posts/{id}', [PostController::class, 'semiModificar']);

Route::delete('/posts/{id}', [PostController::class, 'baja']);

Route::get('/posts/usuarios/{usuario_id}', [PostController::class, 'buscarPorUsuario']);