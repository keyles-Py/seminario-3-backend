<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    /**
     * Maneja el registro de nuevos usuarios y crea el registro de Estudiante.
     */
    public function register(Request $request)
    {
        // 1. Validar la petición
        try {
            $request->validate([
                'nombre' => ['required', 'string', 'max:100'],
                'correo' => ['required', 'string', 'email', 'max:100', 'unique:usuario,correo'],
                'password' => ['required', 'string', 'min:6'],
                'grado' => ['required', 'string', 'max:20'], // Dato específico de Estudiante
            ]);
        } catch (ValidationException $e) {
            return response()->json(['status' => 'error', 'message' => 'Datos de validación incorrectos.', 'errors' => $e->errors()], 422);
        }

        DB::beginTransaction();
        try {
            // 2. Crear el registro en la tabla Usuario
            $usuario = Usuario::create([
                'nombre' => $request->nombre,
                'correo' => $request->correo,
                'password' => Hash::make($request->password),
                'fecha_registro' => now(),
            ]);

            // 3. Crear el registro asociado en la tabla Estudiante
            Estudiante::create([
                'id_usuario' => $usuario->id_usuario,
                'grado' => $request->grado,
                'promedio_simulacros' => 0.00, // Valor inicial
            ]);
            
            DB::commit();

            // 4. Generar el Token de Acceso con Sanctum
            $token = $usuario->createToken('auth_token')->plainTextToken;

            // 5. Devolver la respuesta a Flutter
            return response()->json([
                'status' => 'success',
                'message' => 'Registro exitoso.',
                'user' => $usuario, // Nota: No deberías devolver el password hash
                'access_token' => $token,
                'token_type' => 'Bearer',
            ], 201); // 201 Created

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Error al registrar el usuario: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Maneja el inicio de sesión y genera un nuevo token.
     */
    public function login(Request $request)
    {
        // 1. Validar la entrada mínima
        $request->validate([
            'correo' => 'required|email',
            'password' => 'required',
        ]);
        
        // 2. Intentar autenticar con credenciales
        if (!Auth::attempt($request->only('correo', 'password'))) {
            return response()->json([
                'status' => 'error',
                'message' => 'Credenciales inválidas.'
            ], 401); // 401 Unauthorized
        }

        // 3. Si es exitoso, obtener el usuario autenticado
        $usuario = Usuario::where('correo', $request->correo)->firstOrFail();

        // 4. Revocar tokens antiguos (opcional, pero buena práctica) y generar uno nuevo
        // $usuario->tokens()->delete();
        $token = $usuario->createToken('auth_token')->plainTextToken;

        // 5. Devolver la respuesta
        return response()->json([
            'status' => 'success',
            'user' => $usuario,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }
}
