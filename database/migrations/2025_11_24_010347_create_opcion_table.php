<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('opcion', function (Blueprint $table) {
            $table->increments('id_opcion');
            
            // FK a Pregunta
            $table->unsignedInteger('id_pregunta');

            $table->text('texto_opcion');
            $table->string('identificador', 10); 

            // Definición de Clave Foránea
            $table->foreign('id_pregunta')->references('id_pregunta')->on('pregunta')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opcion');
    }
};
