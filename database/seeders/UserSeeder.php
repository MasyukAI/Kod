<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Saiffil',
            'email' => 'saiffil@maxx.my',
            'password' => bcrypt('123'),
        ])->assignRole('super');

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@masyuk.com',
            'password' => bcrypt('password'),
        ])->assignRole('admin');

        User::factory()->create([
            'name' => 'Fariz',
            'email' => 'fariz@maxx.my',
            'password' => bcrypt('123'),
        ])->assignRole('admin');

        User::factory()->create([
            'name' => 'Ammar',
            'email' => 'ammar@maxx.my',
            'password' => bcrypt('123'),
        ])->assignRole('koder');

        User::factory()->create([
            'name' => 'Umar',
            'email' => 'umar@maxx.my',
            'password' => bcrypt('123'),
        ])->assignRole('admin');

        User::factory()->create([
            'name' => 'Ezaq',
            'email' => 'eezaq@maxx.my',
            'password' => bcrypt('123'),
        ])->assignRole('admin');

        User::factory()->create([
            'name' => 'Sary',
            'email' => 'sary@maxx.my',
            'password' => bcrypt('123'),
        ])->assignRole('koder');

        User::factory()->create([
            'name' => 'Caprice',
            'email' => 'caprice@maxx.my',
            'password' => bcrypt('123'),
        ])->assignRole('koder');

        User::factory()->create([
            'name' => 'Jenny',
            'email' => 'jenny@maxx.my',
            'password' => bcrypt('123'),
        ])->assignRole('admin');

        User::factory(50)->create();
    }
}
