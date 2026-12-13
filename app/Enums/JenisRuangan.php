<?php

declare(strict_types=1);

namespace App\Enums;

enum JenisRuangan: string
{
    case AULA = 'aula';
    case KELAS = 'kelas';

    public function label(): string
    {
        return match ($this) {
            self::AULA => 'Aula',
            self::KELAS => 'Kelas',
        };
    }
}