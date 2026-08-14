<?php

namespace App\Http\Controllers;

use App\Models\Ponente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PonenteController extends Controller
{
    /**
     * Mostrar todos los ponentes.
     */
    public function index()
    {
        return response()->json([
            'ponentes' => Ponente::all(),
            'status' => 200
        ]);
    }

    /**
     * Crear un nuevo ponente.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required',
            'biografia' => 'nullable',
            'especialidad' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Datos inválidos',
                'errors' => $validator->errors(),
                'status' => 400
            ], 400);
        }

        $ponente = Ponente::create($request->all());

        return response()->json([
            'ponente' => $ponente,
            'status' => 201
        ], 201);
    }

    /**
     * Mostrar un ponente específico.
     */
    public function show($id)
    {
        $ponente = Ponente::find($id);

        if (!$ponente) {
            return response()->json([
                'message' => 'Ponente no encontrado',
                'status' => 404
            ], 404);
        }

        return response()->json([
            'ponente' => $ponente,
            'status' => 200
        ]);
    }

    /**
     * Actualizar un ponente.
     */
    public function update(Request $request, $id)
    {
        $ponente = Ponente::find($id);

        if (!$ponente) {
            return response()->json([
                'message' => 'Ponente no encontrado',
                'status' => 404
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'required',
            'biografia' => 'nullable',
            'especialidad' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Datos inválidos',
                'errors' => $validator->errors(),
                'status' => 400
            ], 400);
        }

        $ponente->update($request->all());

        return response()->json([
            'message' => 'Ponente actualizado correctamente',
            'ponente' => $ponente,
            'status' => 200
        ], 200);
    }

    /**
     * Eliminar un ponente.
     */
    public function destroy($id)
    {
        $ponente = Ponente::find($id);

        if (!$ponente) {
            return response()->json([
                'message' => 'Ponente no encontrado',
                'status' => 404
            ], 404);
        }

        $ponente->delete();

        return response()->json([
            'message' => 'Ponente eliminado correctamente',
            'status' => 200
        ], 200);
    }
}