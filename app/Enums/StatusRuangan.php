<?php

declare(strict_types=1);

namespace App\Enums;

enum StatusRuangan: string
{
    case TERSEDIA = 'tersedia';
    case MAINTENANCE = 'maintenance';

    public function label(): string
    {
        return match ($this) {
            self::TERSEDIA => 'Tersedia',
            self::MAINTENANCE => 'Maintenance',
        };
    }
}