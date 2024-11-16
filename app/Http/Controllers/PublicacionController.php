<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use App\Models\Publicacion;
use App\Http\Requests\StorePublicacionRequest;
use App\Http\Requests\UpdatePublicacionRequest;
use App\Http\Controllers\ImagenController;
use Illuminate\Support\Str;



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
        $publicaciones = Publicacion::with(['persona', 'review', 'evento'])->get();

        $publicaciones->each(function ($publicacion) {
            if ($publicacion->tipo === 'Review') {
                $publicacion->load('review');
            } elseif ($publicacion->tipo === 'Evento') {
                $publicacion->load('evento');
            }
        });

        return response()->json($publicaciones, 200)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE')
            ->header('Access-Control-Allow-Headers', 'Content-Type, X-Requested-With');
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
            $file = $request->file('archivo');
            $fileExtension = $file->getClientOriginalExtension();
            $fileName = Str::random(50) . "." . $fileExtension;
            $destinationPath = 'imagenes';
            $file->move($destinationPath, $fileName);

            $publicacion = Publicacion::create([
                'persona_id' => $request->persona_id,
                'grupo_id' => $request->grupo_id,
                'titulo' => $request->titulo,
                'contenido' => $request->contenido,
                'archivo' => $fileName,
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

    public function contarPublicaciones($personaId)
    {
        try {
            $cantidad = Publicacion::where('persona_id', $personaId)->count();

            return response()->json(['cantidad' => $cantidad], 200);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function modificar(Request $request, $id)
    {
        $publicacion = publicacion::find($id);
        if (!$publicacion) {
            $info = $this->publicacionNoEncontrada($id);
            return response()->json($info, 404);
        }

        try {
            $publicacion->titulo = $request->titulo;
            $publicacion->contenido = $request->contenido;
            $publicacion->save();
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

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
