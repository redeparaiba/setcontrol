<?php

namespace App\Enums;

enum EquipmentStatus: string
{
    case Available = 'available';
    case Reserved = 'reserved';
    case InUse = 'in_use';
    case Maintenance = 'maintenance';
    case Unavailable = 'unavailable';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Disponível',
            self::Reserved => 'Reservado',
            self::InUse => 'Em Uso',
            self::Maintenance => 'Em Manutenção',
            self::Unavailable => 'Indisponível',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Available => 'success',
            self::Reserved => 'info',
            self::InUse => 'warning',
            self::Maintenance => 'danger',
            self::Unavailable => 'secondary',
        };
    }

    /**
     * Status que impedem reserva/alteracao automatica.
     */
    public function isAdminLocked(): bool
    {
        return in_array($this, [self::Maintenance, self::Unavailable], true);
    }
}
