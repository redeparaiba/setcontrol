<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case InUse = 'in_use';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pendente',
            self::Confirmed => 'Confirmada',
            self::InUse => 'Em Uso',
            self::Completed => 'Concluída',
            self::Cancelled => 'Cancelada',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Confirmed => 'info',
            self::InUse => 'primary',
            self::Completed => 'success',
            self::Cancelled => 'secondary',
        };
    }

    /**
     * Status que representam reservas ativas (nao finalizadas).
     */
    public function isActive(): bool
    {
        return in_array($this, [self::Pending, self::Confirmed, self::InUse], true);
    }

    /**
     * Status que permitem cancelamento.
     */
    public function isCancellable(): bool
    {
        return in_array($this, [self::Pending, self::Confirmed], true);
    }
}
