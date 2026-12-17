<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Patron;
use Illuminate\Database\Seeder;

class PatronSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        $patrons = [
            [
                'uid' => 'DEMO001',
                'nama' => 'Ahmad Rizky',
                'instansi' => 'Teknologi Informasi',
                'no_hp' => '080000000001',
            ],
            [
                'uid' => 'DEMO002',
                'nama' => 'Nabila Putri',
                'instansi' => 'Sistem Informasi',
                'no_hp' => '080000000002',
            ],
            [
                'uid' => 'DEMO003',
                'nama' => 'Muhammad Farhan',
                'instansi' => 'Teknik Informatika',
                'no_hp' => '080000000003',
            ],
            [
                'uid' => 'DEMO004',
                'nama' => 'Aisyah Rahma',
                'instansi' => 'Manajemen',
                'no_hp' => '080000000004',
            ],
            [
                'uid' => 'DEMO005',
                'nama' => 'Fahri Ramadhan',
                'instansi' => 'Teknik Elektro',
                'no_hp' => '080000000005',
            ],
        ];

        foreach ($patrons as $patron) {
            Patron::firstOrCreate(
                ['uid' => $patron['uid']],
                $patron
            );
        }
    }
}
