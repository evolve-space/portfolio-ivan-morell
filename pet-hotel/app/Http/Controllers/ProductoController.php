<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::all()->groupBy('categoria');
        //dd($productos);
        return view('tienda.index', compact('productos'));
    }

    public function create()
    {
        return view('productos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'imagen_url' => 'required|url',
            'precio_rango' => 'nullable|string|max:255',
            'enlace_afiliado' => 'required|url',
            'categoria' => 'required|string|max:255',
        ]);

        Producto::create($validated);

        return redirect()->route('productos.index');
    }

    public function show(Producto $producto)
    {
        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'imagen_url' => 'nullable|url',
            'precio_rango' => 'nullable|string|max:255',
            'enlace_afiliado' => 'required|url',
            'categoria' => 'required|string|max:255',
        ]);

        $producto->update($validated);

        return redirect()->route('productos.index');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();
        return redirect()->route('productos.index');
    }
}
