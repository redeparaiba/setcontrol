<?php

namespace App\Enums;

enum RoleSlug: string
{
    case Root   = 'root';
    case Admin  = 'admin';
    case Gestor = 'gestor';
    case User   = 'user';

    public function label(): string
    {
        return match ($this) {
            self::Root   => 'Super Admin',
            self::Admin  => 'Administrador',
            self::Gestor => 'Gestor',
            self::User   => 'Usuário',
        };
    }
}
