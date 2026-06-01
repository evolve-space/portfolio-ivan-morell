<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;

class CustomResetPassword extends ResetPassword
{
    public function toMail($notifiable)
    {
        $url = url(route('password.reset', $this->token, false));
        $minutes = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire');

        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Restablecimiento de contraseña')
            ->view('emails.password-reset', [
                'url' => $url,
                'minutes' => $minutes,
            ]);
    }
}
