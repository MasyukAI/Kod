<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

final class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'System',
            'email' => 'system@kod.to',
            'password' => bcrypt('123'),
        ]);

        $company = Company::factory()
            ->create([
                'user_id' => $user->id,
                'name' => 'Kod',
                'personal_company' => true,
            ]);

        Role::create(['name' => 'system', 'team_id' => $company->id]);

        Role::create(['name' => 'super', 'team_id' => $company->id]);

        Role::create(['name' => 'hq', 'team_id' => $company->id]);

        Role::create(['name' => 'admin', 'team_id' => $company->id]);

        setPermissionsTeamId($company->id);

        $user->assignRole('system');

        User::factory()->create([
            'name' => 'Super',
            'email' => 'super@kod.to',
            'password' => bcrypt('123'),
        ])->assignRole('super');

        User::factory()->create([
            'name' => 'User',
            'email' => 'user@kod.to',
            'password' => bcrypt('123'),
        ]);

//        CompanyUser::factory()
//            ->create([
//                'user_id' => $user->id,
//                'company_id' => $company->id,
//                'role' => 'super',
//            ]);

        //            ->assignRole('super');
        //

        //            ->assignRole('system');
        //
        //        User::factory()->create([
        //            'name' => 'Honey',
        //            'email' => 'norhoneyza@gmail.com',
        //            'password' => bcrypt('123'),
        //        ])->assignRole('hq');
        //
        //        User::factory()->create([
        //            'name' => 'Ammar',
        //            'email' => 'ammar@masyuk.com',
        //            'password' => bcrypt('123'),
        //        ])->assignRole('hq');
        //
        //        User::factory()->create([
        //            'name' => 'Kauthar',
        //            'email' => 'kauthar@masyuk.com',
        //            'password' => bcrypt('123'),
        //        ])->assignRole('hq');
        //
        //        User::factory()->create([
        //            'name' => 'Umar',
        //            'email' => 'umar@maxx.my',
        //            'password' => bcrypt('123'),
        //        ])->assignRole('hq');
        //
        //        User::factory()->create([
        //            'name' => 'Ezaq',
        //            'email' => 'eezaq@maxx.my',
        //            'password' => bcrypt('123'),
        //        ])->assignRole('hq');
        //
        //        User::factory()->create([
        //            'name' => 'Jenny',
        //            'email' => 'jenny@maxx.my',
        //            'password' => bcrypt('123'),
        //        ])->assignRole('hq');
        //
        //        User::factory()->create([
        //            'name' => 'Rima',
        //            'email' => 'rima@maxx.my',
        //            'password' => bcrypt('123'),
        //        ])->assignRole('hq');
        //
        //        User::factory()->create([
        //            'name' => 'Fariz',
        //            'email' => 'fariz@masyuk.com',
        //            'password' => bcrypt('123'),
        //        ])->assignRole('admin');
    }
}
