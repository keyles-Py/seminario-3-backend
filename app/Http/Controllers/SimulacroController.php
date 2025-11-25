<?php

namespace App\Http\Controllers;

use App\Models\Simulacro;
use App\Http\Resources\SimulacroResource;
use Illuminate\Http\Request;

class SimulacroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $simulacros = Simulacro::with('area_tematica')
                              ->withCount('preguntas') // Añade el campo 'preguntas_count'
                              ->get();
        
        // Devolvemos la colección de modelos usando el Resource para formatearlos
        return SimulacroResource::collection($simulacros);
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
        $simulacro = Simulacro::with([
            'area_tematica',
            'preguntas.opciones',
            'preguntas.tipo_pregunta'
        ])->findOrFail($simulacroId); // Falla con 404 si no existe

        return new SimulacroResource($simulacro);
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
