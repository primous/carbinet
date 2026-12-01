<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\MessageContact;
use App\Models\User;

class MessageContactPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::Collaborateur, UserRole::Secretariat);
    }

    public function view(User $user, MessageContact $messageContact): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, MessageContact $messageContact): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::Secretariat);
    }

    public function delete(User $user, MessageContact $messageContact): bool
    {
        return $user->isSuperAdmin();
    }
}
