<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tipo extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $primaryKey = 'id_tipo';
    protected $table = 'tipo';

    protected $fillable = [
        'nombre_tipo',
    ];

    public function preguntas(): HasMany
    {
        return $this->hasMany(Pregunta::class, 'tipo', 'id_tipo');
    }
}