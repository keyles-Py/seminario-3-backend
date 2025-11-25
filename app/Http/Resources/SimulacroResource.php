<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SimulacroResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
public function toArray(Request $request): array
    {
        return [
            'id' => $this->id_simulacro,
            'titulo' => $this->titulo,
            'descripcion' => $this->descripcion,
            'fecha_creacion' => $this->fecha_creacion->format('Y-m-d H:i:s'),
            
            // Incluye el área temática relacionada (usando la relación Eloquent)
            'area_tematica' => [
                'id' => $this->area_tematica->id_area,
                'nombre' => $this->area_tematica->nombre_area,
            ],
            
            // Opcional: Contar cuántas preguntas tiene para mostrar un resumen
            'total_preguntas' => $this->whenCounted('preguntas'),
        ];
    }
}
