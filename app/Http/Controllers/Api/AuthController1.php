<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validar que los campos cumplan con las reglas de formato, longitud y caracteres válidos (CP-REC-003)
        $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|max:50',
        ], [
            'email.email' => 'El formato del correo electrónico no es válido.',
            'email.max' => 'El correo electrónico excede el límite permitido de caracteres.',
            'password.max' => 'La contraseña excede el límite permitido de caracteres.',
        ]);

        // Acceso seguro buscando al usuario por correo
        $user = User::where('email', $request->email)->first();

        // 2. Verificar si el usuario existe y si la contraseña coincide de forma segura
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Las credenciales proporcionadas son incorrectas.'
            ], 401);
        }

        // 3. Generar token de acceso mediante Laravel Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Inicio de sesión exitoso.',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email
            ]
        ]);
    }
}

