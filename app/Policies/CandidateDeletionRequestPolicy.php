<?php

namespace App\Policies;

use App\Models\CandidateDeletionRequest;
use App\Models\User;

class CandidateDeletionRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isApproved();
    }

    public function view(User $user, CandidateDeletionRequest $deletionRequest): bool
    {
        if (! $user->isApproved()) {
            return false;
        }

        return $user->isAdmin() || $deletionRequest->requested_by === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isApproved() && $user->isUser();
    }

    public function approve(User $user, CandidateDeletionRequest $deletionRequest): bool
    {
        return $user->isApproved() && $user->isAdmin() && $deletionRequest->isPending();
    }

    public function reject(User $user, CandidateDeletionRequest $deletionRequest): bool
    {
        return $user->isApproved() && $user->isAdmin() && $deletionRequest->isPending();
    }
}
