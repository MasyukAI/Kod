<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'System',
            'email' => 'system@masyuk.com',
            'password' => bcrypt('123'),
        ])->assignRole('system');

        User::factory()->create([
            'name' => 'Saiffil',
            'email' => 'saiffil@maxx.my',
            'password' => bcrypt('123'),
        ])->assignRole('super');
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
