<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use App\Http\Requests\StoreComentarioRequest;
use App\Http\Requests\UpdateComentarioRequest;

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

    public function buscarPorPersona($persona_id)
    {
        $comentarios = Comentario::where('persona_id', $persona_id) -> get();
        if (count($comentarios) < 1) {
            $info = $this->comentarioNoEncontrado($persona_id);
            return response()->json($info, 404);
        }

        $info = [
            'comentario' => $comentarios,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function buscarPorPublicacion($publicacion_id)
    {
        $comentarios = Comentario::where('publicacion_id', $publicacion_id) -> get();
        if (count($comentarios) < 1) {
            $info = $this->comentarioNoEncontrado($publicacion_id);
            return response()->json($info, 404);
        }

        $info = [
            'comentario' => $comentarios,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function buscarPorComentario($comentario_id)
    {
        $comentarios = Comentario::where('comentario_id', $comentario_id) -> get();
        if (count($comentarios) < 1) {
            $info = $this->comentarioNoEncontrado($comentario_id);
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
            'publicacion_id' => $request->publicacion_id,
            'persona_id' => $request->persona_id,
            'comentario_id' => $request->persona_id,
            'contenido' => $request->contenido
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
            $comentario->publicacion_id = $request->publicacion_id;
            $comentario->persona_id = $request->persona_id;
            $comentario->comentario_id = $request->comentario_id;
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

        if ($request->has('publicacion_id')) 
            $comentario->publicacion_id = $request->publicacion_id;

        if ($request->has('persona_id')) 
            $comentario->persona_id = $request->persona_id;

        if ($request->has('comentario_id')) 
            $comentario->comentario_id = $request->comentario_id;

        if ($request->has('contenido')) 
            $comentario->contenido = $request->contenido;

        $comentario->save();

        $info = $this->modificarBD($comentario);
        return response()->json($info, 201);
    }

    public function baja(Request $request, $id)
    {
        $comentario = comentario::find($id);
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
