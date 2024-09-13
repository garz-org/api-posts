<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use App\Models\Publicacion;
use App\Models\Evento;
use App\Models\Review;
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
        $publicacion_id = $publicacion->id;

        if (!$publicacion) {
            $info = $this->publicacionNoEncontrada($id);
            return response()->json($info, 404);
        }

        $info = [
            'publicacion' => $publicacion,
            'status' => 200
        ];

        if ($publicacion->tipo === 'Evento') {
            $tipoPublicacion = Evento::where('publicacion_id', $publicacion_id)->first();
            return response()->json([$info,$tipoPublicacion], 200);
        }

        if ($publicacion->tipo === 'Review') {
            $tipoPublicacion = Review::where('publicacion_id', $publicacion_id)->first();
            return response()->json([$info,$tipoPublicacion], 200);
        }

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

            if ($request->tipo === 'Review') {
                $tipoPublicacion = Review::create([
                    'publicacion_id' => $publicacion->id,
                    'estrellas' => $request->estrellas,
                    'ubicacion' => $request->ubicacion,
                ]);
            }

            if ($request->tipo === 'Evento') {
                $tipoPublicacion = Evento::create([
                    'publicacion_id' => $publicacion->id,
                    'fecha_hora_inicio' => $request->fecha_hora_inicio,
                    'fecha_hora_fin' => $request->fecha_hora_fin,
                ]);
            }
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($publicacion);
        return response()->json([$info, $tipoPublicacion], 201);
    }
    
    public function modificar(Request $request, $id)
    {
        $publicacion = Publicacion::find($id);
        if (!$publicacion) {
            $info = $this->publicacionNoEncontrada($id);
            return response()->json($info, 404);
        }

        $publicacion_id = $publicacion->id;

        try {
            $publicacion->contenido = $request->contenido;
            $publicacion->url = $request->url;

            $info = $this->modificarBD($publicacion);

            if ($publicacion->tipo === 'Evento') {
                $evento = Evento::where('publicacion_id', $publicacion_id)->first();
                $evento->fecha_hora_inicio = $request->fecha_hora_inicio;
                $evento->fecha_hora_fin = $request->fecha_hora_fin;

                $publicacion->save();
                $evento->save();
                return response()->json([$info,$evento], 200);
            }
    
            if ($publicacion->tipo === 'Review') {
                $review = Review::where('publicacion_id', $publicacion_id)->first();
                $review->estrellas = $request->estrellas;
                $review->ubicacion = $request->ubicacion;

                $publicacion->save();
                $review->save();
                return response()->json([$info,$review], 200);
            }
            $publicacion->save();
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }  
        return response()->json($info, 201);
    }

    public function semiModificar(Request $request, $id)
    {
        $publicacion = Publicacion::find($id);
        if (!$publicacion) {
            $info = $this->publicacionNoEncontrada($id);
            return response()->json($info, 404);
        }

        $publicacion_id = $publicacion->id;

        if ($request->has('contenido')) 
            $publicacion->contenido = $request->contenido;

        if ($request->has('url')) 
            $publicacion->url = $request->url;

        $publicacion->save();
        $info = $this->modificarBD($publicacion);

        if ($publicacion->tipo === 'Evento'){
            $evento = Evento::where('publicacion_id', $publicacion_id)->first();
            
            if ($request->has('fecha_hora_inicio'))
                $evento->fecha_hora_inicio = $request->fecha_hora_inicio;

            if ($request->has('fecha_hora_fin'))
                $evento->fecha_hora_fin = $request->fecha_hora_fin;  

            $evento->save();
            return response()->json([$info,$evento], 200);
        }

        if ($publicacion->tipo === 'Review'){
            $review = Review::where('publicacion_id', $publicacion_id)->first();
            
            if ($request->has('estrellas'))
                $review->estrellas = $request->estrellas;

            if ($request->has('ubicacion'))
                $review->ubicacion = $request->ubicacion;  

            $review->save();
            return response()->json([$info,$review], 200);
        }

        return response()->json($info, 201);
    }

    public function baja(Request $request, $id)
    {
        $publicacion = Publicacion::find($id);
        if (!$publicacion) {
            $info = $this->publicacionNoEncontrada($id);
            return response()->json($info, 404);
        }
        
        $publicacion_id = $publicacion->id;

        $publicacion->delete();
        $info = [
            'mensaje' => 'Publicacion eliminada',
            'status' => 201
        ];

        if ($publicacion->tipo === 'Evento'){
            $evento = Evento::where('publicacion_id', $publicacion_id)->first();
            $evento->delete();
        }

        if ($publicacion->tipo === 'Review'){
            $review = Review::where('publicacion_id', $publicacion_id)->first();
            $review->delete();
        }

        return response()->json($info, 201);
    }
}
