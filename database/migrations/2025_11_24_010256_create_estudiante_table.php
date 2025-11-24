<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estudiante', function (Blueprint $table) {
            $table->unsignedInteger('id_usuario')->primary(); // INT(PK), sin autoincremento

            // Columnas de datos
            $table->string('grado', 20);                  // VARCHAR(20)
            $table->decimal('promedio_simulacros', 4, 2); // DECIMAL(4,2)

            // Clave Foránea
            $table->foreign('id_usuario')
                  ->references('id_usuario')->on('usuario')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estudiante');
    }
};
