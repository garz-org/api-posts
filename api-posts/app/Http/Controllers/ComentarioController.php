<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use Exception;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
   
    public function comentarioNoEncontrado($id){
        $info = [
            'mensaje' => 'Comentario no encontrado',
            'status' => 404
        ];
        return $info;   
    }

    public function modificarBD($comentario){
        $info = [
            'mensaje' => $comentario,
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
        $comentarios = Comentario::all();

        if($comentarios->isEmpty()){
            $info = [
                'mensaje' => 'No hay comentarios que mostrar',
                'status' => 200
            ];
            return response()->json($info, 200);
        }
        return response()->json($comentarios, 200);
    }

    public function buscar($id)
    {
        $comentario = Comentario::find($id);
        if (!$comentario) {
            $info = $this->comentarioNoEncontrado($id);
            return response()->json($info, 404);
        }

        $info = [
            'comentario' => $comentario,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function buscarPorUsuario($usuario_id)
    {
        $comentarios = Comentario::where('usuario_id', $usuario_id) -> get();
        if (count($comentarios) < 1) {
            $info = $this->comentarioNoEncontrado($usuario_id);
            return response()->json($info, 404);
        }

        $info = [
            'comentario' => $comentarios,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function buscarPorPost($post_id)
    {
        $comentarios = Comentario::where('post_id', $post_id) -> get();
        if (count($comentarios) < 1) {
            $info = $this->comentarioNoEncontrado($post_id);
            return response()->json($info, 404);
        }

        $info = [
            'comentario' => $comentarios,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function alta(Request $request)
    {
        try {
            $comentario = Comentario::create([
            'contenido' => $request->contenido,
            'usuario_id' => $request->usuario_id,
            'post_id' => $request->post_id
            ]);
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }
        
        $info = $this->modificarBD($comentario);
        return response()->json($info, 201);
    }

    public function modificar(Request $request, $id)
    {
        $comentario = Comentario::find($id);
        if (!$comentario) {
            $info = $this->comentarioNoEncontrado($id);
            return response()->json($info, 404);
        }

        try {
            $comentario->contenido = $request->contenido;
            $comentario->save();
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($comentario);
        return response()->json($info, 201);
    }

    public function semiModificar(Request $request, $id)
    {
        $comentario = Comentario::find($id);
        if (!$comentario) {
            $info = $this->comentarioNoEncontrado($id);
            return response()->json($info, 404);
        }

        if ($request->has('contenido')) 
            $comentario->contenido = $request->contenido;

        $comentario->save();

        $info = $this->modificarBD($comentario);
        return response()->json($info, 201);
    }

    public function baja(Request $request, $id)
    {
        $comentario = Comentario::find($id);
        if (!$comentario) {
            $info = $this->comentarioNoEncontrado($id);
            return response()->json($info, 404);
        }
        
        $comentario->delete();
        $info = [
            'mensaje' => 'Comentario eliminado',
            'status' => 201
        ];
        return response()->json($info, 201);
    }
}
