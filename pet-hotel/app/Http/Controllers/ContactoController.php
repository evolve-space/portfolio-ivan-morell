<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Contacto;
use App\Mail\ContactoMail;
use Anhskohbo\NoCaptcha\Facades\NoCaptcha;

class ContactoController extends Controller
{

    public function form()
    {
        return view('contacto/index');
    }

    public function enviar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'motivo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'g-recaptcha-response' => 'required|captcha',
        ]);

        try {
            Contacto::create($datos);
            Mail::to('guarderiacaninabenitachell@gmail.com')->send(new ContactoMail($datos));
        } catch (\Exception $e) {
            return back()->with('error', 'Error al enviar el correo: ' . $e->getMessage());
        }

        return back()->with('success', 'Mensaje enviado correctamente, nos pondremos en contacto con la máxima brevedad posible.');
    }
}
