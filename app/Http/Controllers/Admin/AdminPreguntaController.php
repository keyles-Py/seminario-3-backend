<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pregunta;
use App\Models\Opcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\PreguntaResource;

class AdminPreguntaController extends Controller
{
    // Las validaciones de entrada son cruciales para ambos métodos
    private function validatePregunta(Request $request)
    {
        return $request->validate([
            'id_simulacro' => 'required|integer|exists:simulacro,id_simulacro',
            'enunciado' => 'required|string',
            'explicacion' => 'nullable|string',
            'id_area' => 'required|integer|exists:area,id_area',
            'id_tipo' => 'required|integer|exists:tipo,id_tipo',
            'opciones' => 'required|array|min:2',
            'opciones.*.identificador' => 'required|string|max:1',
            'opciones.*.texto_opcion' => 'required|string',
            // El índice de la opción correcta en el array de 'opciones'
            'respuesta_correcta_index' => 'required|integer|min:0', 
            // Opcional para PUT: si se incluye, Laravel lo ignorará si no existe en la tabla
            'opciones.*.id_opcion' => 'nullable|integer|exists:opcion,id_opcion', 
        ]);
    }

    /**
     * Endpoint: POST /api/admin/preguntas
     * Crea una nueva pregunta asociada a un simulacro existente.
     */
    public function store(Request $request)
    {
        $validatedData = $this->validatePregunta($request);

        DB::beginTransaction();

        try {
            // 1. Crear la Pregunta
            $pregunta = Pregunta::create([
                'id_simulacro' => $validatedData['id_simulacro'],
                'enunciado' => $validatedData['enunciado'],
                'explicacion' => $validatedData['explicacion'] ?? null,
                'id_area' => $validatedData['id_area'],
                'id_tipo' => $validatedData['id_tipo'],
                'respuesta_correcta' => null, // Se actualizará después
            ]);

            $opcionCorrectaId = null;

            // 2. Crear las Opciones
            foreach ($validatedData['opciones'] as $index => $opcionData) {
                $opcion = Opcion::create([
                    'id_pregunta' => $pregunta->id_pregunta,
                    'identificador' => $opcionData['identificador'],
                    'texto_opcion' => $opcionData['texto_opcion'],
                ]);

                // 3. Asignar la respuesta correcta
                if ($index === $validatedData['respuesta_correcta_index']) {
                    $opcionCorrectaId = $opcion->id_opcion;
                }
            }

            // 4. Actualizar la Pregunta con el ID de la opción correcta
            $pregunta->update(['respuesta_correcta' => $opcionCorrectaId]);

            DB::commit();

            // 5. Devolver el recurso creado (cargamos las relaciones para la respuesta)
            $pregunta->load(['opciones', 'area_tematica', 'tipo_pregunta']);
            return response()->json([
                'status' => 'success',
                'message' => 'Pregunta creada exitosamente.',
                'pregunta' => new PreguntaResource($pregunta)
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Error al crear la pregunta: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Endpoint: PUT /api/admin/preguntas/{preguntaId}
     * Actualiza una pregunta y sus opciones relacionadas.
     */
    public function update(Request $request, string $preguntaId)
    {
        $pregunta = Pregunta::findOrFail($preguntaId);
        $validatedData = $this->validatePregunta($request);

        DB::beginTransaction();

        try {
            // 1. Actualizar la Pregunta (campos principales)
            $pregunta->update([
                'id_simulacro' => $validatedData['id_simulacro'],
                'enunciado' => $validatedData['enunciado'],
                'explicacion' => $validatedData['explicacion'] ?? null,
                'id_area' => $validatedData['id_area'],
                'id_tipo' => $validatedData['id_tipo'],
            ]);

            $opcionCorrectaId = null;
            $opcionesExistentes = $pregunta->opciones->keyBy('id_opcion');
            $opcionesAActualizar = collect($validatedData['opciones']);
            $idsRecibidos = $opcionesAActualizar->pluck('id_opcion')->filter(); // IDs que vienen con la petición

            // 2. Borrar opciones que no se enviaron (o que se eliminaron)
            $pregunta->opciones()->whereNotIn('id_opcion', $idsRecibidos)->delete();

            // 3. Actualizar o Crear Opciones
            foreach ($opcionesAActualizar as $index => $opcionData) {
                $opcionId = $opcionData['id_opcion'] ?? null;
                
                // Si viene un ID, actualiza; si no, crea una nueva opción
                $opcion = Opcion::updateOrCreate(
                    ['id_opcion' => $opcionId, 'id_pregunta' => $pregunta->id_pregunta],
                    [
                        'identificador' => $opcionData['identificador'],
                        'texto_opcion' => $opcionData['texto_opcion'],
                    ]
                );

                // 4. Asignar la respuesta correcta
                if ($index === $validatedData['respuesta_correcta_index']) {
                    $opcionCorrectaId = $opcion->id_opcion;
                }
            }
            
            // 5. Actualizar la Pregunta con el nuevo ID de la opción correcta
            if ($opcionCorrectaId) {
                $pregunta->update(['respuesta_correcta' => $opcionCorrectaId]);
            } else {
                DB::rollBack();
                return response()->json(['status' => 'error', 'message' => 'Opción correcta no encontrada o no válida.'], 422);
            }

            DB::commit();

            // 6. Devolver el recurso actualizado
            $pregunta->load(['opciones', 'area_tematica', 'tipo_pregunta']);
            return response()->json([
                'status' => 'success',
                'message' => 'Pregunta actualizada exitosamente.',
                'pregunta' => new PreguntaResource($pregunta)
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Error al actualizar la pregunta: ' . $e->getMessage()], 500);
        }
    }
}