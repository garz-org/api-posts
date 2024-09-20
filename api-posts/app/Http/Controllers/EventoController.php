<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Evento;
use Exception;

class EventoController extends Controller
{
    public function eventoNoEncontrado($id)
    {
        $info = [
            'mensaje' => 'Evento no encontrado',
            'status' => 404
        ];
        return $info;
    }

    public function modificarBD($evento)
    {
        $info = [
            'mensaje' => $evento,
            'status' => 201
        ];
        return $info;
    }

    public function errorModificarBD($e)
    {
        $info = [
            'mensaje' => 'Error al intentar modificar la BD',
            'excepción' => $e,
            'status' => 500
        ];
        return $info;
    }

    public function listar()
    {
        $eventos = Evento::all();

        return response()->json($eventos, 200);
    }

    public function buscar($id)
    {
        $evento = Evento::find($id);
        if (!$evento) {
            $info = $this->eventoNoEncontrado($id);
            return response()->json($info, 404);
        }

        $info = [
            'evento' => $evento,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function alta($publicacion, Request $request)
    {
        $request->validate([
            'fecha_hora_inicio' => 'required|date',
            'fecha_hora_fin' => 'required|date|after_or_equal:fecha_hora_inicio',
        ]);

        Evento::create([
            'publicacion_id' => $publicacion->id,
            'fecha_hora_inicio' => $request->fecha_hora_inicio,
            'fecha_hora_fin' => $request->fecha_hora_fin,
        ]);

        return response()->json([
            'message' => 'Evento creado con éxito',
            'publicacion' => $publicacion,
        ], 201);
    }

    public function modificar(Request $request, $id)
    {
        $evento = Evento::find($id);
        if (!$evento) {
            $info = $this->eventoNoEncontrado($id);
            return response()->json($info, 404);
        }

        try {
            $evento->fecha_hora_inicio = $request->fecha_hora_inicio;
            $evento->fecha_hora_fin = $request->fecha_hora_fin;
            $evento->save();
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($evento);
        return response()->json($info, 201);
    }

    public function baja(Request $request, $id)
    {
        $evento = Evento::find($id);
        if (!$evento) {
            $info = $this->eventoNoEncontrado($id);
            return response()->json($info, 404);
        }

        $evento->delete();
        $info = [
            'mensaje' => 'evento eliminado',
            'status' => 201
        ];
        return response()->json($info, 201);
    }
}

