<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Login\RegisterRequest;
use App\Http\Requests\Login\LoginRequest;



class AuthController extends Controller
{

    /**
     * Registrarse
     */
    public function register(RegisterRequest $request)
    {
        // Creo el usuario
        $user = User::create($request->validated());

        // Al usuario recién creado le creo un token inmediatamente
        $token = $user->createToken('auth_token')->plainTextToken;
        
        // Devuelvo la respuesta correspondiente
        return response()->json([
            'message' => 'Usuario creado correctamente.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ], 201);
    }

    /**
     * Iniciar sesión
     */
public function login(LoginRequest $request)
{

    // Busco el usuario a través del email validado
    $user = User::where('email', $request->validated('email'))->first();

    // Doy por hecho que el cliente va a poner mal su contraseña
    $passwordOk = false;

    // Si el usuario buscado existe, compruebo que su contraseña coincida con la BD

    if ($user) {
        $passwordOk = Hash::check($request->validated('password'), $user->password);
    }

    // Si la contraseña coincide, le creo un token al usuario
    if ($passwordOk) {

        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message' => 'Inicio de sesión correcto.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ], 200);
    }

    // si la contraseña falla, detengo la petición
    return response()->json([
        'message' => 'Credenciales inválidas.',
    ], 401);
}

    /**
     * Cerrar sesión
     */
    public function logout(Request $request)
    {
        $tokenActual = $request->user()->currentAccessToken()->delete();

        return response()->json([
        'message' => 'Sesión cerrada correctamente.',
    ], 200);
    }
}
