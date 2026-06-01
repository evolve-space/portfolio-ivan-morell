<?php

namespace App\Http\Controllers;

use App\Models\Resena;
use Illuminate\Http\Request;

class ResenaController extends Controller
{
    public function index() {
        $resenas = Resena::all();
        return view('resenas.index', compact('resenas'));
    }

    public function create() {
        return view('resenas.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'fk_usuario' => 'required|exists:users,id',
            'imagen' => 'nullable|image|max:2048',
            'descripcion' => 'required',
            'valoracion' => 'required|integer|min:1|max:5',
            'estado' => 'required|in:pendiente,aprobada,rechazada'
        ]);

        $path = $request->file('imagen') ? $request->file('imagen')->store('resenas', 'public') : null;

        Resena::create(array_merge($validated, ['imagen' => $path]));

        return redirect()->route('resenas.index');
    }

    public function show(Resena $resena) {
        return view('resenas.show', compact('resena'));
    }

    public function edit(Resena $resena) {
        return view('resenas.edit', compact('resena'));
    }

    public function update(Request $request, Resena $resena) {
        $validated = $request->validate([
            'descripcion' => 'required',
            'valoracion' => 'required|integer|min:1|max:5',
            'estado' => 'required|in:pendiente,aprobada,rechazada'
        ]);

        $resena->update($validated);

        return redirect()->route('resenas.index');
    }

    public function destroy(Resena $resena) {
        $resena->delete();
        return redirect()->route('resenas.index');
    }

    
}
