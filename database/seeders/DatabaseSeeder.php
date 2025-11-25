<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Usuario;
use App\Models\Estudiante;
use App\Models\Administrador;
use App\Models\Area;
use App\Models\Tipo;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Catálogo: Áreas
            $area1 = Area::create(['nombre_area' => 'Matemáticas']);
            $area2 = Area::create(['nombre_area' => 'Lenguaje y Comunicación']);
            
            // 2. Catálogo: Tipos de Pregunta
            Tipo::create(['nombre_tipo' => 'Opción Múltiple']);
            Tipo::create(['nombre_tipo' => 'Respuesta Abierta']);

            // 3. Crear Usuario Administrador
            $adminUser = Usuario::create([
                'nombre' => 'Admin Global',
                'correo' => 'admin@test.com',
                'password' => Hash::make('password'), // Contraseña: password
                'fecha_registro' => now(),
            ]);
            Administrador::create([
                'id_usuario' => $adminUser->id_usuario,
                'permisos' => json_encode(['full_access' => true]),
            ]);

            // 4. Crear Usuario Estudiante
            $studentUser = Usuario::create([
                'nombre' => 'Estudiante de Prueba',
                'correo' => 'student@test.com',
                'password' => Hash::make('password'), // Contraseña: password
                'fecha_registro' => now(),
            ]);
            Estudiante::create([
                'id_usuario' => $studentUser->id_usuario,
                'grado' => '10° Grado',
                'promedio_simulacros' => 0.00,
            ]);
            
            // (Opcional) Aquí puedes añadir lógica para crear un Simulacro de prueba completo
        });
    }
}
