<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class CustomVerifyMail extends VerifyEmail
{
    public function toMail($notifiable)
    {
        $url = $this->verificationUrl($notifiable);

        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Confirma tu correo en Pet Hotel 🐾')
            ->view('emails.verify-email', [
                'notifiable' => $notifiable,
                'url' => $url,
            ]);
    }
}
