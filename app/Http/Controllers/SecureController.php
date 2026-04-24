<?php

namespace App\Http\Controllers;

use App\Models\UsuarioDemo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SecureController extends Controller
{
    // Registro seguro con Argon2id
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:usuario_demos,name',
            'password' => 'required|min:6'
        ]);

        UsuarioDemo::create([
            'name' => $request->name,
            'password' => Hash::make($request->password) // Argon2id
        ]);

        return "Usuario registrado (Seguro)";
    }

    // Login seguro
    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'password' => 'required'
        ]);

        $user = UsuarioDemo::where('name', $request->name)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            return "Acceso permitido";
        }

        return "Acceso denegado";
    }
}