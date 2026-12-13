<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Peran;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    protected $table = 'admins';

    protected $fillable = [
        'buildings_id',
        'nama',
        'email',
        'password',
        'peran',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'peran' => Peran::class,
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class, 'buildings_id');
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'admins_id');
    }

    public function isSuperAdmin(): bool
    {
        return $this->peran === Peran::SUPER;
    }

    public function isRegularAdmin(): bool
    {
        return $this->peran === Peran::BIASA;
    }

    public function canManageBuilding(int $buildingId): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->buildings_id !== null && (int) $this->buildings_id === $buildingId;
    }
}