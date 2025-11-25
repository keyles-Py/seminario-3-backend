<?php

namespace App\Http\Controllers;

use App\Models\Simulacro;
use App\Models\Resultado;
use App\Models\Respuesta;
use App\Models\Estadistica;
use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\ResultadoResource;

class ResultadoController extends Controller
{
    /**
     * Endpoint: POST /api/simulacros/{simulacroId}/respuestas
     * Procesa y guarda el examen enviado por el estudiante.
     */
    public function store(Request $request, string $simulacroId)
    {
        // 1. Validar la entrada: Esperamos un array de respuestas
        $request->validate([
            'respuestas' => 'required|array',
            'respuestas.*.pregunta_id' => 'required|integer|exists:pregunta,id_pregunta',
            'respuestas.*.opcion_id' => 'required|integer|exists:opcion,id_opcion',
        ]);
        
        $usuarioId = auth()->id();
        $respuestasEnviadas = $request->input('respuestas');
        $puntaje = 0;
        $correctasCount = 0;

        // Iniciar transacción para asegurar atomicidad
        DB::beginTransaction();

        try {
            // 2. Obtener todas las preguntas y sus respuestas correctas para este simulacro
            $preguntas = Simulacro::findOrFail($simulacroId)
                                  ->preguntas()
                                  ->select('id_pregunta', 'respuesta_correcta')
                                  ->get()
                                  ->keyBy('id_pregunta');

            // 3. Crear el registro principal del Resultado
            $resultado = Resultado::create([
                'id_usuario' => $usuarioId,
                'id_simulacro' => $simulacroId,
                'fecha_realizacion' => now(),
                'puntaje' => 0, // Se actualizará al final
            ]);

            $respuestasParaGuardar = [];
            $estadisticasACalcular = [];

            // 4. Procesar las respuestas y calcular el puntaje
            foreach ($respuestasEnviadas as $respuestaData) {
                $preguntaId = $respuestaData['pregunta_id'];
                $opcionElegidaId = $respuestaData['opcion_id'];
                $pregunta = $preguntas->get($preguntaId);

                // Si la pregunta existe y la respuesta enviada coincide con la correcta
                $esCorrecta = $pregunta && $pregunta->respuesta_correcta == $opcionElegidaId;
                
                if ($esCorrecta) {
                    $puntaje += 1; // Asumiendo que cada respuesta correcta vale 1 punto
                    $correctasCount++;
                }

                // Acumular la respuesta para inserción masiva
                $respuestasParaGuardar[] = [
                    'id_resultado' => $resultado->id_resultado,
                    'id_pregunta' => $preguntaId,
                    'id_opcion' => $opcionElegidaId,
                ];

                // Acumular el recuento para la actualización de estadísticas
                $estadisticasACalcular[$preguntaId] = [
                    'total' => 1,
                    'correctas' => $esCorrecta ? 1 : 0,
                ];
            }

            // 5. Guardar las Respuestas
            Respuesta::insert($respuestasParaGuardar);

            // 6. Actualizar el Resultado principal con el puntaje final
            $resultado->update(['puntaje' => $puntaje]);

            // 7. Actualizar Estadísticas de Preguntas (Lógica simple)
            foreach ($estadisticasACalcular as $preguntaId => $counts) {
                $estadistica = Estadistica::firstOrCreate(
                    ['id_pregunta' => $preguntaId],
                    [
                        'total_respuestas' => 0,
                        'respuestas_correctas' => 0,
                        'porcentaje_acierto' => 0.00
                    ]
                );

                $total = $estadistica->total_respuestas + $counts['total'];
                $correctas = $estadistica->respuestas_correctas + $counts['correctas'];
                $porcentaje = ($correctas / $total) * 100;

                $estadistica->update([
                    'total_respuestas' => $total,
                    'respuestas_correctas' => $correctas,
                    'porcentaje_acierto' => round($porcentaje, 2)
                ]);
            }
            
            // 8. Actualizar el promedio del Estudiante
            $this->actualizarPromedioEstudiante($usuarioId);

            DB::commit();

            // 9. Devolver el resultado formateado
            return new ResultadoResource($resultado);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Error al procesar el examen: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Helper para actualizar el promedio del estudiante.
     * (Asume que solo los estudiantes pueden tener resultados)
     */
    protected function actualizarPromedioEstudiante($usuarioId)
    {
        $estudiante = Estudiante::find($usuarioId);
        
        if ($estudiante) {
            $promedio = Resultado::where('id_usuario', $usuarioId)->avg('puntaje');
            $estudiante->update(['promedio_simulacros' => round($promedio, 2)]);
        }
    }
    
    // Aquí iría el método stats() para GET /api/usuario/estadisticas
    public function stats(Request $request)
    {
        // ... Lógica para devolver estadísticas del usuario
        // Ejemplo: Resultados recientes, promedio total, etc.
        $usuarioId = auth()->id();
        $resultados = Resultado::where('id_usuario', $usuarioId)
                               ->with('simulacro')
                               ->orderBy('fecha_realizacion', 'desc')
                               ->get();
        
        return response()->json([
            'status' => 'success',
            'promedio_general' => Estudiante::find($usuarioId)->promedio_simulacros ?? 0,
            'resultados_recientes' => ResultadoResource::collection($resultados),
        ]);
    }
}