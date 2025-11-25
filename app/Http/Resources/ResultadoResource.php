<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResultadoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id_resultado,
            'simulacro_id' => $this->id_simulacro,
            'puntaje_obtenido' => $this->puntaje,
            'fecha_realizacion' => $this->fecha_realizacion->format('Y-m-d H:i:s'),
            
            // Opcional: Nombre del simulacro, si se carga con Eager Loading
            'simulacro' => $this->whenLoaded('simulacro', function () {
                return $this->simulacro->titulo;
            }),
            
            // Opcional: Detalle de las respuestas (si se cargan)
            'respuestas_detalles' => RespuestaResource::collection($this->whenLoaded('respuestas')),
        ];
    }
}
