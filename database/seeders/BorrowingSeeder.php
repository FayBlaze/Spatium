<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Room;
use App\Models\Patron;
use App\Models\Borrowing;
use App\Services\BorrowingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        $admin = Admin::where(
            'email', 'admin@spatium.test'
        )->firstOrFail();

        $service = app(BorrowingService::class);

        $borrowings = [
            [
                'room' => 'Aula A',
                'patron' => 'DEMO001',
                'keperluan' => '[DEMO] Seminar teknologi',
                'tanggal_mulai' => now()->addDays(2)->toDateString(),
                'tanggal_selesai' => now()->addDays(3)->toDateString(),
                'approved' => false,
            ],
            [
                'room' => 'Aula B',
                'patron' => 'DEMO002',
                'keperluan' => '[DEMO] Workshop pemrograman',
                'tanggal_mulai' => now()->addDays(4)->toDateString(),
                'tanggal_selesai' => now()->addDays(4)->toDateString(),
                'approved' => true,
            ],
            [
                'room' => 'Kelas A101',
                'patron' => 'DEMO003',
                'keperluan' => '[DEMO] Diskusi kelompok',
                'tanggal' => now()->addDay()->toDateString(),
                'jam_mulai' => '09:00',
                'jam_selesai' => '11:00',
                'approved' => true,
            ],
            [
                'room' => 'Kelas B101',
                'patron' => 'DEMO004',
                'keperluan' => '[DEMO] Rapat organisasi',
                'tanggal' => now()->addDays(2)->toDateString(),
                'jam_mulai' => '13:00',
                'jam_selesai' => '15:00',
                'approved' => true,
            ],
            [
                'room' => 'Kelas C101',
                'patron' => 'DEMO005',
                'keperluan' => '[DEMO] Kegiatan praktikum',
                'tanggal' => now()->subDays(3)->toDateString(),
                'jam_mulai' => '08:00',
                'jam_selesai' => '10:00',
                'approved' => true,
            ],
        ];

        DB::transaction(function () use (
            $borrowings,
            $admin,
            $service
        ): void {
            foreach ($borrowings as $data) {
                $patron = Patron::where(
                    'uid', $data['patron']
                )->firstOrFail();

                if (Borrowing::withTrashed()
                    ->where('patrons_id', $patron->id)
                    ->where('admins_id', $admin->id)
                    ->where('keperluan', $data['keperluan'])
                    ->exists()) {
                    continue;
                }

                $room = Room::where(
                    'nama', $data['room']
                )->firstOrFail();

                $payload = [
                    'patrons_id' => $patron->id,
                    'rooms_id' => $room->id,
                    'keperluan' => $data['keperluan'],
                ];

                if ($room->isAula()) {
                    $payload['tanggal_mulai'] =
                        $data['tanggal_mulai'];

                    $payload['tanggal_selesai'] =
                        $data['tanggal_selesai'];
                } else {
                    $payload['tanggal'] = $data['tanggal'];
                    $payload['jam_mulai'] = $data['jam_mulai'];
                    $payload['jam_selesai'] = $data['jam_selesai'];
                }

                $borrowing = $service->create(
                    $payload,
                    $admin
                );

                if ($data['approved']) {
                    foreach ($borrowing->details as $detail) {
                        $service->validateDetail($detail);
                    }
                }
            }
        });
    }
}
