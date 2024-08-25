<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use App\Models\Interactua;
use App\Http\Requests\StoreInteractuaRequest;
use App\Http\Requests\UpdateInteractuaRequest;

class InteractuaController extends Controller
{
    public function interaccionNoEncontrada($id){
        $info = [
            'mensaje' => 'Interaccion no encontrada',
            'status' => 404
        ];
        return $info;   
    }

    public function modificarBD($interaccion){
        $info = [
            'mensaje' => $interaccion,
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
        $interacciones = Interactua::all();

        if($interacciones->isEmpty()){
            $info = [
                'mensaje' => 'No hay interacciones que mostrar',
                'status' => 200
            ];
            return response()->json($info, 200);
        }
        return response()->json($interacciones, 200);
    }

    public function buscar($id)
    {
        $interaccion = Interactua::find($id);
        if (!$interaccion) {
            $info = $this->interaccionNoEncontrada($id);
            return response()->json($info, 404);
        }

        $info = [
            'interaccion' => $interaccion,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function buscarPorPersona($persona_id)
    {
        $interacciones = Interactua::where('persona_id', $persona_id) -> get();
        if (count($interacciones) < 1) {
            $info = $this->interaccionNoEncontrada($persona_id);
            return response()->json($info, 404);
        }

        $info = [
            'interaccion' => $interacciones,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function buscarPorPublicacion($publicacion_id)
    {
        $interacciones = Interactua::where('publicacion_id', $publicacion_id) -> get();
        if (count($interacciones) < 1) {
            $info = $this->interaccionNoEncontrada($publicacion_id);
            return response()->json($info, 404);
        }

        $info = [
            'interaccion' => $interacciones,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function buscarPorinteraccion($interaccion_id)
    {
        $interacciones = Interactua::where('interaccion_id', $interaccion_id) -> get();
        if (count($interacciones) < 1) {
            $info = $this->interaccionNoEncontrada($interaccion_id);
            return response()->json($info, 404);
        }

        $info = [
            'interaccion' => $interacciones,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function alta(Request $request)
    {
        try {
            $interaccion = Interactua::create([
            'persona_id' => $request->persona_id,
            'publicacion_id' => $request->publicacion_id,
            'like' => $request->like
            ]);
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }
        
        $info = $this->modificarBD($interaccion);
        return response()->json($info, 201);
    }
}
