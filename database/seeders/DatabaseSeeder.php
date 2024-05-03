<?php

namespace Database\Seeders;

use App\Models\Code;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's valuebase.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Saiffil Fariz',
            'email' => 'saiffil@maxx.my',
            'password' => bcrypt('1234'),
        ]);

        User::factory()->create([
            'name' => 'Umar',
            'email' => 'umar@maxx.my',
            'password' => bcrypt('1234'),
        ]);

        User::factory()->create([
            'name' => 'Ezaq',
            'email' => 'eezaq@maxx.my',
            'password' => bcrypt('1234'),
        ]);

        User::factory()->create([
            'name' => 'Nabil',
            'email' => 'nabil@maxx.my',
            'password' => bcrypt('1234'),
        ]);

        User::factory(50)->create();

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'X',
            'name' => 'X',
            'value' => 'https://www.x.com',
            'status' => true,
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'FB',
            'name' => 'Facebook',
            'value' => 'https://www.facebook.com',
            'status' => true,
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'IG',
            'name' => 'Instagram',
            'value' => 'https://www.instagram.com',
            'status' => true,
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'TT',
            'name' => 'TikTok',
            'value' => 'https://www.tiktok.com',
            'status' => true,
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'MAXXIMA',
            'name' => 'Maxxima',
            'value' => 'http://www.maxxima.my',
            'status' => true,
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'LOGIN',
            'name' => 'Login Admin',
            'value' => 'https://'.config('filament.admin_domain').'/login',
            'status' => true,
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'GRAB',
            'name' => 'Grab App',
            'value' => 'https://apps.apple.com/us/app/grab-taxi-ride-food-delivery/id647268330',
            'status' => true,
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'message',
            'code' => 'HONEY',
            'name' => 'Wish for honey',
            'description' => 'This is a message for honey',
            'value' => 'I love you!',
            'status' => true,
        ]);

        Code::factory(50)->create();

        $this->call([
            ShieldSeeder::class,
        ]);
    }
}
