<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resultado extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_resultado';
    protected $table = 'resultado'; 

    protected $fillable = [
        'id_usuario',   
        'id_simulacro', 
        'puntaje',
        'fecha_realizacion',
    ];

    protected $casts = [
        'puntaje' => 'float', 
        'fecha_realizacion' => 'datetime',
    ];

    public function estudiante(): BelongsTo
    {
        return $this->belongsTo(Estudiante::class, 'id_usuario', 'id_usuario');
    }

    public function simulacro(): BelongsTo
    {
        return $this->belongsTo(Simulacro::class, 'id_simulacro', 'id_simulacro');
    }

    public function respuestas(): HasMany
    {
        return $this->hasMany(Respuesta::class, 'id_resultado', 'id_resultado');
    }
}