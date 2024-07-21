<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Exists;

class PostController extends Controller
{

    public function postNoEncontrado($id){
        $info = [
            'mensaje' => 'Post no encontrado',
            'status' => 404
        ];
        return $info;   
    }

    public function modificarBD($post){
        $info = [
            'mensaje' => $post,
            'status' => 201
        ];
        return $info;
    }

    public function errorModificarBD($e){
        $info = [
            'mensaje' => 'Error al intentar modificar la BD',
            'excepción' => $e,
            'status' => 500
        ];
        return $info;
    }

    public function listar()
    {
        $posts = Post::all();

        if($posts->isEmpty()){
            $info = [
                'mensaje' => 'No hay posts que mostrar',
                'status' => 200
            ];
            return response()->json($info, 200);
        }
        return response()->json($posts, 200);
    }

    public function buscar($id)
    {
        $post = Post::find($id);
        if (!$post) {
            $info = $this->postNoEncontrado($id);
            return response()->json($info, 404);
        }

        $info = [
            'post' => $post,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function buscarPorUsuario($usuario_id)
    {
        $posts = Post::where('usuario_id', $usuario_id) -> get();
        if (count($posts) < 1) {
            $info = $this->postNoEncontrado($usuario_id);
            return response()->json($info, 404);
        }

        $info = [
            'post' => $posts,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function alta(Request $request)
    {
        try {
            $post = Post::create([
            'contenido' => $request->contenido,
            'publico' => $request->publico,
            'usuario_id' => $request->usuario_id
            ]);
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }
        
        $info = $this->modificarBD($post);
        return response()->json($info, 201);
    }

    public function modificar(Request $request, $id)
    {
        $post = Post::find($id);
        if (!$post) {
            $info = $this->postNoEncontrado($id);
            return response()->json($info, 404);
        }

        try {
            $post->contenido = $request->contenido;
            $post->publico = $request->publico;
            $post->save();
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($post);
        return response()->json($info, 201);
    }

    public function semiModificar(Request $request, $id)
    {
        $post = Post::find($id);
        if (!$post) {
            $info = $this->postNoEncontrado($id);
            return response()->json($info, 404);
        }

        if ($request->has('contenido')) 
            $post->contenido = $request->contenido;

        if ($request->has('publico')) 
            $post->publico = $request->publico;

        $post->save();

        $info = $this->modificarBD($post);
        return response()->json($info, 201);
    }

    public function baja(Request $request, $id)
    {
        $post = Post::find($id);
        if (!$post) {
            $info = $this->postNoEncontrado($id);
            return response()->json($info, 404);
        }
        
        $post->delete();
        $info = [
            'mensaje' => 'Post eliminado',
            'status' => 201
        ];
        return response()->json($info, 201);
    }
}
