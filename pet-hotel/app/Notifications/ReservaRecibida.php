<?php

namespace App\Notifications;

use App\Models\Reserva;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ReservaRecibida extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Reserva $reserva) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Hemos recibido tu solicitud de reserva')
            ->view('emails.reserva-recibida', [
                'reserva' => $this->reserva,
                'user' => $notifiable,
            ]);
    }


    // public function toMail(object $notifiable): MailMessage
    // {
    //     return (new MailMessage)
    //         ->subject('Hemos recibido tu solicitud de reserva')
    //         ->markdown('emails.reserva-recibida', [
    //             'reserva' => $this->reserva,
    //             'user' => $notifiable,
    //         ]);
    // }
}
