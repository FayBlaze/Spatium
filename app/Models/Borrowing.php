<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\JenisRuangan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Borrowing extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'borrowings';

    protected $fillable = [
        'kode',
        'jenis',
        'patrons_id',
        'admins_id',
        'keperluan',
    ];

    protected function casts(): array
    {
        return [
            'jenis' => JenisRuangan::class,
        ];
    }

    public function patron(): BelongsTo
    {
        return $this->belongsTo(Patron::class, 'patrons_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admins_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(BorrowingDetail::class, 'borrowings_id');
    }

    public function scopeForAdmin(Builder $query, Admin $admin): Builder
    {
        if ($admin->isSuperAdmin()) {
            return $query;
        }

        return $query->whereHas('details', function (Builder $detailQuery) use ($admin): void {
            $detailQuery->withTrashed()->whereHas('room', function (Builder $roomQuery) use ($admin): void {
                $roomQuery->withTrashed()->where('buildings_id', $admin->buildings_id);
            });
        });
    }

    public function hasPendingValidation(): bool
    {
        return $this->details->contains(fn (BorrowingDetail $detail): bool => ! $detail->validasi);
    }
}