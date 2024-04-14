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

        User::factory(10)->create();

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'FB',
            'data' => 'https://www.facebook.com',
            'status' => true
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'IG',
            'data' => 'https://www.instagram.com',
            'status' => true
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'TT',
            'data' => 'https://www.tiktok.com',
            'status' => true
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'X',
            'data' => 'https://www.x.com',
            'status' => true
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'MAXXIMA',
            'data' => 'http://www.maxxima.my',
            'status' => true
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'LOGIN',
            'data' => 'https//'.config('filament.admin_domain').'/login',
            'status' => true
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'GRAB',
            'data' => 'https://apps.apple.com/us/app/grab-taxi-ride-food-delivery/id647268330',
            'status' => true
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'message',
            'code' => 'HONEY',
            'data' => 'I love you!',
            'status' => true
        ]);

        Code::factory(30)->create();
    }
}
