<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canManageUsers();
    }

    public function view(User $user, User $model): bool
    {
        if ($user->id === $model->id) {
            return true;
        }

        return $user->canManageUsers();
    }

    public function create(User $user): bool
    {
        return $user->canManageUsers();
    }

    public function update(User $user, User $model): bool
    {
        if ($user->id === $model->id) {
            return true;
        }

        if ($model->isRoot() && !$user->isRoot()) {
            return false;
        }

        return $user->canManageUsers();
    }

    public function delete(User $user, User $model): bool
    {
        if ($user->id === $model->id) {
            return false;
        }

        if ($model->isRoot()) {
            return false;
        }

        return $user->isRoot();
    }

    public function restore(User $user, User $model): bool
    {
        return $user->isRoot();
    }

    public function forceDelete(User $user, User $model): bool
    {
        return $user->isRoot() && !$model->isRoot();
    }

    public function changeRole(User $user, User $model): bool
    {
        return $user->id !== $model->id && $user->isRoot();
    }

    public function activate(User $user, User $model): bool
    {
        if ($user->id === $model->id) {
            return false;
        }

        if ($model->isRoot()) {
            return $user->isRoot();
        }

        return $user->canManageUsers();
    }

    public function deactivate(User $user, User $model): bool
    {
        if ($user->id === $model->id) {
            return false;
        }

        if ($model->isRoot()) {
            return $user->isRoot();
        }

        return $user->canManageUsers();
    }
}
