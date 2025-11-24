<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('administrador', function (Blueprint $table) {
            $table->unsignedInteger('id_usuario')->primary();

            // Columnas de datos
            $table->json('permisos')->nullable(); // JSON/TEXT

            // Clave Foránea
            $table->foreign('id_usuario')
                  ->references('id_usuario')->on('usuario')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('administrador');
    }
};
