<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class BookingConflictException extends RuntimeException
{
    public function __construct(string $message = 'Ruangan tidak tersedia pada jadwal yang dipilih.')
    {
        parent::__construct($message);
    }
}