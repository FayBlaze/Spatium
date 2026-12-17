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

        // A booking with rooms from multiple buildings requires a super admin.
        return $query->whereDoesntHave('details', fn (Builder $q) => $q->withTrashed()
            ->whereHas('room', fn (Builder $r) => $r->where('buildings_id', '!=', $admin->buildings_id)))
            ->whereHas('details', fn (Builder $q) => $q->withTrashed()
                ->whereHas('room', fn (Builder $r) => $r->where('buildings_id', $admin->buildings_id)));
    }

    public function canCancel(): bool
    {
        return ! $this->trashed() && $this->details->isNotEmpty()
            && $this->details->every(fn (BorrowingDetail $detail) => ! $detail->hasEnded());
    }

    public function hasEnded(): bool
    {
        return $this->details->every(fn (BorrowingDetail $detail) => $detail->hasEnded());
    }

    public function hasPendingValidation(): bool
    {
        return $this->details->contains(fn (BorrowingDetail $detail): bool => ! $detail->validasi);
    }
}
