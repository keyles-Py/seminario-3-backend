<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuario', function (Blueprint $table) {
            // Clave Primaria
            $table->increments('id_usuario'); // INT(PK)

            // Columnas de datos
            $table->string('nombre', 100);    // VARCHAR(100)
            $table->string('correo', 100)->unique(); // VARCHAR(100)
            $table->string('password'); 
            $table->string('token', 255)->nullable(); // VARCHAR(255)
            $table->dateTime('fecha_registro');       // DATETIME
            

            $table->rememberToken(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};
