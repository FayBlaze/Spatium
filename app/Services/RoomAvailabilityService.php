<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\JenisRuangan;
use App\Enums\StatusRuangan;
use App\Models\BorrowingDetail;
use App\Models\Room;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class RoomAvailabilityService
{
    public const STATUS_TERSEDIA = 'tersedia';
    public const STATUS_DIGUNAKAN = 'digunakan';
    public const STATUS_MAINTENANCE = 'maintenance';

    public function isAvailableForAula(
        Room $room,
        string|CarbonInterface $tanggalMulai,
        string|CarbonInterface $tanggalSelesai,
        ?int $ignoreDetailId = null
    ): bool {
        if ($room->status === StatusRuangan::MAINTENANCE) {
            return false;
        }

        $startDate = Carbon::parse($tanggalMulai)->toDateString();
        $endDate = Carbon::parse($tanggalSelesai)->toDateString();

        return ! $this->hasAulaConflict($room, $startDate, $endDate, $ignoreDetailId);
    }

    public function isAvailableForKelas(
        Room $room,
        string|CarbonInterface $tanggal,
        string $jamMulai,
        string $jamSelesai,
        ?int $ignoreDetailId = null
    ): bool {
        if ($room->status === StatusRuangan::MAINTENANCE) {
            return false;
        }

        $date = Carbon::parse($tanggal)->toDateString();
        $startTime = $this->normalizeTime($jamMulai);
        $endTime = $this->normalizeTime($jamSelesai);

        return ! $this->hasKelasConflict($room, $date, $startTime, $endTime, $ignoreDetailId);
    }

    public function hasAulaConflict(
        Room $room,
        string $tanggalMulai,
        string $tanggalSelesai,
        ?int $ignoreDetailId = null
    ): bool {
        return BorrowingDetail::query()
            ->active()
            ->where('rooms_id', $room->id)
            ->when($ignoreDetailId !== null, fn ($q) => $q->where('id', '!=', $ignoreDetailId))
            ->whereDate('tanggal_mulai', '<=', $tanggalSelesai)
            ->whereDate('tanggal_selesai', '>=', $tanggalMulai)
            ->exists();
    }

    public function hasKelasConflict(
        Room $room,
        string $tanggal,
        string $jamMulai,
        string $jamSelesai,
        ?int $ignoreDetailId = null
    ): bool {
        $startTime = $this->normalizeTime($jamMulai);
        $endTime = $this->normalizeTime($jamSelesai);

        return BorrowingDetail::query()
            ->active()
            ->where('rooms_id', $room->id)
            ->when($ignoreDetailId !== null, fn ($q) => $q->where('id', '!=', $ignoreDetailId))
            ->whereDate('tanggal', $tanggal)
            ->where('jam_mulai', '<', $endTime)
            ->where('jam_selesai', '>', $startTime)
            ->exists();
    }

    /**
     * Evaluates room availability for public catalog or point-in-time checks.
     *
     * @return array{code: string, label: string, available: bool}
     */
    public function getAvailabilityStatus(
        Room $room,
        string|CarbonInterface|null $date = null,
        ?string $jamMulai = null,
        ?string $jamSelesai = null
    ): array {
        if ($room->status === StatusRuangan::MAINTENANCE) {
            return [
                'code' => self::STATUS_MAINTENANCE,
                'label' => 'Maintenance',
                'available' => false,
            ];
        }

        $targetMoment = $date ? Carbon::parse($date) : now();
        $targetDate = $targetMoment->toDateString();

        if ($room->jenis === JenisRuangan::AULA) {
            $inUse = $this->hasAulaConflict($room, $targetDate, $targetDate);
        } else {
            if ($jamMulai !== null && $jamSelesai !== null) {
                $inUse = $this->hasKelasConflict($room, $targetDate, $jamMulai, $jamSelesai);
            } else {
                $checkTime = $jamMulai !== null
                    ? $this->normalizeTime($jamMulai)
                    : $targetMoment->format('H:i:s');

                $inUse = BorrowingDetail::query()
                    ->active()
                    ->where('rooms_id', $room->id)
                    ->whereDate('tanggal', $targetDate)
                    ->where('jam_mulai', '<=', $checkTime)
                    ->where('jam_selesai', '>', $checkTime)
                    ->exists();
            }
        }

        if ($inUse) {
            return [
                'code' => self::STATUS_DIGUNAKAN,
                'label' => 'Sedang Digunakan',
                'available' => false,
            ];
        }

        return [
            'code' => self::STATUS_TERSEDIA,
            'label' => 'Tersedia',
            'available' => true,
        ];
    }

    /**
     * Returns active upcoming bookings for a room.
     *
     * @return Collection<int, BorrowingDetail>
     */
    public function getUpcomingBookings(Room $room, ?CarbonInterface $from = null): Collection
    {
        $fromDate = ($from ?? now())->toDateString();

        return BorrowingDetail::query()
            ->active()
            ->with(['borrowing.patron'])
            ->where('rooms_id', $room->id)
            ->where(function ($query) use ($room, $fromDate): void {
                if ($room->jenis === JenisRuangan::AULA) {
                    $query->whereDate('tanggal_selesai', '>=', $fromDate);
                } else {
                    $query->whereDate('tanggal', '>=', $fromDate);
                }
            })
            ->orderByRaw('COALESCE(tanggal_mulai, tanggal) ASC')
            ->orderBy('jam_mulai')
            ->get();
    }

    private function normalizeTime(string $time): string
    {
        return strlen($time) === 5 ? $time.':00' : $time;
    }
}