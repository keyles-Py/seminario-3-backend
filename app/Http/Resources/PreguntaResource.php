<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PreguntaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isAdmin = auth()->check() && auth()->user()->administrador;
        
        return [
            'id' => $this->id_pregunta,
            'simulacro_id' => $this->id_simulacro,
            'enunciado' => $this->enunciado,
            'explicacion' => $this->explicacion,
            
            'tipo' => new TipoResource($this->whenLoaded('tipo_pregunta')),
            'area' => new AreaResource($this->whenLoaded('area_tematica')),
            
            'opciones' => OpcionResource::collection($this->whenLoaded('opciones')),
            
            'respuesta_correcta_id' => $this->when($isAdmin, $this->respuesta_correcta),
        ];
    }
}
