<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Peran;
use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        Admin::firstOrCreate(
            [
                'email' => 'admin@spatium.test',
            ],
            [
                'buildings_id' => null,
                'nama' => 'Super Admin',
                'password' => 'SpatiumTest123!',
                'peran' => Peran::SUPER,
            ]
        );
    }
}
