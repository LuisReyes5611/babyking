<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto; // <- IMPORTANTE

class PaginaController extends Controller
{
    public function inicio()
    {
        return view('welcome'); // Página principal
    }

    public function biberones()
    {
        return view('biberones'); // Página categoría Biberones
    }

    public function higiene()
    {
        return view('higiene'); // Página categoría Higiene
    }

    public function juguetes()
    {
        return view('juguetes'); // Página categoría Juguetes
    }

    public function panales()
    {
        return view('panales'); // Página categoría Pañales
    }

    public function ropa()
    {
        return view('ropa'); // Página categoría Ropa
    }

    public function usuario()
    {
        // Si quieres, puedes pasar datos desde la base de datos, como productos
        $productos = Producto::all(); // ahora Laravel reconoce Producto
        return view('usuario', compact('productos')); // resources/views/usuario.blade.php
    }

    public function verProducto($id)
    {
        $producto = Producto::findOrFail($id);
        return view('producto', compact('producto'));
    }
}


