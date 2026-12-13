<?php

namespace App\Policies;

use App\Models\PoliticalParty;
use App\Models\User;

class PoliticalPartyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isApproved() && $user->isAdmin();
    }

    public function view(User $user, PoliticalParty $politicalParty): bool
    {
        return $user->isApproved() && $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isApproved() && $user->isAdmin();
    }

    public function update(User $user, PoliticalParty $politicalParty): bool
    {
        return $user->isApproved() && $user->isAdmin();
    }

    public function delete(User $user, PoliticalParty $politicalParty): bool
    {
        return $user->isApproved() && $user->isAdmin();
    }
}
