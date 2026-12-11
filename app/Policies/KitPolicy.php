<?php

namespace App\Policies;

use App\Models\Kit;
use App\Models\User;

class KitPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Kit $kit): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->canAccessAdmin();
    }

    public function update(User $user, Kit $kit): bool
    {
        return $user->canAccessAdmin();
    }

    public function delete(User $user, Kit $kit): bool
    {
        return $user->isRoot() || $user->isAdmin();
    }

    public function restore(User $user, Kit $kit): bool
    {
        return $user->isRoot();
    }

    public function forceDelete(User $user, Kit $kit): bool
    {
        return $user->isRoot();
    }
}
