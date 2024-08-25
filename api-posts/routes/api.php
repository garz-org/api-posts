<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\UpvoteController;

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

/*
Route::get('/posts', [PostController::class, 'listar']);

Route::get('/posts/{id}', [PostController::class, 'buscar']);

Route::post('/posts', [PostController::class, 'alta']);

Route::put('/posts/{id}', [PostController::class, 'modificar']);

Route::patch('/posts/{id}', [PostController::class, 'semiModificar']);

Route::delete('/posts/{id}', [PostController::class, 'baja']);

Route::get('/posts/usuarios/{usuario_id}', [PostController::class, 'buscarPorUsuario']);


Route::get('/comentarios', [ComentarioController::class, 'listar']);

Route::get('/comentarios/{id}', [ComentarioController::class, 'buscar']);

Route::post('/comentarios', [ComentarioController::class, 'alta']);

Route::put('/comentarios/{id}', [ComentarioController::class, 'modificar']);

Route::patch('/comentarios/{id}', [ComentarioController::class, 'semiModificar']);

Route::delete('/comentarios/{id}', [ComentarioController::class, 'baja']);

Route::get('/comentarios/usuarios/{usuario_id}', [ComentarioController::class, 'buscarPorUsuario']);

Route::get('/comentarios/posts/{post_id}', [ComentarioController::class, 'buscarPorPost']);


Route::get('/upvotes', [UpvoteController::class, 'listar']);

Route::get('/upvotes/{id}', [UpvoteController::class, 'buscar']);

Route::post('/upvotes', [UpvoteController::class, 'alta']);

Route::put('/upvotes/{id}', [UpvoteController::class, 'modificar']);

Route::patch('/upvotes/{id}', [UpvoteController::class, 'semiModificar']);

Route::delete('/upvotes/{id}', [UpvoteController::class, 'baja']);

Route::get('/upvotes/usuarios/{usuario_id}', [UpvoteController::class, 'buscarPorUsuario']);

Route::get('/upvotes/posts/{post_id}', [UpvoteController::class, 'buscarPorPost']);
*/