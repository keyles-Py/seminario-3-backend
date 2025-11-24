<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pregunta', function (Blueprint $table) {
            $table->increments('id_pregunta');

            // FKs
            $table->unsignedInteger('id_simulacro');
            $table->unsignedInteger('area'); // FK a Area.id_area
            $table->unsignedInteger('tipo'); // FK a Tipo.id_tipo

            $table->text('enunciado');

            $table->string('respuesta_correcta', 10)->nullable(); 
            
            $table->text('explicacion')->nullable();

            // Definición de Claves Foráneas
            $table->foreign('id_simulacro')->references('id_simulacro')->on('simulacro')->onDelete('cascade');
            $table->foreign('area')->references('id_area')->on('area');
            $table->foreign('tipo')->references('id_tipo')->on('tipo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pregunta');
    }
};
