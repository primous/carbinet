<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case EnAttente = 'en_attente';
    case Confirme = 'confirme';
    case Reprogramme = 'reprogramme';
    case Annule = 'annule';
    case Termine = 'termine';

    public function label(): string
    {
        return match ($this) {
            self::EnAttente => 'En attente',
            self::Confirme => 'Confirmé',
            self::Reprogramme => 'Reprogrammé',
            self::Annule => 'Annulé',
            self::Termine => 'Terminé',
        };
    }
}
