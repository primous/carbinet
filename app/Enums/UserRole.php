<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Collaborateur = 'collaborateur';
    case Secretariat = 'secretariat';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Associé-Gérant (Super Admin)',
            self::Collaborateur => 'Collaborateur fiscal & juridique',
            self::Secretariat => 'Secrétariat & Accueil',
        };
    }
}
