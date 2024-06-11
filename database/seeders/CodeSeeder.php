<?php

namespace Database\Seeders;

use App\Models\Action;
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
        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => 'https://www.x.com',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'X',
                'name' => 'X',
                'passcode' => Hash::make('111222'),
                'is_active' => true,
                'is_secure' => 'passcode',
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => 'https://www.facebook.com',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'FB',
                'name' => 'Facebook',
                'passcode' => null,
                'is_active' => false,
                'is_secure' => null,
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => 'https://www.instagram.com',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'IG',
                'name' => 'Instagram',
                'passcode' => null,
                'is_active' => true,
                'is_secure' => null,
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => 'https://'.config('filament.user_domain').'/login',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'user',
                'name' => 'Account',
                'passcode' => null,
                'is_active' => true,
                'is_secure' => null,
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => 'https://www.tiktok.com',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'TT',
                'name' => 'TikTok',
                'passcode' => null,
                'is_active' => true,
                'is_secure' => 'password',
                'password' => Hash::make('111222'),
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => 'http://www.maxxima.my',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'MAXXIMA',
                'name' => 'Maxxima',
                'passcode' => null,
                'is_active' => false,
                'is_secure' => 'password',
                'password' => Hash::make('111222'),
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => 'https://'.config('filament.admin_domain').'/login',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'LOGIN',
                'name' => 'Login Admin',
                'passcode' => null,
                'is_active' => true,
                'is_secure' => null,
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => 'https://apps.apple.com/us/app/grab-taxi-ride-food-delivery/id647268330',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'GRAB',
                'name' => 'Grab App',
                'passcode' => null,
                'is_active' => true,
                'is_secure' => null,
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'message',
                'value' => 'Main layangan di tengah taman,
        Duduk sendiri di atas tikar,
        Saling sayang bersama teman,
        Saat bermain jangan bertengkar.
        Buah manggis di rumpan keladi,
        Mari dibelah berpangsa-pangsa,
        Yang manis bernama budi,
        Yang indah bernama bahasa',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'HONEY',
                'name' => 'Wish for honey',
                'description' => 'This is a message for honey',
                'passcode' => Hash::make('111222'),
                'is_active' => true,
                'is_secure' => 'passcode',
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'message',
                'value' => 'Main layangan di tengah taman,
        Duduk sendiri di atas tikar,
        Saling sayang bersama teman,
        Saat bermain jangan bertengkar.
        Buah manggis di rumpan keladi,
        Mari dibelah berpangsa-pangsa,
        Yang manis bernama budi,
        Yang indah bernama bahasa',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'AYAH',
                'name' => 'Wish for honey',
                'description' => 'This is a message for honey',
                'passcode' => Hash::make('111222'),
                'password' => Hash::make('111222'),
                'is_active' => true,
                'is_secure' => 'password',
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'message',
                'value' => 'Main layangan di tengah taman,
        Duduk sendiri di atas tikar,
        Saling sayang bersama teman,
        Saat bermain jangan bertengkar.
        Buah manggis di rumpan keladi,
        Mari dibelah berpangsa-pangsa,
        Yang manis bernama budi,
        Yang indah bernama bahasa',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'BONDA',
                'name' => 'Wish for honey',
                'description' => 'This is a message for honey',
                'passcode' => null,
                'password' => null,
                'is_active' => true,
                'is_secure' => null,
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'message',
                'value' => 'Main layangan di tengah taman,
        Duduk sendiri di atas tikar,
        Saling sayang bersama teman,
        Saat bermain jangan bertengkar.
        Buah manggis di rumpan keladi,
        Mari dibelah berpangsa-pangsa,
        Yang manis bernama budi,
        Yang indah bernama bahasa',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'AMMAR',
                'name' => 'Wish for honey',
                'description' => 'This is a message for honey',
                'passcode' => null,
                'password' => null,
                'is_active' => false,
                'is_secure' => 'password',
            ]);

        Code::factory(25)
            ->has(Action::factory()->count(1))
            ->create();

        Code::factory(25)
            ->has(Action::factory()->count(1))
            ->create([
                'passcode' => null,
            ]);
    }
}
