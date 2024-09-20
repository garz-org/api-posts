<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use App\Models\Publicacion;
use App\Http\Requests\StorePublicacionRequest;
use App\Http\Requests\UpdatePublicacionRequest;

class PublicacionController extends Controller
{
    public function publicacionNoEncontrada($id)
    {
        $info = [
            'mensaje' => 'Publicacion no encontrada',
            'status' => 404
        ];
        return $info;
    }

    public function modificarBD($publicacion)
    {
        $info = [
            'mensaje' => $publicacion,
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
        $publicaciones = Publicacion::all();

        if ($publicaciones->isEmpty()) {
            $info = [
                'mensaje' => 'No hay publicaciones que mostrar',
                'status' => 200
            ];
            return response()->json($info, 200);
        }
        return response()->json($publicaciones, 200);
    }

    public function buscar($id)
    {
        $publicacion = Publicacion::find($id);
        if (!$publicacion) {
            $info = $this->publicacionNoEncontrada($id);
            return response()->json($info, 404);
        }

        $info = [
            'publicacion' => $publicacion,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function buscarPorPersona($persona_id)
    {
        $publicaciones = Publicacion::where('persona_id', $persona_id)->get();
        if (count($publicaciones) < 1) {
            $info = $this->publicacionNoEncontrada($persona_id);
            return response()->json($info, 404);
        }

        $info = [
            'publicacion' => $publicaciones,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function alta(Request $request)
    {
        try {
            $publicacion = Publicacion::create([
                'persona_id' => $request->persona_id,
                'contenido' => $request->contenido,
                'url' => $request->url,
                'tipo' => $request->tipo,
            ]);

            if ($request->tipo === 'Evento') {
                return app(EventoController::class)->alta($publicacion, $request);
            }

            if ($request->tipo === 'Review') {
                return app(ReviewController::class)->alta($publicacion, $request);
            }

        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($publicacion);
        return response()->json($info, 201);
    }

    public function modificar(Request $request, $id)
    {
        $publicacion = publicacion::find($id);
        if (!$publicacion) {
            $info = $this->publicacionNoEncontrada($id);
            return response()->json($info, 404);
        }

        try {
            $publicacion->contenido = $request->contenido;
            $publicacion->url = $request->url;
            $publicacion->tipo = $request->tipo;
            $publicacion->save();
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($publicacion);
        return response()->json($info, 201);
    }

    public function semiModificar(Request $request, $id)
    {
        $publicacion = Publicacion::find($id);
        if (!$publicacion) {
            $info = $this->publicacionNoEncontrada($id);
            return response()->json($info, 404);
        }

        if ($request->has('contenido'))
            $publicacion->contenido = $request->contenido;

        if ($request->has('url'))
            $publicacion->url = $request->url;

        if ($request->has('tipo'))
            $publicacion->tipo = $request->tipo;

        $publicacion->save();

        $info = $this->modificarBD($publicacion);
        return response()->json($info, 201);
    }

    public function baja(Request $request, $id)
    {
        $publicacion = Publicacion::find($id);
        if (!$publicacion) {
            $info = $this->publicacionNoEncontrada($id);
            return response()->json($info, 404);
        }

        $publicacion->delete();
        $info = [
            'mensaje' => 'Publicacion eliminada',
            'status' => 201
        ];
        return response()->json($info, 201);
    }
}
