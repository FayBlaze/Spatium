<?php

declare(strict_types=1);

namespace App\Enums;

enum Peran: string
{
    case SUPER = 'super';
    case BIASA = 'biasa';

    public function label(): string
    {
        return match ($this) {
            self::SUPER => 'Super Admin',
            self::BIASA => 'Admin Gedung',
        };
    }
}