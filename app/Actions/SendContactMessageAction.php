<?php

namespace App\Actions;

use App\Enums\ContactMessageStatus;
use App\Models\MessageContact;
use App\Models\ParametreCabinet;
use App\Notifications\NewContactMessageNotification;
use Illuminate\Support\Facades\Notification;

class SendContactMessageAction
{
    /**
     * Enregistre un message de contact et notifie le secrétariat en file d'attente.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): MessageContact
    {
        $contactMessage = MessageContact::create([
            'nom' => trim((string) $data['nom']),
            'telephone' => trim((string) $data['telephone']),
            'email' => trim((string) $data['email']),
            'objet' => trim((string) $data['objet']),
            'message' => trim((string) $data['message']),
            'statut' => ContactMessageStatus::NonLu,
        ]);

        $recipient = ParametreCabinet::getValue('notification_email', config('cabinet.notification_email'));
        if (filled($recipient)) {
            Notification::route('mail', $recipient)
                ->notify(new NewContactMessageNotification($contactMessage));
        }

        return $contactMessage;
    }
}
