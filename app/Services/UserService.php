<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function create(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $data['password'] = Hash::make($data['password']);
            return User::create($data);
        });
    }

    public function update(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            if (isset($data['password']) && $data['password']) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            $user->update($data);
            return $user->fresh();
        });
    }

    public function delete(User $user): bool
    {
        return $user->delete();
    }

    public function restore(User $user): bool
    {
        return $user->restore();
    }

    public function activate(User $user): User
    {
        $user->update(['active' => true]);
        return $user->fresh();
    }

    public function deactivate(User $user): User
    {
        $user->update(['active' => false]);
        return $user->fresh();
    }

    public function changeRole(User $user, int $roleId): User
    {
        $user->update(['role_id' => $roleId]);
        return $user->fresh()->load('role');
    }

    public function resetPassword(User $user, string $newPassword): User
    {
        $user->update([
            'password' => Hash::make($newPassword),
            'login_attempts' => 0,
            'locked_until' => null,
        ]);
        return $user->fresh();
    }

    public function unlock(User $user): User
    {
        $user->update([
            'login_attempts' => 0,
            'locked_until' => null,
        ]);
        return $user->fresh();
    }
}
