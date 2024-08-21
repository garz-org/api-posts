<?php

namespace App\Http\Controllers;

use App\Models\Upvote;
use Exception;
use Illuminate\Http\Request;

class UpvoteController extends Controller
{
    public function upvoteNoEncontrado(){
        $info = [
            'mensaje' => 'Upvote no encontrado',
            'status' => 404
        ];
        return $info;   
    }

    public function modificarBD($upvote){
        $info = [
            'mensaje' => $upvote,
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
        $upvotes = Upvote::all();

        if($upvotes->isEmpty()){
            $info = [
                'mensaje' => 'No hay Upvotes que mostrar',
                'status' => 200
            ];
            return response()->json($info, 200);
        }
        return response()->json($upvotes, 200);
    }

    /*
    public function buscar($id)
    {
        $upvote = Upvote::find($id);
        if (!$upvote) {
            $info = $this->upvoteNoEncontrado();
            return response()->json($info, 404);
        }

        $info = [
            'upvote' => $upvote,
            'status' => 200
        ];
        return response()->json($info, 200);
    }
    */

    public function buscarPorUsuario($usuario_id)
    {
        $upvotes = Upvote::where('usuario_id', $usuario_id) -> get();
        if (count($upvotes) < 1) {
            $info = $this->upvoteNoEncontrado();
            return response()->json($info, 404);
        }

        $info = [
            'upvote' => $upvotes,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function buscarPorPost($post_id)
    {
        $upvotes = Upvote::where('post_id', $post_id) -> get();
        if (count($upvotes) < 1) {
            $info = $this->upvoteNoEncontrado();
            return response()->json($info, 404);
        }

        $info = [
            'Upvote' => $upvotes,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function alta(Request $request)
    {
        try {
            $upvote = Upvote::create([
            'upvote' => $request->upvote,
            'usuario_id' => $request->usuario_id,
            'post_id' => $request->post_id
            ]);
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }
        
        $info = $this->modificarBD($upvote);
        return response()->json($info, 201);
    }

    /*
    public function modificar(Request $request, $usuario_id, $post_id)
    {
        $upvote = Upvote::find($usuario_id, $post_id);
        if (!$upvote) {
            $info = $this->upvoteNoEncontrado();
            return response()->json($info, 404);
        }

        try {
            $upvote->upvote = $request->upvote;
            $upvote->save();
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($upvote);
        return response()->json($info, 201);
    }

    public function semiModificar(Request $request, $id)
    {
        $upvote = Upvote::find($id);
        if (!$upvote) {
            $info = $this->upvoteNoEncontrado();
            return response()->json($info, 404);
        }

        if ($request->has('contenido')) 
            $upvote->upvote = $request->upvote;

        $upvote->save();

        $info = $this->modificarBD($upvote);
        return response()->json($info, 201);
    }

    public function baja(Request $request, $id)
    {
        $upvote = Upvote::find($id);
        if (!$upvote) {
            $info = $this->upvoteNoEncontrado();
            return response()->json($info, 404);
        }
        
        $upvote->delete();
        $info = [
            'mensaje' => 'Upvote eliminado',
            'status' => 201
        ];
        return response()->json($info, 201);
    }
    */
}
