<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Reservation $reservation): bool
    {
        return $user->canAccessAdmin() || $user->isGestor() || $reservation->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Reservation $reservation): bool
    {
        if ($user->canAccessAdmin()) {
            return true;
        }

        return $reservation->user_id === $user->id && $reservation->canBeCancelled();
    }

    public function delete(User $user, Reservation $reservation): bool
    {
        return $user->isRoot();
    }

    public function cancel(User $user, Reservation $reservation): bool
    {
        if (!$reservation->canBeCancelled()) {
            return false;
        }

        return $user->canAccessAdmin() || $reservation->user_id === $user->id;
    }

    public function confirm(User $user, Reservation $reservation): bool
    {
        return $user->canAccessAdmin() && $reservation->isPending();
    }

    public function checkout(User $user, Reservation $reservation): bool
    {
        return $user->canAccessAdmin() && $reservation->isConfirmed();
    }

    public function checkin(User $user, Reservation $reservation): bool
    {
        return $user->canAccessAdmin() && $reservation->isInUse();
    }
}
