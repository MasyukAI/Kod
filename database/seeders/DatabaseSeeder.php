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
        User::truncate();

        Code::truncate();

        User::factory()->create([
            'name' => 'Saiffil Fariz',
            'email' => 'saiffil@maxx.my',
            'password' => bcrypt('@Norhoneyza84')
        ]);

        Code::factory()->create([
            'code' => 'FB',
            'url' => 'https://www.facebook.com',
            'active' => true
        ]);

        Code::factory()->create([
            'code' => 'IG',
            'url' => 'https://www.instagram.com',
            'active' => true
        ]);

        Code::factory()->create([
            'code' => 'TT',
            'url' => 'https://www.tiktok.com',
            'active' => true
        ]);

        Code::factory()->create([
            'code' => 'LOGIN',
            'url' => config('filament.app_admin_url').'/login',
            'active' => true
        ]);

        Code::factory()->create([
            'code' => 'GRAB',
            'url' => 'https://apps.apple.com/us/app/grab-taxi-ride-food-delivery/id647268330',
            'active' => true
        ]);

        //Code::factory(10)->create();

        //https://apps.apple.com/my/app/township/id781424368?mt=12
    }
}
