<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('simulacro', function (Blueprint $table) {
            $table->increments('id_simulacro');

            // FK a Administrador.id_usuario (INT)
            $table->unsignedInteger('creado_por'); 
            // FK a Area.id_area (INT)
            $table->unsignedInteger('area');

            $table->string('titulo', 100);
            $table->text('descripcion');
            $table->dateTime('fecha_creacion');

            // Definición de Claves Foráneas
            $table->foreign('creado_por')->references('id_usuario')->on('administrador')->onDelete('cascade');
            $table->foreign('area')->references('id_area')->on('area');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simulacro');
    }
};
