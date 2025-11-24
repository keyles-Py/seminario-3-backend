<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Simulacro extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_simulacro';
    protected $table = 'simulacro';

    protected $fillable = [
        'creado_por', 
        'area',       
        'titulo',
        'descripcion',
        'fecha_creacion',
    ];

    protected $casts = [
        'fecha_creacion' => 'datetime',
    ];

    public function creador(): BelongsTo
    {
        return $this->belongsTo(Administrador::class, 'creado_por', 'id_usuario');
    }

    public function area_tematica(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'area', 'id_area');
    }

    public function preguntas(): HasMany
    {
        return $this->hasMany(Pregunta::class, 'id_simulacro', 'id_simulacro');
    }

    public function resultados(): HasMany
    {
        return $this->hasMany(Resultado::class, 'id_simulacro', 'id_simulacro');
    }
}