<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Prediccion;

class K9ScannerController extends Controller
{
    public function index()
    {
        return view('k9scanner.index');
    }

    public function predict(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:20480',
        ]);

        // 1. Procesar y mover la imagen manualmente
        $image = $request->file('image');
        $filename = uniqid() . '.' . $image->getClientOriginalExtension();
        $destination = storage_path('app/temp');

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $fullPath = $destination . '/' . $filename;
        $image->move($destination, $filename);

        // 2. Abrir y enviar la imagen
        $fileHandle = fopen($fullPath, 'r');

        try {
            $response = Http::timeout(30)->attach(
                'file',
                $fileHandle,
                $filename
            )->post(config('services.ia.url') . '/predict');

            if ($response->successful()) {
                $raza = $response->json('raza');
                $imageBase64 = base64_encode(file_get_contents($fullPath));

                $prediccion = Prediccion::create([
                    'imagen_base64' => $imageBase64,
                    'raza_predecida' => $raza,
                    'es_correcta' => null,
                    'raza_real' => null,
                ]);

                session([
                    'resultado' => $raza,
                    'prediccion_id' => $prediccion->id,
                ]);

                return redirect()->route('k9scanner.index');
            }

            return redirect()->route('k9scanner.index')->with('error', 'Error al procesar la imagen. Detalles: ' . $response->body());
        } catch (\Exception $e) {
            return redirect()->route('k9scanner.index')->with('error', 'Error de conexión con el servicio de IA: ' . $e->getMessage());
        } finally {
            // Elimina el archivo temporalmente subido
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }
    }



    public function confirmar($respuesta, Request $request)
    {
        $prediccionId = session('prediccion_id');
        $prediccion = Prediccion::findOrFail($prediccionId);

        if ($respuesta === 'si') {
            $prediccion->update([
                'es_correcta' => true,
            ]);

            return redirect()->route('k9scanner.index')->with('mensaje', '¡Gracias por confirmar! 🐕');
        }

        return view('k9scanner.corregir', [
            'prediccion_id' => $prediccion->id,
        ]);
    }

    public function guardarCorreccion(Request $request)
    {
        $request->validate([
            'prediccion_id' => 'required|exists:prediccions,id',
            'raza_real' => 'required|string|max:255',
        ]);

        $prediccion = Prediccion::findOrFail($request->prediccion_id);
        $prediccion->update([
            'es_correcta' => false,
            'raza_real' => $request->raza_real,
        ]);

        return redirect()->route('k9scanner.index')->with('mensaje', '¡Gracias por tu ayuda! Hemos guardado la corrección 🙌');
    }
}
