<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isApproved() && $user->isAdmin();
    }

    public function view(User $user, User $model): bool
    {
        return $user->isApproved() && $user->isAdmin();
    }

    public function update(User $user, User $model): bool
    {
        return $user->isApproved() && $user->isAdmin();
    }

    public function deactivate(User $user, User $model): bool
    {
        return $user->isApproved() && $user->isAdmin() && $user->id !== $model->id;
    }

    public function approve(User $user, User $model): bool
    {
        return $user->isApproved() && $user->isAdmin();
    }

    public function reject(User $user, User $model): bool
    {
        return $user->isApproved() && $user->isAdmin() && $user->id !== $model->id;
    }
}
