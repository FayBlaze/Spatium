<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patron extends Model
{
    use HasFactory;

    protected $table = 'patrons';

    protected $fillable = [
        'uid',
        'nama',
        'instansi',
        'no_hp',
    ];

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'patrons_id');
    }

    public function hasBorrowingHistory(): bool
    {
        return $this->borrowings()->withTrashed()->exists();
    }
}