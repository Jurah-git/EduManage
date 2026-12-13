<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class EduManageResetPassword extends ResetPassword
{
    public function toMail($notifiable)
    {
        $resetUrl = $this->resetUrl($notifiable);

        return (new MailMessage)
            ->subject('EduManage - Réinitialisation de votre mot de passe')
            ->view('emails.reset-password', [
                'userName' => $notifiable->name,
                'resetUrl' => $resetUrl,
                'expire' => config(
                    'auth.passwords.'.config('auth.defaults.passwords').'.expire'
                ),
            ]);
    }
}