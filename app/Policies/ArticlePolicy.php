<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::Collaborateur);
    }

    public function view(User $user, Article $article): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::Collaborateur);
    }

    public function update(User $user, Article $article): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::Collaborateur);
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->isSuperAdmin();
    }

    public function restore(User $user, Article $article): bool
    {
        return $user->isSuperAdmin();
    }
}
