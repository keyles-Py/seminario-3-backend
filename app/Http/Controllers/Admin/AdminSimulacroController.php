<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Simulacro;
use App\Models\Pregunta;
use App\Models\Opcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\SimulacroResource; // Reutilizamos el Resource

class AdminSimulacroController extends Controller
{
    /**
     * Endpoint: POST /api/admin/simulacros
     * Crea un nuevo simulacro con sus preguntas y opciones.
     */
    public function store(Request $request)
    {
        // 1. Validar datos principales del Simulacro
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'id_area' => 'required|integer|exists:area_tematica,id_area',
            'preguntas' => 'required|array|min:1',
            'preguntas.*.enunciado' => 'required|string',
            'preguntas.*.id_tipo' => 'required|integer|exists:tipo_pregunta,id_tipo',
            'preguntas.*.opciones' => 'required|array|min:2',
            'preguntas.*.opciones.*.identificador' => 'required|string|max:1',
            'preguntas.*.opciones.*.texto_opcion' => 'required|string',
            'preguntas.*.respuesta_correcta_index' => 'required|integer', // Index de la opción correcta en el array 'opciones'
        ]);

        // Iniciar transacción de base de datos
        DB::beginTransaction();

        try {
            // 2. Crear el registro del Simulacro
            $simulacro = Simulacro::create([
                'titulo' => $request->titulo,
                'descripcion' => $request->descripcion,
                'id_area' => $request->id_area,
                'fecha_creacion' => now(),
            ]);

            // 3. Procesar y crear cada Pregunta y sus Opciones
            foreach ($request->preguntas as $index => $preguntaData) {
                
                // 3.1. Crear la Pregunta asociada al Simulacro
                $pregunta = Pregunta::create([
                    'id_simulacro' => $simulacro->id_simulacro,
                    'enunciado' => $preguntaData['enunciado'],
                    'id_tipo' => $preguntaData['id_tipo'],
                    'explicacion' => $preguntaData['explicacion'] ?? null,
                    'respuesta_correcta' => null, // Se llenará más tarde con el ID de la opción
                ]);
                
                $opcionesCreadas = [];
                $opcionCorrectaId = null;
                
                // 3.2. Crear las Opciones para la Pregunta
                foreach ($preguntaData['opciones'] as $opcionIndex => $opcionData) {
                    $opcion = Opcion::create([
                        'id_pregunta' => $pregunta->id_pregunta,
                        'identificador' => $opcionData['identificador'],
                        'texto_opcion' => $opcionData['texto_opcion'],
                    ]);
                    
                    // 3.3. Determinar y guardar el ID de la Opción Correcta
                    if ($opcionIndex === (int)$preguntaData['respuesta_correcta_index']) {
                        $opcionCorrectaId = $opcion->id_opcion;
                    }
                    
                    $opcionesCreadas[] = $opcion;
                }
                
                // 3.4. Finalizar la Pregunta, actualizando la respuesta_correcta con el ID real
                if ($opcionCorrectaId) {
                    $pregunta->update(['respuesta_correcta' => $opcionCorrectaId]);
                } else {
                    // Si no se encuentra la respuesta correcta, revertir
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => "La pregunta #{$pregunta->id_pregunta} no tiene una respuesta correcta válida."
                    ], 422);
                }
            }

            // 4. Confirmar la transacción
            DB::commit();

            // 5. Devolver el recurso creado
            $simulacro->load(['area_tematica', 'preguntas']);
            return response()->json([
                'status' => 'success',
                'message' => 'Simulacro creado exitosamente con todas sus preguntas.',
                'simulacro' => new SimulacroResource($simulacro)
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Error al crear el simulacro: ' . $e->getMessage()
            ], 500);
        }
    }
}