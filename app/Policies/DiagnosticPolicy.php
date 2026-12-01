<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Diagnostic;
use App\Models\User;

class DiagnosticPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::Collaborateur, UserRole::Secretariat);
    }

    public function view(User $user, Diagnostic $diagnostic): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::Collaborateur);
    }

    public function update(User $user, Diagnostic $diagnostic): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::Collaborateur);
    }

    public function delete(User $user, Diagnostic $diagnostic): bool
    {
        return $user->isSuperAdmin();
    }
}
