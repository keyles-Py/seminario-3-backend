<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opcion extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_opcion';
    protected $table = 'opcion';

    protected $fillable = [
        'id_pregunta',    
        'texto_opcion',
        'identificador',  
    ];

    public function pregunta(): BelongsTo
    {
        return $this->belongsTo(Pregunta::class, 'id_pregunta', 'id_pregunta');
    }

    public function respuestas(): HasMany
    {
        return $this->hasMany(Respuesta::class, 'id_opcion', 'id_opcion');
    }

    public function es_respuesta_correcta(): HasMany
    {
        return $this->hasMany(Pregunta::class, 'respuesta_correcta', 'id_opcion');
    }
}