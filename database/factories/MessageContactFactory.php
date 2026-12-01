<?php

namespace Database\Factories;

use App\Enums\ContactMessageStatus;
use App\Models\MessageContact;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MessageContact>
 */
class MessageContactFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->name(),
            'telephone' => '+229 01 '.fake()->numerify('9# ## ## ##'),
            'email' => fake()->safeEmail(),
            'objet' => 'Demande d\'accompagnement fiscal et comptable',
            'message' => fake()->paragraph(2),
            'statut' => ContactMessageStatus::NonLu,
        ];
    }
}
