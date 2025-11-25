<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Administrador extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $primaryKey = 'id_usuario';
    public $incrementing = false;
    protected $keyType = 'int'; 
    
    protected $table = 'administrador'; 

    protected $fillable = [
        'id_usuario',
        'permisos',
    ];

    protected $casts = [
        'permisos' => 'array', 
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function simulacros_creados(): HasMany
    {
        return $this->hasMany(Simulacro::class, 'creado_por', 'id_usuario');
    }
}