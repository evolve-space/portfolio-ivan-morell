<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MascotaController extends Controller
{
    public function create()
    {
        return view('mascotas.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'raza' => 'nullable|string|max:255',
            'tamano' => 'nullable|string|in:pequeño,mediano,grande',
            'edad' => 'nullable|integer|min:0',
            'observaciones' => 'nullable|string|max:500',
            'imagen' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $imagenPath = null;

        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('mascotas', 'public');
        }

        Mascota::create([
            'user_id' => Auth::id(),
            'nombre' => $request->nombre,
            'raza' => $request->raza,
            'tamano' => $request->tamano,
            'edad' => $request->edad,
            'observaciones' => $request->observaciones,
            'imagen' => $imagenPath,
        ]);

        return redirect()->route('mascotas.galeria')->with('success', 'Mascota registrada correctamente.');
    }

    public function galeria()
    {
        $mascotas = Auth::user()->mascotas;

        return view('mascotas.galeria', compact('mascotas'));
    }

    public function destroy(Mascota $mascota)
    {
        if ($mascota->user_id !== Auth::id()) {
            abort(403);
        }

        // Eliminar imagen si existe
        if ($mascota->imagen) {
            Storage::disk('public')->delete($mascota->imagen);
        }

        $mascota->delete();

        return redirect()->route('mascotas.galeria')->with('success', 'Mascota eliminada correctamente.');
    }
}
