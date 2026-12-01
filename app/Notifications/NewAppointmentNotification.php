<?php

namespace App\Notifications;

use App\Models\RendezVous;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewAppointmentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly RendezVous $rendezVous) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $date = $this->rendezVous->date_souhaitee?->format('d/m/Y') ?? 'Non précisée';

        return (new MailMessage)
            ->subject("[NOUVEAU RDV] {$this->rendezVous->nom_complet} — {$date} ({$this->rendezVous->creneau})")
            ->greeting('Nouvelle demande de consultation confidentielle')
            ->line("Demandeur : {$this->rendezVous->nom_complet}")
            ->line("Téléphone / WhatsApp : {$this->rendezVous->telephone}")
            ->line("Expertise demandée : {$this->rendezVous->pilier_ou_service}")
            ->line("Date & créneau : {$date} · {$this->rendezVous->creneau}")
            ->when(
                $this->rendezVous->diagnostic_id !== null,
                fn (MailMessage $mail) => $mail->line("Diagnostic rattaché : #{$this->rendezVous->diagnostic_id}")
            )
            ->action('Gérer dans l\'agenda Filament', url('/admin/rendez-vous'));
    }
}
