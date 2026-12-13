<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BorrowingDetail extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'borrowings_detail';

    protected $fillable = [
        'borrowings_id',
        'rooms_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'tanggal_mulai',
        'tanggal_selesai',
        'validasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'validasi' => 'boolean',
        ];
    }

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(Borrowing::class, 'borrowings_id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'rooms_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->whereNull('borrowings_detail.deleted_at')
            ->whereHas('borrowing', fn (Builder $q): Builder => $q->whereNull('borrowings.deleted_at'));
    }

    public function formattedSchedule(): string
    {
        if ($this->tanggal_mulai && $this->tanggal_selesai) {
            if ($this->tanggal_mulai->equalTo($this->tanggal_selesai)) {
                return $this->tanggal_mulai->format('d M Y');
            }

            return $this->tanggal_mulai->format('d M Y').' - '.$this->tanggal_selesai->format('d M Y');
        }

        if ($this->tanggal) {
            $mulai = substr((string) $this->jam_mulai, 0, 5);
            $selesai = substr((string) $this->jam_selesai, 0, 5);

            return $this->tanggal->format('d M Y')." ({$mulai} - {$selesai})";
        }

        return '-';
    }
}