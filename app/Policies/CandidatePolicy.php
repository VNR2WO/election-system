<?php

namespace App\Policies;

use App\Models\Candidate;
use App\Models\User;

class CandidatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isApproved();
    }

    public function view(User $user, Candidate $candidate): bool
    {
        if (! $user->isApproved()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $candidate->user_id === $user->id && ! $candidate->trashed();
    }

    public function create(User $user): bool
    {
        return $user->isApproved();
    }

    public function update(User $user, Candidate $candidate): bool
    {
        if (! $user->isApproved()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $candidate->user_id === $user->id && ! $candidate->trashed();
    }

    public function delete(User $user, Candidate $candidate): bool
    {
        return $user->isApproved() && $user->isAdmin() && ! $candidate->trashed();
    }

    public function requestDeletion(User $user, Candidate $candidate): bool
    {
        return $user->isApproved()
            && $user->isUser()
            && $candidate->user_id === $user->id
            && ! $candidate->trashed();
    }

    public function restore(User $user, Candidate $candidate): bool
    {
        return $user->isApproved() && $user->isAdmin() && $candidate->trashed();
    }

    public function forceDelete(User $user, Candidate $candidate): bool
    {
        return $user->isApproved() && $user->isAdmin();
    }
}
