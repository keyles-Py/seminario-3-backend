<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Estadistica extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_estadistica';
    protected $table = 'estadistica';

    protected $fillable = [
        'id_pregunta',          
        'total_respuestas',
        'respuestas_correctas',
        'porcentaje_acierto',
    ];

    public $timestamps = false; 

    protected $casts = [
        'porcentaje_acierto' => 'float', 
    ];

    public function pregunta(): BelongsTo
    {
        return $this->belongsTo(Pregunta::class, 'id_pregunta', 'id_pregunta');
    }
}