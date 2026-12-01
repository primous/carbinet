<?php

namespace App\Enums;

enum DiagnosticFollowUpStatus: string
{
    case Nouveau = 'nouveau';
    case Contacte = 'contacte';
    case ConvertiRdv = 'converti_rdv';
    case Archive = 'archive';

    public function label(): string
    {
        return match ($this) {
            self::Nouveau => 'Nouveau lead',
            self::Contacte => 'Contacté',
            self::ConvertiRdv => 'Converti en RDV',
            self::Archive => 'Archivé',
        };
    }
}
