<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto; // Modelo para la tabla productos

class AdminController extends Controller
{
    // Mostrar todos los productos
    public function index()
    {
        $productos = Producto::all(); // Traer todos los productos
        return view('admin', compact('productos')); // Pasar a la vista
    }

    // Mostrar formulario para crear producto (opcional si ya lo haces en la misma vista)
    public function create()
    {
        return view('admin'); // O una vista separada admin.create
    }

    // Guardar nuevo producto
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric',
            'descripcion' => 'nullable|string',
            'cantidad' => 'required|integer',
            'estado' => 'required|string',
            'categoria' => 'nullable|string',
        ]);

        Producto::create($request->all());

        return redirect()->route('admin.index')->with('success', 'Producto agregado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        return view('admin.edit', compact('producto')); // Crea admin/edit.blade.php
    }

    // Actualizar producto
    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric',
            'descripcion' => 'nullable|string',
            'cantidad' => 'required|integer',
            'estado' => 'required|string',
            'categoria' => 'nullable|string',
        ]);

        $producto->update($request->all());

        return redirect()->route('admin.index')->with('success', 'Producto actualizado correctamente.');
    }

    // Eliminar producto
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return redirect()->route('admin.index')->with('success', 'Producto eliminado correctamente.');
    }

    // Incrementar stock de un producto
    public function incrementarStock(Request $request, $id)
    {
        $request->validate([
            'cantidad' => 'required|integer|min:1',
        ]);

        $producto = Producto::findOrFail($id);
        $producto->cantidad += $request->cantidad;
        $producto->save();

        return redirect()->route('admin.index')->with('success', 'Stock actualizado correctamente.');
    }
}

