<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Pilier;
use App\Models\User;

class PilierPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::Collaborateur);
    }

    public function view(User $user, Pilier $pilier): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, Pilier $pilier): bool
    {
        return $user->isSuperAdmin();
    }

    public function delete(User $user, Pilier $pilier): bool
    {
        return $user->isSuperAdmin();
    }
}
