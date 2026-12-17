<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\JenisRuangan;
use App\Enums\StatusRuangan;
use App\Models\Building;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        $buildings = [
            'GDA' => ['A', 200, 40],
            'GDB' => ['B', 150, 35],
            'GDC' => ['C', 100, 30],
        ];

        foreach ($buildings as $kode => $data) {
            [$label, $kapasitasAula, $kapasitasKelas] = $data;

            $building = Building::where('kode', $kode)->firstOrFail();

            $rooms = [
                [
                    'nama' => "Aula {$label}",
                    'jenis' => JenisRuangan::AULA,
                    'kapasitas' => $kapasitasAula,
                    'sound' => true,
                    'projector' => true,
                    'videotron' => true,
                    'perlu_validasi' => true,
                    'status' => $label === 'C'
                        ? StatusRuangan::MAINTENANCE
                        : StatusRuangan::TERSEDIA,
                ],
                [
                    'nama' => "Kelas {$label}101",
                    'jenis' => JenisRuangan::KELAS,
                    'kapasitas' => $kapasitasKelas,
                    'sound' => false,
                    'projector' => true,
                    'videotron' => false,
                    'perlu_validasi' => false,
                    'status' => StatusRuangan::TERSEDIA,
                ],
                [
                    'nama' => "Kelas {$label}102",
                    'jenis' => JenisRuangan::KELAS,
                    'kapasitas' => $kapasitasKelas,
                    'sound' => false,
                    'projector' => true,
                    'videotron' => false,
                    'perlu_validasi' => false,
                    'status' => $label === 'A'
                        ? StatusRuangan::MAINTENANCE
                        : StatusRuangan::TERSEDIA,
                ],
            ];

            foreach ($rooms as $room) {
                Room::firstOrCreate(
                    [
                        'buildings_id' => $building->id,
                        'nama' => $room['nama'],
                    ],
                    $room
                );
            }
        }
    }
}
