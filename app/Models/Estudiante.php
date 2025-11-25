<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Estudiante extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $primaryKey = 'id_usuario';
    public $incrementing = false;
    protected $keyType = 'int';
    
    protected $table = 'estudiante'; 

    protected $fillable = [
        'id_usuario',
        'grado',
        'promedio_simulacros',
    ];

    protected $casts = [
        'promedio_simulacros' => 'float',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function resultados(): HasMany
    {
        return $this->hasMany(Resultado::class, 'id_usuario', 'id_usuario');
    }
}