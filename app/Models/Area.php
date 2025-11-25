<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $primaryKey = 'id_area';
    protected $table = 'area';

    protected $fillable = [
        'nombre_area',
    ];

    public function simulacros(): HasMany
    {
        return $this->hasMany(Simulacro::class, 'area', 'id_area');
    }

    public function preguntas(): HasMany
    {
        return $this->hasMany(Pregunta::class, 'area', 'id_area');
    }
}