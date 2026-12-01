<?php

namespace App\Enums;

enum DiagnosticRiskLevel: string
{
    case Critique = 'critique';
    case Modere = 'modere';
    case Maitrise = 'maitrise';

    public function label(): string
    {
        return match ($this) {
            self::Critique => 'Critique',
            self::Modere => 'Modéré',
            self::Maitrise => 'Maîtrisé',
        };
    }
}
