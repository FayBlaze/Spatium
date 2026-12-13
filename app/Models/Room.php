<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\JenisRuangan;
use App\Enums\StatusRuangan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Room extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'rooms';

    protected $fillable = [
        'buildings_id',
        'nama',
        'jenis',
        'kapasitas',
        'sound',
        'projector',
        'videotron',
        'perlu_validasi',
        'status',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'jenis' => JenisRuangan::class,
            'status' => StatusRuangan::class,
            'kapasitas' => 'integer',
            'sound' => 'boolean',
            'projector' => 'boolean',
            'videotron' => 'boolean',
            'perlu_validasi' => 'boolean',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class, 'buildings_id');
    }

    public function borrowingDetails(): HasMany
    {
        return $this->hasMany(BorrowingDetail::class, 'rooms_id');
    }

    public function isMaintenance(): bool
    {
        return $this->status === StatusRuangan::MAINTENANCE;
    }

    public function isAula(): bool
    {
        return $this->jenis === JenisRuangan::AULA;
    }

    public function isKelas(): bool
    {
        return $this->jenis === JenisRuangan::KELAS;
    }

    public function requiresValidation(): bool
    {
        return $this->isAula() && $this->perlu_validasi;
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        return Storage::disk('public')->url($this->foto);
    }

    public function scopeForAdmin(Builder $query, Admin $admin): Builder
    {
        if ($admin->isSuperAdmin()) {
            return $query;
        }

        return $query->where('buildings_id', $admin->buildings_id);
    }
}