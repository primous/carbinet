<?php

namespace App\Notifications;

use App\Models\Diagnostic;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class HighRiskDiagnosticNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Diagnostic $diagnostic) {}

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
            ->subject("[ALERTE RISQUE FISCAL] Score {$this->diagnostic->score}/100 — {$this->diagnostic->nom_prospect}")
            ->greeting('Nouveau diagnostic à risque critique détecté')
            ->line("Prospect : {$this->diagnostic->nom_prospect}")
            ->line("Téléphone / WhatsApp : {$this->diagnostic->telephone}")
            ->line("Profil : {$this->diagnostic->profil}")
            ->line("Score obtenu : {$this->diagnostic->score}/100 (Niveau : {$this->diagnostic->niveau_risque->label()})")
            ->action('Consulter le dossier dans Filament', url('/admin/diagnostics'));
    }
}
