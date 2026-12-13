<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Building;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        $buildings = [
            [
                'nama' => 'Gedung A',
                'kode' => 'GDA',
                'alamat' => 'Area Kampus A',
            ],
            [
                'nama' => 'Gedung B',
                'kode' => 'GDB',
                'alamat' => 'Area Kampus B',
            ],
            [
                'nama' => 'Gedung C',
                'kode' => 'GDC',
                'alamat' => 'Area Kampus C',
            ],
        ];

        foreach ($buildings as $building) {
            Building::firstOrCreate(
                ['kode' => $building['kode']],
                $building
            );
        }
    }
}
