<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('respuesta', function (Blueprint $table) {
            $table->increments('id_respuesta');
            
            // FKs
            $table->unsignedInteger('id_resultado');
            $table->unsignedInteger('id_pregunta');
            $table->unsignedInteger('id_opcion'); // La opción que el estudiante eligió

            // Definición de Claves Foráneas
            $table->foreign('id_resultado')->references('id_resultado')->on('resultado')->onDelete('cascade');
            $table->foreign('id_pregunta')->references('id_pregunta')->on('pregunta')->onDelete('cascade');
            $table->foreign('id_opcion')->references('id_opcion')->on('opcion')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('respuesta');
    }
};
