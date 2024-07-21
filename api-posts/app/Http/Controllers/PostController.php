<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function listar()
    {
        //
    }

    public function buscar($id)
    {
        $post = Post::find($id);

        if (!$post) {
            $info = [
                'mensaje' => 'Post no encontrado',
                'status' => 404
            ];
            return response()->json($info, 404);
        }

        $info = [
            'post' => $post,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function alta(Request $request)
    {
        //
    }

    public function modificar(Request $request)
    {
        //
    }

    public function semiModificar(Request $request)
    {
        //
    }

    public function baja(Request $request, $id)
    {
        //
    }
}
