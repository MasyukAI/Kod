<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;
use Nnjeim\World\Actions\SeedAction;

final class WorldSeeder extends Seeder
{
    public function run(): void
    {
        if (Country::count() === 0) {
            $this->call([
                SeedAction::class,
            ]);
        }
    }
}
