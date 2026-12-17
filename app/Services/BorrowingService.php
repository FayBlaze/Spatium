<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\JenisRuangan;
use App\Enums\StatusRuangan;
use App\Exceptions\BookingConflictException;
use App\Models\Admin;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BorrowingService
{
    public function __construct(
        private readonly RoomAvailabilityService $availabilityService
    ) {}

    /**
     * @param array<string, mixed> $data
     * @throws BookingConflictException
     */
    public function create(array $data, Admin $admin): Borrowing
    {
        $room = Room::query()->findOrFail((int) $data['rooms_id']);
        $jenis = $room->jenis;

        $this->assertBuildingAccess($room, $admin);
        $this->assertRoomAvailable($room, $data);

        return DB::transaction(function () use ($data, $admin, $room, $jenis): Borrowing {
            /** @var Room $lockedRoom */
            $lockedRoom = Room::query()
                ->whereKey($room->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->assertBuildingAccess($lockedRoom, $admin);
            if ($lockedRoom->jenis !== $jenis || ($data['jenis'] ?? $jenis->value) !== $jenis->value) {
                throw new BookingConflictException('Jenis ruangan berubah. Muat ulang formulir.');
            }
            $this->assertRoomAvailable($lockedRoom, $data);

            $borrowing = Borrowing::query()->create([
                'kode' => $this->generateUniqueCode($jenis),
                'jenis' => $jenis,
                'patrons_id' => (int) $data['patrons_id'],
                'admins_id' => $admin->id,
                'keperluan' => $data['keperluan'],
            ]);

            $needsValidation = $lockedRoom->requiresValidation();

            $detailPayload = [
                'borrowings_id' => $borrowing->id,
                'rooms_id' => $lockedRoom->id,
                'validasi' => ! $needsValidation,
            ];

            if ($jenis === JenisRuangan::AULA) {
                $detailPayload['tanggal_mulai'] = Carbon::parse($data['tanggal_mulai'])->toDateString();
                $detailPayload['tanggal_selesai'] = Carbon::parse($data['tanggal_selesai'])->toDateString();
            } else {
                $detailPayload['tanggal'] = Carbon::parse($data['tanggal'])->toDateString();
                $detailPayload['jam_mulai'] = $this->normalizeTime((string) $data['jam_mulai']);
                $detailPayload['jam_selesai'] = $this->normalizeTime((string) $data['jam_selesai']);
            }

            BorrowingDetail::query()->create($detailPayload);

            return $borrowing->load(['patron', 'admin', 'details.room.building']);
        }, 3);
    }

    public function validateDetail(BorrowingDetail $detail): BorrowingDetail
    {
        return DB::transaction(function () use ($detail): BorrowingDetail {
            Borrowing::query()->lockForUpdate()->findOrFail($detail->borrowings_id);
            $current = BorrowingDetail::query()->lockForUpdate()->findOrFail($detail->id);
            if ($current->validasi) {
                return $current;
            }
            if ($current->hasEnded() || $current->room->trashed() || $current->room->isMaintenance()) {
                throw new BookingConflictException('Jadwal sudah berakhir atau ruangan tidak tersedia.');
            }
            $current->update(['validasi' => true]);

            return $current;
        });
    }

    public function cancel(Borrowing $borrowing): void
    {
        DB::transaction(function () use ($borrowing): void {
            $current = Borrowing::query()->lockForUpdate()->findOrFail($borrowing->id);
            if (! $current->canCancel()) {
                throw new BookingConflictException('Peminjaman tanpa jadwal atau yang sudah berakhir tidak dapat dibatalkan.');
            }
            $current->details()->delete();
            $current->delete();
        });
    }

    /**
     * @param array<string, mixed> $data
     * @throws BookingConflictException
     */
    private function assertRoomAvailable(Room $room, array $data): void
    {
        if ($room->status === StatusRuangan::MAINTENANCE) {
            throw new BookingConflictException("Ruangan {$room->nama} sedang dalam status maintenance dan tidak dapat dipesan.");
        }

        if ($room->jenis === JenisRuangan::AULA) {
            $available = $this->availabilityService->isAvailableForAula(
                $room,
                (string) $data['tanggal_mulai'],
                (string) $data['tanggal_selesai']
            );

            if (! $available) {
                throw new BookingConflictException("Aula {$room->nama} sudah memiliki peminjaman aktif pada rentang tanggal tersebut.");
            }

            return;
        }

        $available = $this->availabilityService->isAvailableForKelas(
            $room,
            (string) $data['tanggal'],
            (string) $data['jam_mulai'],
            (string) $data['jam_selesai']
        );

        if (! $available) {
            throw new BookingConflictException("Kelas {$room->nama} memiliki konflik jadwal pada tanggal dan rentang jam tersebut.");
        }
    }

    private function assertBuildingAccess(Room $room, Admin $admin): void
    {
        if (! $admin->canManageBuilding((int) $room->buildings_id)) {
            throw new BookingConflictException('Anda tidak memiliki izin membuat peminjaman pada gedung ruangan ini.');
        }
    }

    private function generateUniqueCode(JenisRuangan $jenis): string
    {
        $prefix = $jenis === JenisRuangan::AULA ? 'BRM-AUL' : 'BRM-KLS';
        $datePart = now()->format('Ymd');

        do {
            $code = sprintf('%s-%s-%s', $prefix, $datePart, strtoupper(Str::random(5)));
        } while (Borrowing::withTrashed()->where('kode', $code)->exists());

        return $code;
    }

    private function normalizeTime(string $time): string
    {
        return strlen($time) === 5 ? $time.':00' : $time;
    }
}
