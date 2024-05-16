<?php

namespace Database\Seeders;

use App\Models\Code;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'X',
            'name' => 'X',
            'value' => 'https://www.x.com',
            'passcode' => Hash::make('111222'),
            'is_active' => true,
            'is_secure' => 'passcode',
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'FB',
            'name' => 'Facebook',
            'value' => 'https://www.facebook.com',
            'passcode' => null,
            'is_active' => false,
            'is_secure' => null,
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'IG',
            'name' => 'Instagram',
            'value' => 'https://www.instagram.com',
            'passcode' => null,
            'is_active' => true,
            'is_secure' => null,
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'TT',
            'name' => 'TikTok',
            'value' => 'https://www.tiktok.com',
            'passcode' => null,
            'is_active' => true,
            'is_secure' => 'password',
            'password' => Hash::make('maxxima'),
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'MAXXIMA',
            'name' => 'Maxxima',
            'value' => 'http://www.maxxima.my',
            'passcode' => null,
            'is_active' => false,
            'is_secure' => 'password',
            'password' => Hash::make('maxxima'),
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'LOGIN',
            'name' => 'Login Admin',
            'value' => 'https://'.config('filament.admin_domain').'/login',
            'passcode' => null,
            'is_active' => true,
            'is_secure' => null,
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'url',
            'code' => 'GRAB',
            'name' => 'Grab App',
            'value' => 'https://apps.apple.com/us/app/grab-taxi-ride-food-delivery/id647268330',
            'passcode' => null,
            'is_active' => true,
            'is_secure' => null,
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'message',
            'code' => 'HONEY',
            'name' => 'Wish for honey',
            'description' => 'This is a message for honey',
            'value' => 'Main layangan di tengah taman,
Duduk sendiri di atas tikar,
Saling sayang bersama teman,
Saat bermain jangan bertengkar.
Buah manggis di rumpan keladi,
Mari dibelah berpangsa-pangsa,
Yang manis bernama budi,
Yang indah bernama bahasa',
            'passcode' => Hash::make('111222'),
            'is_active' => true,
            'is_secure' => 'passcode',
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'message',
            'code' => 'AYAH',
            'name' => 'Wish for honey',
            'description' => 'This is a message for honey',
            'value' => 'Main layangan di tengah taman,
Duduk sendiri di atas tikar,
Saling sayang bersama teman,
Saat bermain jangan bertengkar.
Buah manggis di rumpan keladi,
Mari dibelah berpangsa-pangsa,
Yang manis bernama budi,
Yang indah bernama bahasa',
            'passcode' => Hash::make('123456'),
            'password' => Hash::make('123456'),
            'is_active' => true,
            'is_secure' => 'password',
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'message',
            'code' => 'BONDA',
            'name' => 'Wish for honey',
            'description' => 'This is a message for honey',
            'value' => 'Main layangan di tengah taman,
Duduk sendiri di atas tikar,
Saling sayang bersama teman,
Saat bermain jangan bertengkar.
Buah manggis di rumpan keladi,
Mari dibelah berpangsa-pangsa,
Yang manis bernama budi,
Yang indah bernama bahasa',
            'passcode' => null,
            'password' => null,
            'is_active' => true,
            'is_secure' => 'password',
        ]);

        Code::factory()->create([
            'user_id' => 1,
            'type' => 'message',
            'code' => 'AMMAR',
            'name' => 'Wish for honey',
            'description' => 'This is a message for honey',
            'value' => 'Main layangan di tengah taman,
Duduk sendiri di atas tikar,
Saling sayang bersama teman,
Saat bermain jangan bertengkar.
Buah manggis di rumpan keladi,
Mari dibelah berpangsa-pangsa,
Yang manis bernama budi,
Yang indah bernama bahasa',
            'passcode' => null,
            'password' => null,
            'is_active' => false,
            'is_secure' => 'password',
        ]);

        Code::factory(25)->create();

        Code::factory(25)->create([
            'passcode' => null,
        ]);
    }
}
