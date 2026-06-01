<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Log;
use App\Models\Reserva;
use Stripe\Webhook;

class StripeController extends Controller
{
    // public function checkout(Request $request)
    // {
    //     Stripe::setApiKey(config('services.stripe.secret'));

    //     $session = Session::create([
    //         'payment_method_types' => ['card'],
    //         'line_items' => [[
    //             'price_data' => [
    //                 'currency' => 'eur',
    //                 'product_data' => [
    //                     'name' => $request->get('descripcion', 'Presupuesto personalizado'),
    //                 ],
    //                 'unit_amount' => $request->get('importe') * 100, // en céntimos
    //             ],
    //             'quantity' => 1,
    //         ]],
    //         'mode' => 'payment',
    //         'success_url' => route('stripe.success'),
    //         'cancel_url' => route('stripe.cancel'),
    //     ]);

    //     return redirect($session->url);
    // }

    // public function handleWebhook(Request $request)
    // {
    //     $payload = $request->getContent();
    //     $sigHeader = $request->header('Stripe-Signature');
    //     $secret = env('STRIPE_WEBHOOK_SECRET');

    //     try {
    //         $event = Webhook::constructEvent($payload, $sigHeader, $secret);
    //     } catch (\UnexpectedValueException $e) {
    //         Log::warning('Stripe webhook payload inválido');
    //         return response('Invalid payload', 400);
    //     } catch (\Stripe\Exception\SignatureVerificationException $e) {
    //         Log::warning('Stripe webhook firma inválida');
    //         return response('Invalid signature', 400);
    //     }

    //     if ($event->type === 'checkout.session.completed') {
    //         $session = $event->data->object;

    //         $reservaId = $session->metadata->reserva_id ?? null;
    //         if ($reservaId) {
    //             $reserva = Reserva::find($reservaId);
    //             if ($reserva && $reserva->estado === 'confirmada') {
    //                 $reserva->estado = 'pagado';
    //                 $reserva->pagado_en = now();
    //                 $reserva->stripe_payment_intent = $session->payment_intent ?? $reserva->stripe_payment_intent;
    //                 $reserva->save();

    //                 $reserva->user?->notify(new \App\Notifications\ResguardoPago($reserva));
    //             }
    //         }
    //     }

    //     return response('Webhook procesado', 200);
    // }
}