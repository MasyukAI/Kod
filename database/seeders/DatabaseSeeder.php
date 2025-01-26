<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

final class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
//            ShieldSeeder::class,
            UserSeeder::class,
//            CompanySeeder::class,
//            EmployeeshipSeeder::class,
            ActionTypeSeeder::class,
            PresetSeeder::class,
//            KodSeeder::class,
//            QrSeeder::class,
//            MediaSeeder::class,
//            WorldSeeder::class,
        ]);
    }
}
