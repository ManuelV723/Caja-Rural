<?php

namespace App\Enums;

enum UserRole: string
{
    case GERENTE = 'gerente';
    case TESORERO = 'tesorero';
    case SOCIO = 'socio';

    public function label(): string
    {
        return match ($this) {
            self::GERENTE => 'Administrador · Gerencia',
            self::TESORERO => 'Caja · Tesorería',
            self::SOCIO => 'Socio',
        };
    }

    public function isAdministrative(): bool
    {
        return $this !== self::SOCIO;
    }
}
