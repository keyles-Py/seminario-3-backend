<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('estadistica', function (Blueprint $table) {
            $table->increments('id_estadistica');
            
            // FK
            $table->unsignedInteger('id_pregunta')->unique(); // Unique, ya que es 1:1 con Pregunta

            // Columnas de datos
            $table->integer('total_respuestas');
            $table->integer('respuestas_correctas');
            $table->decimal('porcentaje_acierto', 5, 2); // DECIMAL(5,2)

            // Definición de Clave Foránea
            $table->foreign('id_pregunta')->references('id_pregunta')->on('pregunta')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estadistica');
    }
};
