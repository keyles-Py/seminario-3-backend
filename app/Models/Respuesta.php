<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Respuesta extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_respuesta';
    protected $table = 'respuesta';

    protected $fillable = [
        'id_resultado',  
        'id_pregunta',   
        'id_opcion',     
    ];
 
    public $timestamps = false; 

    public function resultado(): BelongsTo
    {
        return $this->belongsTo(Resultado::class, 'id_resultado', 'id_resultado');
    }

    public function pregunta(): BelongsTo
    {
        return $this->belongsTo(Pregunta::class, 'id_pregunta', 'id_pregunta');
    }

    public function opcion_elegida(): BelongsTo
    {
        return $this->belongsTo(Opcion::class, 'id_opcion', 'id_opcion');
    }

    // --- Lógica de Negocio (Helpers) ---
    public function esCorrecta(): bool
    {
        $correctaId = $this->pregunta->respuesta_correcta; 
        
        return $this->id_opcion === $correctaId;
    }
}