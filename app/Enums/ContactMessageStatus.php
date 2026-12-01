<?php

namespace App\Enums;

enum ContactMessageStatus: string
{
    case NonLu = 'non_lu';
    case Traite = 'traite';
    case Archive = 'archive';

    public function label(): string
    {
        return match ($this) {
            self::NonLu => 'Non lu',
            self::Traite => 'Traité',
            self::Archive => 'Archivé',
        };
    }
}
