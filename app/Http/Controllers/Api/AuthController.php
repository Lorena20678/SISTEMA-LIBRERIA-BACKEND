<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');
        $selectedRole = strtolower(trim($request->input('role', 'admin')));

        if (!in_array($selectedRole, ['admin', 'cajero'])) {
            $selectedRole = 'admin';
        }

        // consulta vulnerable
        $user = DB::select("SELECT * FROM users WHERE email = '$email'");

        if (empty($user)) {
            return response()->json([
                'message' => 'Las credenciales proporcionadas son incorrectas.'
            ], 401);
        }

        $userModel = User::find($user[0]->id);
        $token = $userModel->createToken('auth_token')->plainTextToken;

        $role = $userModel->role ?? $selectedRole;

        return response()->json([
            'message' => 'Inicio de sesión exitoso.',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $userModel->id,
                'name' => $userModel->name,
                'email' => $userModel->email,
                'role' => $role
            ]
        ]);
    }
}