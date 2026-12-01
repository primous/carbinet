<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\RendezVous;
use App\Models\User;

class RendezVousPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::Collaborateur, UserRole::Secretariat);
    }

    public function view(User $user, RendezVous $rendezVous): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, RendezVous $rendezVous): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, RendezVous $rendezVous): bool
    {
        return $user->isSuperAdmin();
    }
}
