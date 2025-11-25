<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BancoPreguntasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $preguntas = Pregunta::with(['opciones', 'area_tematica', 'tipo_pregunta'])
                            ->paginate(15); // Paginación para eficiencia
        
        // 2. Devolver la colección formateada con PreguntaResource
        return PreguntaResource::collection($preguntas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pregunta = Pregunta::with(['opciones', 'area_tematica', 'tipo_pregunta'])
                            ->findOrFail($preguntaId);

        // Devolver una única instancia formateada
        return new PreguntaResource($pregunta);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
