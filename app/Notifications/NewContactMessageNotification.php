<?php

namespace App\Notifications;

use App\Models\MessageContact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewContactMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly MessageContact $contactMessage) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("[CONTACT CABINET] {$this->contactMessage->objet}")
            ->greeting('Nouveau message reçu depuis le site')
            ->line("Expéditeur : {$this->contactMessage->nom}")
            ->line("Téléphone : {$this->contactMessage->telephone}")
            ->line("Email : {$this->contactMessage->email}")
            ->line("Message : {$this->contactMessage->message}")
            ->action('Ouvrir les messages dans Filament', url('/admin/messages'));
    }
}
