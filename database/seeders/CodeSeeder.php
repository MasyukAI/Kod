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
                'value' => 'www.x.com',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'x',
                'name' => 'X',
                'passcode' => Hash::make('111222'),
                'is_active' => true,
                'is_secure' => 'passcode',
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => 'www.facebook.com',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'fb',
                'name' => 'Facebook',
                'passcode' => null,
                'is_active' => false,
                'is_secure' => 0,
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => 'www.instagram.com',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'ig',
                'name' => 'Instagram',
                'passcode' => null,
                'is_active' => true,
                'is_secure' => 0,
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => config('filament.account_domain').'/login',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'account',
                'name' => 'Account',
                'passcode' => null,
                'is_active' => true,
                'is_secure' => 0,
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => 'www.tiktok.com',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'tt',
                'name' => 'TikTok',
                'passcode' => null,
                'is_active' => true,
                'is_secure' => 'password',
                'password' => Hash::make('111222'),
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => 'www.maxxima.my',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'maxxima',
                'name' => 'Maxxima',
                'passcode' => null,
                'is_active' => false,
                'is_secure' => 'password',
                'password' => Hash::make('111222'),
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => config('filament.admin_domain').'/login',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'admin',
                'name' => 'Login Admin',
                'passcode' => null,
                'is_active' => true,
                'is_secure' => 0,
            ]);

        Code::factory()
            ->hasActions(1, [
                'type' => 'url',
                'value' => 'apps.apple.com/us/app/grab-taxi-ride-food-delivery/id647268330',
            ])
            ->create([
                'user_id' => 1,
                'code' => 'grab',
                'name' => 'Grab App',
                'passcode' => null,
                'is_active' => true,
                'is_secure' => 0,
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
                'code' => 'honey',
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
                'code' => 'ayah',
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
                'code' => 'bonda',
                'name' => 'Wish for honey',
                'description' => 'This is a message for honey',
                'passcode' => null,
                'password' => null,
                'is_active' => true,
                'is_secure' => 0,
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
                'code' => 'ammar',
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
