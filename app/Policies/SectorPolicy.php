<?php

namespace App\Policies;

use App\Models\Sector;
use App\Models\User;

class SectorPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccessAdmin();
    }

    public function view(User $user, Sector $sector): bool
    {
        return $user->canAccessAdmin();
    }

    public function create(User $user): bool
    {
        return $user->canAccessAdmin();
    }

    public function update(User $user, Sector $sector): bool
    {
        return $user->canAccessAdmin();
    }

    public function delete(User $user, Sector $sector): bool
    {
        return $user->canAccessAdmin();
    }
}
