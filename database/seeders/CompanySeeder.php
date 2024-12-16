<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

final class CompanySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //        Company::factory()
        //            ->create([
        //                'user_id' => 1,
        //                'name' => 'app',
        //                'personal_company' => true,
        //            ]);
        //        Company::factory()
        //            ->create([
        //                'user_id' => 1,
        //                'name' => 'app',
        //                'personal_company' => true,
        //            ]);

        //        setPermissionsTeamId(1);
        //
        //        User::factory()->create([
        //            'name' => 'System',
        //            'email' => 'system@masyuk.com',
        //            'password' => bcrypt('123'),
        //            'current_company_id' => 1,
        //        ])->assignRole('system');
        //
        //        $user = User::factory()->create([
        //            'name' => 'Saiffil',
        //            'email' => 'saiffil@maxx.my',
        //            'password' => bcrypt('123'),
        //            'current_company_id' => 1,
        //        ])->assignRole('super');
        //
        //        (new AddCompanyEmployee)->add($user, $company, 'saiffil@maxx.my', 'koder');
    }
}
