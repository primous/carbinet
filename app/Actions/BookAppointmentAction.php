<?php

namespace App\Actions;

use App\Enums\AppointmentStatus;
use App\Enums\DiagnosticFollowUpStatus;
use App\Models\Diagnostic;
use App\Models\ParametreCabinet;
use App\Models\RendezVous;
use App\Notifications\NewAppointmentNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class BookAppointmentAction
{
    /**
     * Valide les créneaux ouvrés et enregistre la demande de consultation.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): RendezVous
    {
        $date = Carbon::parse((string) $data['date_souhaitee'])->startOfDay();

        if ($date->isBefore(today())) {
            throw ValidationException::withMessages([
                'date_souhaitee' => 'La date souhaitée doit être aujourd\'hui ou une date ultérieure.',
            ]);
        }

        if ($date->isSunday()) {
            throw ValidationException::withMessages([
                'date_souhaitee' => 'Le cabinet est fermé le dimanche. Merci de choisir un jour du lundi au samedi.',
            ]);
        }

        if ($date->isSaturday() && in_array((string) $data['creneau'], ['14h30 - 16h30', '16h30 - 18h00'], true)) {
            throw ValidationException::withMessages([
                'creneau' => 'Le samedi, le cabinet reçoit uniquement de 08h00 à 14h00.',
            ]);
        }

        $rendezVous = DB::transaction(function () use ($data, $date): RendezVous {
            $diagnosticId = isset($data['diagnostic_id']) && is_numeric($data['diagnostic_id'])
                ? (int) $data['diagnostic_id']
                : null;

            if ($diagnosticId !== null) {
                $diagnostic = Diagnostic::query()->lockForUpdate()->find($diagnosticId);
                if ($diagnostic !== null) {
                    $diagnostic->update(['statut_suivi' => DiagnosticFollowUpStatus::ConvertiRdv]);
                } else {
                    $diagnosticId = null;
                }
            }

            return RendezVous::create([
                'nom_complet' => trim((string) $data['nom_complet']),
                'telephone' => trim((string) $data['telephone']),
                'email' => filled($data['email'] ?? null) ? trim((string) $data['email']) : null,
                'pilier_ou_service' => trim((string) $data['pilier_ou_service']),
                'diagnostic_id' => $diagnosticId,
                'date_souhaitee' => $date->toDateString(),
                'creneau' => (string) $data['creneau'],
                'message' => filled($data['message'] ?? null) ? trim((string) $data['message']) : null,
                'statut' => AppointmentStatus::EnAttente,
            ]);
        });

        $recipient = ParametreCabinet::getValue('notification_email', config('cabinet.notification_email'));
        if (filled($recipient)) {
            Notification::route('mail', $recipient)
                ->notify(new NewAppointmentNotification($rendezVous));
        }

        return $rendezVous;
    }
}
