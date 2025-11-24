<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pregunta extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_pregunta';
    protected $table = 'pregunta';

    protected $fillable = [
        'id_simulacro',    
        'area',            
        'enunciado',
        'tipo',            
        'respuesta_correcta',
        'explicacion',
    ];

    public function simulacro(): BelongsTo
    {
        return $this->belongsTo(Simulacro::class, 'id_simulacro', 'id_simulacro');
    }

    public function area_tematica(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'area', 'id_area');
    }

    public function tipo_pregunta(): BelongsTo
    {
        return $this->belongsTo(Tipo::class, 'tipo', 'id_tipo');
    }

    public function opciones(): HasMany
    {
        return $this->hasMany(Opcion::class, 'id_pregunta', 'id_pregunta');
    }

    public function respuesta_correcta(): BelongsTo
    {
        return $this->belongsTo(Opcion::class, 'respuesta_correcta', 'id_opcion');
    }

    public function estadistica(): HasOne
    {
        return $this->hasOne(Estadistica::class, 'id_pregunta', 'id_pregunta');
    }
}