<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        $this->call([
            AdminSeeder::class,
            BuildingSeeder::class,
            RoomSeeder::class,
            PatronSeeder::class,
            BorrowingSeeder::class,
        ]);
    }
}
