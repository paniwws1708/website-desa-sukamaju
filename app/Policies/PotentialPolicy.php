<?php

namespace App\Policies;

use App\Models\Potential;
use App\Models\User;

class PotentialPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function view(User $user, Potential $potential): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function update(User $user, Potential $potential): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function delete(User $user, Potential $potential): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
