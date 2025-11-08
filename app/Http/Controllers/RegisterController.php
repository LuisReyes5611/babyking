<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario; // importante usar tu modelo Usuario

class RegisterController extends Controller
{
    // Mostrar formulario de registro
    public function showRegisterForm()
    {
        return view('register'); // tu register.blade.php
    }

    // Registrar usuario
    public function register(Request $request)
    {
        // Validar datos
        $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'documento' => 'required|string|in:CC,TI',
            'numero_documento' => 'required|numeric|unique:usuarios,numero_documento',
            'correo' => 'required|email|unique:usuarios,correo',
            'contraseña' => 'required|string|min:6|confirmed', // necesita contraseña_confirmation
            'telefono' => 'required|string|max:20',
        ]);

        // Guardar el usuario en la base de datos
        Usuario::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'documento' => $request->documento,
            'numero_documento' => $request->numero_documento,
            'correo' => $request->correo,
            'contraseña' => Hash::make($request->contraseña), // encriptar contraseña
            'telefono' => $request->telefono,
            'rol' => 'Usuario', // valor por defecto
        ]);

        // Redirigir al login con mensaje de éxito
        return redirect()->route('login.form')->with('success', 'Usuario registrado correctamente.');
    }
}


