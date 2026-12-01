<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Service;
use App\Models\User;

class ServicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::Collaborateur);
    }

    public function view(User $user, Service $service): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, Service $service): bool
    {
        return $user->isSuperAdmin();
    }

    public function delete(User $user, Service $service): bool
    {
        return $user->isSuperAdmin();
    }

    public function restore(User $user, Service $service): bool
    {
        return $user->isSuperAdmin();
    }
}
