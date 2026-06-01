<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Notifications\ReservaRecibida;
use App\Notifications\ResguardoPago;
use Stripe\Stripe;
use Stripe\Checkout\Session as CheckoutSession;

class ReservaController extends Controller
{
    /**
     * Muestra la lista de reservas del usuario autenticado.
     */
    public function index()
    {
        $reservas = Reserva::where('user_id', Auth::id())
            ->with('mascotas')
            ->orderBy('fecha_inicio', 'asc')
            ->paginate(10);

        return view('reservas.index', compact('reservas'));
    }

    /**
     * Muestra el formulario para crear una reserva.
     */
    public function create()
    {
        $mascotas = Auth::user()->mascotas;
        return view('reservas.create', compact('mascotas'));
    }

    /**
     * Guarda una nueva reserva.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_persona' => 'required|string|max:255',
            'num_telefono' => 'required|digits_between:9,15',
            'nombre_animal' => 'nullable|string|max:255',
            'raza_animal' => 'nullable|string|max:255',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'mascotas' => 'nullable|array',
            'mascotas.*' => 'exists:mascotas,id'
        ]);

        if (!$request->filled('mascotas') && !$request->filled('nombre_animal')) {
            return back()
                ->withErrors(['nombre_animal' => 'Debes introducir el nombre de la mascota si no eliges una.'])
                ->withInput();
        }

        $validated['user_id'] = Auth::id();
        $validated['metodo_pago'] = 'Efectivo';

        if ($request->filled('mascotas')) {
            $validated['nombre_animal'] = null;
            $validated['raza_animal'] = null;
        }

        try {
            $reserva = Reserva::create($validated);

            if ($request->filled('mascotas')) {
                $mascotas = Mascota::whereIn('id', $request->mascotas)
                    ->where('user_id', Auth::id())
                    ->pluck('id')
                    ->toArray();

                $reserva->mascotas()->sync($mascotas);
            }

            Log::info('Enviando notificación al usuario: ' . Auth::user()->email);
            Auth::user()->notify(new ReservaRecibida($reserva));

            /*\Mail::raw('Reserva recibida correctamente.', function ($message) {
                $message->to(Auth::user()->email)->subject('Prueba directa desde ReservaController');
            });*/
        } catch (\Throwable $e) {
            Log::error('Error al guardar en BD:', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
        }

        return redirect()->route('reservas.index')->with('success', 'Reserva creada correctamente. Podrá seleccionar un método de pago en cuanto se confirme su reserva');
    }

    /**
     * Muestra una reserva específica.
     */
    public function show(Reserva $reserva)
    {
        $this->authorizeReserva($reserva);
        return view('reservas.show', compact('reserva'));
    }

    /**
     * Muestra el formulario de edición.
     */
    public function edit(Reserva $reserva)
    {
        return view('reservas.edit', compact('reserva'));
    }

    /**
     * Actualiza la reserva.
     */
    public function update(Request $request, Reserva $reserva)
    {
        $validated = $request->validate([
            'nombre_persona' => 'required|string|max:255',
            'num_telefono' => 'required|digits_between:9,15',
            'nombre_animal' => 'required|string|max:255',
            'raza_animal' => 'nullable|string|max:255',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after:fecha_inicio',
        ]);

        $reserva->update($validated);

        return redirect()->route('reservas.index')->with('success', 'Reserva actualizada correctamente.');
    }

    /**
     * Confirma una reserva.
     */
    public function confirmar(Reserva $reserva)
    {
        $this->authorizeReserva($reserva);

        if ($reserva->estado === 'confirmada') {
            return back()->with('info', 'La reserva ya estaba confirmada.');
        }

        $reserva->estado = 'confirmada';
        $reserva->save();

        $reserva->user->notify(new \App\Notifications\ReservaValidada($reserva));

        return back()->with('success', 'Reserva confirmada y correo enviado.');
    }

    /**
     * Elimina una reserva.
     */
    public function destroy(Reserva $reserva)
    {
        $reserva->delete();
        return redirect()->route('reservas.index')->with('success', 'Reserva eliminada correctamente.');
    }

    /**
     * Valida el acceso del usuario a la reserva.
     */
    private function authorizeReserva(Reserva $reserva)
    {
        if ($reserva->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403, 'No tienes permiso para ver esta reserva.');
        }
    }

    /**
     * Actualiza el método de pago.
     */
    public function actualizarMetodoPago(Request $request, Reserva $reserva)
    {
        $this->authorizeReserva($reserva);

        $request->validate([
            'metodo_pago' => 'required|in:Efectivo,Tarjeta'
        ]);

        if ($reserva->estado !== 'confirmada') {
            return back()->withErrors(['metodo_pago' => 'Solo puedes elegir método de pago en reservas confirmadas.']);
        }

        if ($reserva->metodo_pago !== 'Efectivo') {
            return back()->withErrors(['metodo_pago' => 'El método de pago ya ha sido seleccionado y no puede modificarse.']);
        }

        $reserva->metodo_pago = $request->metodo_pago;
        $reserva->save();

        return back()->with('success', 'Método de pago actualizado correctamente.');
    }

    /**
     * Redirige al checkout de Stripe.
     */
    public function checkout(Request $request, Reserva $reserva)
    {
        $this->authorizeReserva($reserva);

        if ($reserva->estado !== 'confirmada' || $reserva->metodo_pago !== 'Tarjeta') {
            abort(403, 'No puedes pagar esta reserva.');
        }

        if (!is_numeric($reserva->precio) || $reserva->precio <= 0) {
            abort(400, 'Precio inválido para esta reserva.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $checkoutSession = CheckoutSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => 'Reserva para ' . ($reserva->mascotas->pluck('nombre')->join(', ') ?: $reserva->nombre_animal),
                    ],
                    'unit_amount' => intval($reserva->precio * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('reservas.pago.exitoso') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('reservas.index'),
            'metadata' => [
                'reserva_id' => $reserva->id,
            ],
        ]);

        // $reserva->stripe_checkout_id = $checkoutSession->id;
        // $reserva->stripe_payment_intent = $checkoutSession->payment_intent ?? null;
        // $reserva->save();

        $reserva->stripe_checkout_id = $checkoutSession->id;
        $reserva->save();


        return redirect($checkoutSession->url);
    }

    /**
     * Página de éxito tras el pago.
     */
    public function pagoExitoso(Request $request)
    {
        Log::info('✅ Entrando en pagoExitoso con session_id: ' . $request->get('session_id'));

        try {
            Stripe::setApiKey(config('services.stripe.secret'));

            $sessionId = $request->get('session_id');
            if (!$sessionId) {
                Log::warning('❌ session_id no proporcionado');
                abort(404, 'ID de sesión no proporcionado');
            }

            $session = \Stripe\Checkout\Session::retrieve($sessionId);
            Log::info('✅ Sesión recuperada: ' . json_encode($session));

            $reservaId = $session->metadata->reserva_id ?? null;
            if (!$reservaId) {
                Log::warning('❌ reserva_id no está en metadata');
                abort(404, 'Reserva no encontrada en metadata');
            }

            $reserva = Reserva::find($reservaId);
            if (!$reserva) {
                Log::warning('❌ No se encontró la reserva con ID: ' . $reservaId);
                abort(404, 'Reserva no encontrada');
            }

            if ($reserva->estado === 'confirmada') {
                $reserva->estado = 'pagado';
                $reserva->pagado_en = now();
                $reserva->stripe_payment_intent = $session->payment_intent ?? $reserva->stripe_payment_intent;

                $reserva->save();

                $reserva->user?->notify(new \App\Notifications\ResguardoPago($reserva));
            }

            return redirect()->route('reservas.success');
        } catch (\Throwable $e) {
            Log::error("💥 Error en pagoExitoso: " . $e->getMessage());
            return redirect()->route('reservas.index')->with('error', 'Hubo un problema al verificar el pago.');
        }
    }
}
