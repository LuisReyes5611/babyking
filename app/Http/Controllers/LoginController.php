<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class LoginController extends Controller
{
    // Mostrar formulario de login
    public function showLoginForm()
    {
        return view('login'); // resources/views/login.blade.php
    }

    // Iniciar sesión
    public function login(Request $request)
    {
        // Validar campos
        $request->validate([
            'correo' => 'required|email',
            'contrasena' => 'required',
        ]);

        // Buscar usuario por correo
        $usuario = Usuario::where('correo', $request->correo)->first();

        // Verificar contraseña
        if ($usuario && Hash::check($request->contrasena, $usuario->contraseña)) {

            // Guardar datos en sesión
            session([
                'usuario_id' => $usuario->id,
                'usuario_nombre' => $usuario->nombre,
                'usuario_rol' => $usuario->rol,
            ]);

            // Redirigir según rol (mayúsculas/minúsculas ignoradas)
            if (strtolower($usuario->rol) === 'admin') {
                return redirect()->route('admin.index'); // Panel admin
            } else {
                return redirect()->route('usuario'); // Usuario normal
            }
        }

        // Si falla, regresar con error
        return back()->withErrors([
            'correo' => 'Las credenciales no coinciden.',
        ])->withInput();
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        $request->session()->flush(); // Eliminar sesión
        return redirect()->route('login.form'); // Volver al login
    }
}






