<?php

namespace App\Notifications;

use App\Models\Reserva;
use Illuminate\Bus\Queueable;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;



class ResguardoPago extends Notification
{
    use Queueable;

    protected Reserva $reserva;

    public function __construct(Reserva $reserva)
    {
        $this->reserva = $reserva;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        // Renderiza el PDF con la misma información del email
        $pdf = Pdf::loadView('pdf.resguardo-pago', [
            'reserva' => $this->reserva,
            'usuario' => $notifiable,
        ]);

        // Opcional: puedes guardar el PDF temporalmente en storage si lo necesitas
        // Storage::put('resguardos/resguardo_'.$this->reserva->id.'.pdf', $pdf->output());

        return (new MailMessage)
            ->subject('Resguardo de pago - Pet Hotel 🐾')
            ->view('emails.resguardo-pago', [
                'reserva' => $this->reserva,
                'usuario' => $notifiable,
            ])
            ->attachData($pdf->output(), 'resguardo-pago.pdf', [
                'mime' => 'application/pdf',
            ]);
    }
}
