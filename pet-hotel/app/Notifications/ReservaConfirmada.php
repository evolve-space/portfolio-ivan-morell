<?php

namespace App\Notifications;

use App\Models\Reserva;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ReservaConfirmada extends Notification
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
            ->subject('Reserva Confirmada en Pet Hotel')
            ->greeting('¡Hola ' . $this->reserva->nombre_persona . '!')
            ->line('Tu reserva para ' . $this->reserva->nombre_animal . ' ha sido confirmada.')
            ->line('Entrada: ' . $this->reserva->fecha_inicio->format('d/m/Y'))
            ->line('Salida: ' . $this->reserva->fecha_fin->format('d/m/Y'))
            ->line('Gracias por confiar en nosotros 🐾')
            ->salutation('Pet Hotel');
    }
}
