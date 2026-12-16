<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    public function __construct(public readonly string $token) {}

    /**
     * @return list<string>
     */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        $minutes = (int) config('auth.passwords.users.expire', 60);

        return (new MailMessage)
            ->subject('Zibbi – Passwort zurücksetzen')
            ->greeting('Hallo '.$notifiable->username.'!')
            ->line('Du bekommst diese E-Mail, weil für dein Zibbi-Konto ein neues Passwort angefordert wurde.')
            ->action('Neues Passwort festlegen', route('password.reset', [
                'token' => $this->token,
                'email' => $notifiable->email,
            ]))
            ->line("Der Link ist {$minutes} Minuten gültig.")
            ->line('Wenn du das nicht warst, kannst du diese E-Mail einfach ignorieren. Dein Passwort bleibt dann unverändert.')
            ->salutation('Dein Zibbi-Team');
    }
}
