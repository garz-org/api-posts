<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use Exception;

class ReviewController extends Controller
{
    public function reviewNoEncontrada($id)
    {
        $info = [
            'mensaje' => 'Review no encontrada',
            'status' => 404
        ];
        return $info;
    }

    public function modificarBD($review)
    {
        $info = [
            'mensaje' => $review,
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
        $reviews = Review::all();

        return response()->json($reviews, 200);
    }

    public function buscar($id)
    {
        $review = Review::find($id);
        if (!$review) {
            $info = $this->reviewNoEncontrada($id);
            return response()->json($info, 404);
        }

        $info = [
            'evento' => $review,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function alta($publicacion, Request $request)
    {
        $request->validate([
            'estrellas' => 'required|integer|between:1,5',
            'ubicacion' => 'required|string|max:255',
        ]);

        Review::create([
            'publicacion_id' => $publicacion->id,
            'estrellas' => $request->estrellas,
            'ubicacion' => $request->ubicacion,
        ]);

        return response()->json([
            'mensaje' => 'Review creada con éxito',
            'publicacion' => $publicacion,
        ], 201);
    }

    public function modificar(Request $request, $id)
    {
        $review = Review::find($id);
        if (!$review) {
            $info = $this->reviewNoEncontrada($id);
            return response()->json($info, 404);
        }

        try {
            $review->estrellas = $request->estrellas;
            $review->ubicacion = $request->ubicacion;
            $review->save();
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($review);
        return response()->json($info, 201);
    }

    public function baja(Request $request, $id)
    {
        $review = Review::find($id);
        if (!$review) {
            $info = $this->reviewNoEncontrada($id);
            return response()->json($info, 404);
        }

        $review->delete();
        $info = [
            'mensaje' => 'review eliminada',
            'status' => 201
        ];
        return response()->json($info, 201);
    }
}
