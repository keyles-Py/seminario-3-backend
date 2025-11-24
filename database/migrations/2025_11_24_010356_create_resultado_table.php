<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resultado', function (Blueprint $table) {
            $table->increments('id_resultado');
            
            // FKs
            $table->unsignedInteger('id_usuario');   // FK a Usuario
            $table->unsignedInteger('id_simulacro'); // FK a Simulacro

            $table->decimal('puntaje', 5, 2); // DECIMAL(5,2)
            $table->dateTime('fecha_realizacion'); // DATETIME

            // Definición de Claves Foráneas
            $table->foreign('id_usuario')->references('id_usuario')->on('usuario')->onDelete('cascade');
            $table->foreign('id_simulacro')->references('id_simulacro')->on('simulacro')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resultado');
    }
};
