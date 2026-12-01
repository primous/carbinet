<?php

namespace Database\Factories;

use App\Enums\DiagnosticFollowUpStatus;
use App\Enums\DiagnosticRiskLevel;
use App\Models\Diagnostic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Diagnostic>
 */
class DiagnosticFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $score = fake()->numberBetween(20, 95);
        $niveau = match (true) {
            $score < 50 => DiagnosticRiskLevel::Critique,
            $score < 75 => DiagnosticRiskLevel::Modere,
            default => DiagnosticRiskLevel::Maitrise,
        };

        return [
            'profil' => fake()->randomElement(['pme_societe', 'entrepreneur_liberal', 'particulier_patrimoine', 'projet_creation']),
            'reponses_json' => [
                'comptabilite_declarations' => 'a_temps_sans_revue',
                'strategie_optimisation' => 'sans_optimisation',
                'objectif_prioritaire' => 'reduire',
            ],
            'score' => $score,
            'niveau_risque' => $niveau,
            'recommandations_json' => [
                'Mettre à jour la tenue de livres SYSCOHADA mensuelle.',
                'Vérifier la cohérence des déclarations TVA et AIB auprès de la DGI.',
                'Réaliser un audit fiscal préventif avant la clôture de l\'exercice.',
            ],
            'nom_prospect' => fake()->name(),
            'telephone' => '+229 01 '.fake()->numerify('9# ## ## ##'),
            'email' => fake()->safeEmail(),
            'statut_suivi' => DiagnosticFollowUpStatus::Nouveau,
        ];
    }
}
