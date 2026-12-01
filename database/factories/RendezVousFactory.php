<?php

namespace Database\Factories;

use App\Enums\AppointmentStatus;
use App\Models\RendezVous;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RendezVous>
 */
class RendezVousFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nextMonday = now()->next('Monday');

        return [
            'nom_complet' => fake()->name(),
            'telephone' => '+229 01 '.fake()->numerify('9# ## ## ##'),
            'email' => fake()->safeEmail(),
            'pilier_ou_service' => 'conseil-fiscal',
            'diagnostic_id' => null,
            'date_souhaitee' => $nextMonday->toDateString(),
            'creneau' => fake()->randomElement(['08h30 - 10h30', '11h00 - 13h00', '14h30 - 16h30']),
            'message' => 'Souhaite faire le point sur nos déclarations DGI et notre régime fiscal.',
            'statut' => AppointmentStatus::EnAttente,
        ];
    }
}
