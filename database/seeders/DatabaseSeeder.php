<?php

namespace Database\Seeders;

use App\Models\Code;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Saiffil Fariz',
            'email' => 'saiffil@maxx.my',
            'password' => bcrypt('@Norhoneyza84')
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'code' => 'FB',
            'url' => 'https://www.facebook.com',
            'active' => true
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'code' => 'IG',
            'url' => 'https://www.instagram.com',
            'active' => true
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'code' => 'TT',
            'url' => 'https://www.tiktok.com',
            'active' => true
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'code' => 'X',
            'url' => 'https://www.x.com',
            'active' => true
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'code' => 'MAXXIMA',
            'url' => 'https://www.maxxima.my',
            'active' => true
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'code' => 'LOGIN',
            'url' => config('filament.app_admin_url').'/login',
            'active' => true
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'code' => 'GRAB',
            'url' => 'https://apps.apple.com/us/app/grab-taxi-ride-food-delivery/id647268330',
            'active' => true
        ]);
    }
}
