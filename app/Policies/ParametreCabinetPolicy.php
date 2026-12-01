<?php

namespace App\Policies;

use App\Models\ParametreCabinet;
use App\Models\User;

class ParametreCabinetPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function view(User $user, ParametreCabinet $parametreCabinet): bool
    {
        return $user->isSuperAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, ParametreCabinet $parametreCabinet): bool
    {
        return $user->isSuperAdmin();
    }

    public function delete(User $user, ParametreCabinet $parametreCabinet): bool
    {
        return false;
    }
}
