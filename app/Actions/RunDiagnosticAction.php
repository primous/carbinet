<?php

namespace App\Actions;

use App\Enums\DiagnosticFollowUpStatus;
use App\Enums\DiagnosticRiskLevel;
use App\Models\Diagnostic;
use App\Models\ParametreCabinet;
use App\Notifications\HighRiskDiagnosticNotification;
use App\Support\DiagnosticQuestions;
use Illuminate\Support\Facades\Notification;

class RunDiagnosticAction
{
    /**
     * Calcule le score côté serveur et persiste le bilan fiscal.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Diagnostic
    {
        $profil = (string) ($data['profil'] ?? 'pme_societe');
        $comptabilite = (string) ($data['comptabilite_declarations'] ?? 'aucune_structure');
        $strategie = (string) ($data['strategie_optimisation'] ?? 'crainte');
        $objectif = (string) ($data['objectif_prioritaire'] ?? 'securiser');

        $score = DiagnosticQuestions::score($comptabilite, $strategie);

        $niveauRisque = match (DiagnosticQuestions::level($score)) {
            'critique' => DiagnosticRiskLevel::Critique,
            'modere' => DiagnosticRiskLevel::Modere,
            default => DiagnosticRiskLevel::Maitrise,
        };

        $recommandations = DiagnosticQuestions::recommendations($profil, $comptabilite, $strategie, $objectif);

        $diagnostic = Diagnostic::create([
            'profil' => $profil,
            'reponses_json' => [
                'comptabilite_declarations' => $comptabilite,
                'strategie_optimisation' => $strategie,
                'objectif_prioritaire' => $objectif,
            ],
            'score' => $score,
            'niveau_risque' => $niveauRisque,
            'recommandations_json' => $recommandations,
            'nom_prospect' => trim((string) $data['nom_prospect']),
            'telephone' => trim((string) $data['telephone']),
            'email' => filled($data['email'] ?? null) ? trim((string) $data['email']) : null,
            'statut_suivi' => DiagnosticFollowUpStatus::Nouveau,
        ]);

        if ($niveauRisque === DiagnosticRiskLevel::Critique) {
            $recipient = ParametreCabinet::getValue('notification_email', config('cabinet.notification_email'));
            if (filled($recipient)) {
                Notification::route('mail', $recipient)
                    ->notify(new HighRiskDiagnosticNotification($diagnostic));
            }
        }

        return $diagnostic;
    }
}
