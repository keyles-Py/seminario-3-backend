<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SimulacroController;
use App\Http\Controllers\ResultadoController;
use App\Http\Controllers\BancoPreguntasController;
use App\Http\Controllers\Admin\AdminSimulacroController;
use App\Http\Controllers\Admin\AdminPreguntaController;

Route::prefix('auth')->controller(LoginController::class)->group(function () {
    // Endpoint: POST /api/auth/register
    Route::post('register', 'register');//funciona
    
    // Endpoint: POST /api/auth/login
    Route::post('login', 'login');//funciona
});

Route::middleware('auth:sanctum')->group(function () {
    
    // Rutas para Simulacros y Resultados (Estudiante)
    
    // Endpoint: GET /api/simulacros (Listar simulacros disponibles)
    Route::get('/simulacros', [SimulacroController::class, 'index']);//funciona
    
    // Endpoint: GET /api/simulacros/{simulacroId} (Ver detalles del simulacro)
    Route::get('/simulacros/{simulacroId}', [SimulacroController::class, 'show']);
    
    // Endpoint: POST /api/simulacros/{simulacroId}/respuestas (Enviar las respuestas y generar resultado)
    Route::post('/simulacros/{simulacroId}/respuestas', [ResultadoController::class, 'store']);
    

    // Rutas de Usuario y Estadísticas
    
    // Endpoint: GET /api/usuario/estadisticas (Estadísticas generales del estudiante)
    Route::get('/usuario/estadisticas', [ResultadoController::class, 'stats']);
    //Funciona
    
    // Rutas para Banco de Preguntas (Estudio)
    
    // Endpoint: GET /api/banco-preguntas (Listar preguntas del banco)
    Route::get('/banco-preguntas', [BancoPreguntasController::class, 'index']); //Da error
    
    // Endpoint: GET /api/banco-preguntas/{preguntaId} (Ver detalles de una pregunta)
    Route::get('/banco-preguntas/{preguntaId}', [BancoPreguntasController::class, 'show']);

    
    Route::prefix('admin')->group(function () {
        
        // Endpoint: POST /api/admin/simulacros (Crear nuevo simulacro)
        Route::post('/simulacros', [AdminSimulacroController::class, 'store']);
        
        // Endpoint: POST /api/admin/preguntas (Crear nueva pregunta)
        Route::post('/preguntas', [AdminPreguntaController::class, 'store']);
        
        // Endpoint: PUT /api/admin/preguntas/{preguntaId} (Actualizar pregunta)
        Route::put('/preguntas/{preguntaId}', [AdminPreguntaController::class, 'update']);
    });
    
});