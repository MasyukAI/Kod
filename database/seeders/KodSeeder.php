<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Kod;
use App\Models\User;
use Illuminate\Database\Seeder;

final class KodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        $kod = Kod::factory()
            ->create([
                'user_id' => $user->id,
                'kod' => 'qr',
                'name' => 'qr',
            ]);

        $kods = [
            [
                'sub' => 'qr/matrix',
                'kod' => 'matrix',
                'name' => 'The Matrix',
            ],
            [
                'sub' => 'qr/blackngold',
                'kod' => 'blackngold',
                'name' => 'Black & Gold',
            ],
            [
                'sub' => 'qr/limepurple',
                'kod' => 'limepurple',
                'name' => 'Lime Purple',
            ],
            [
                'sub' => 'qr/casio',
                'kod' => 'casio',
                'name' => 'Casio',
            ],
            [
                'sub' => 'qr/radgrad',
                'kod' => 'radgrad',
                'name' => 'Rad Grad',
            ],
            [
                'sub' => 'qr/foodie',
                'kod' => 'foodie',
                'name' => 'Foodie',
            ],
            [
                'sub' => 'qr/magrove',
                'kod' => 'Magrove',
                'name' => 'Magrove',
            ],
            [
                'sub' => 'qr/bluew',
                'kod' => 'bluew',
                'name' => 'Bluew',
            ],
            [
                'sub' => 'qr/janco',
                'kod' => 'JaNCo',
                'name' => 'JaNCo',
            ],
        ];

        foreach ($kods as $k) {
            Kod::factory()->create([
                'user_id' => $user->id,
                'parent_id' => $kod->id,
                'sub' => $k['sub'],
                'kod' => $k['kod'],
                'name' => $k['name'],
            ]);
        }

        //        Kod::factory()
        //            ->hasActions(1, [
        //                'action_type_id' => 2,
        //                'value' => 'www.x.com',
        //            ])
        //            ->create([
        //                'user_id' => 1,
        //                'kod' => 'x',
        //                'name' => 'X',
        //                'passcode' => Hash::make('111222'),
        //                'is_active' => true,
        //                'is_secure' => 'passcode',
        //            ]);
        //
        //        Kod::factory()
        //            ->hasActions(1, [
        //                'action_type_id' => 2,
        //                'value' => 'www.facebook.com',
        //            ])
        //            ->create([
        //                'user_id' => 1,
        //                'kod' => 'fb',
        //                'name' => 'Facebook',
        //                'passcode' => null,
        //                'is_active' => false,
        //                'is_secure' => 0,
        //            ]);
        //
        //        Kod::factory()
        //            ->hasActions(1, [
        //                'action_type_id' => 2,
        //                'value' => 'www.instagram.com',
        //            ])
        //            ->create([
        //                'user_id' => 1,
        //                'kod' => 'ig',
        //                'name' => 'Instagram',
        //                'passcode' => null,
        //                'is_active' => true,
        //                'is_secure' => 0,
        //            ]);
        //
        //        Kod::factory()
        //            ->hasActions(1, [
        //                'action_type_id' => 2,
        //                'value' => config('filament.app_domain').'/login',
        //            ])
        //            ->create([
        //                'user_id' => 1,
        //                'kod' => 'app',
        //                'name' => 'App',
        //                'passcode' => null,
        //                'is_active' => true,
        //                'is_secure' => 0,
        //            ]);
        //
        //        Kod::factory()
        //            ->hasActions(1, [
        //                'action_type_id' => 2,
        //                'value' => 'www.tiktok.com',
        //            ])
        //            ->create([
        //                'user_id' => 1,
        //                'kod' => 'tt',
        //                'name' => 'TikTok',
        //                'passcode' => null,
        //                'is_active' => true,
        //                'is_secure' => 'password',
        //                'password' => Hash::make('111222'),
        //            ]);
        //
        //        Kod::factory()
        //            ->hasActions(1, [
        //                'action_type_id' => 2,
        //                'value' => 'www.maxxima.my',
        //            ])
        //            ->create([
        //                'user_id' => 1,
        //                'kod' => 'maxxima',
        //                'name' => 'Maxxima',
        //                'passcode' => null,
        //                'is_active' => false,
        //                'is_secure' => 'password',
        //                'password' => Hash::make('111222'),
        //            ]);
        //
        //        Kod::factory()
        //            ->hasActions(1, [
        //                'action_type_id' => 2,
        //                'value' => config('filament.admin_domain').'/login',
        //            ])
        //            ->create([
        //                'user_id' => 1,
        //                'kod' => 'admin',
        //                'name' => 'Login Admin',
        //                'passcode' => null,
        //                'is_active' => true,
        //                'is_secure' => 0,
        //            ]);
        //
        //        Kod::factory()
        //            ->hasActions(1, [
        //                'action_type_id' => 2,
        //                'value' => 'apps.apple.com/us/app/grab-taxi-ride-food-delivery/id647268330',
        //            ])
        //            ->create([
        //                'user_id' => 1,
        //                'kod' => 'grab',
        //                'name' => 'Grab App',
        //                'passcode' => null,
        //                'is_active' => true,
        //                'is_secure' => 0,
        //            ]);
        //
        //        Kod::factory()
        //            ->hasActions(1, [
        //                'action_type_id' => 3,
        //                'value' => 'Main layangan di tengah taman,
        //        Duduk sendiri di atas tikar,
        //        Saling sayang bersama teman,
        //        Saat bermain jangan bertengkar.
        //        Buah manggis di rumpan keladi,
        //        Mari dibelah berpangsa-pangsa,
        //        Yang manis bernama budi,
        //        Yang indah bernama bahasa',
        //            ])
        //            ->create([
        //                'user_id' => 1,
        //                'kod' => 'honey',
        //                'name' => 'Wish for honey',
        //                'desc' => 'This is a message for honey',
        //                'passcode' => Hash::make('111222'),
        //                'is_active' => true,
        //                'is_secure' => '0',
        //            ]);
        //
        //        Kod::factory()
        //            ->hasActions(1, [
        //                'action_type_id' => 3,
        //                'value' => 'Main layangan di tengah taman,
        //        Duduk sendiri di atas tikar,
        //        Saling sayang bersama teman,
        //        Saat bermain jangan bertengkar.
        //        Buah manggis di rumpan keladi,
        //        Mari dibelah berpangsa-pangsa,
        //        Yang manis bernama budi,
        //        Yang indah bernama bahasa',
        //            ])
        //            ->create([
        //                'user_id' => 1,
        //                'kod' => 'ayah',
        //                'name' => 'Wish for honey',
        //                'desc' => 'This is a message for honey',
        //                'passcode' => Hash::make('111222'),
        //                'password' => Hash::make('111222'),
        //                'is_active' => true,
        //                'is_secure' => '0',
        //            ]);
        //
        //        Kod::factory()
        //            ->hasActions(1, [
        //                'action_type_id' => 3,
        //                'value' => 'Main layangan di tengah taman,
        //        Duduk sendiri di atas tikar,
        //        Saling sayang bersama teman,
        //        Saat bermain jangan bertengkar.
        //        Buah manggis di rumpan keladi,
        //        Mari dibelah berpangsa-pangsa,
        //        Yang manis bernama budi,
        //        Yang indah bernama bahasa',
        //            ])
        //            ->create([
        //                'user_id' => 1,
        //                'kod' => 'bonda',
        //                'name' => 'Wish for honey',
        //                'desc' => 'This is a message for honey',
        //                'passcode' => null,
        //                'password' => null,
        //                'is_active' => true,
        //                'is_secure' => 0,
        //            ]);
        //
        //        Kod::factory()
        //            ->hasActions(1, [
        //                'action_type_id' => 3,
        //                'value' => 'Main layangan di tengah taman,
        //        Duduk sendiri di atas tikar,
        //        Saling sayang bersama teman,
        //        Saat bermain jangan bertengkar.
        //        Buah manggis di rumpan keladi,
        //        Mari dibelah berpangsa-pangsa,
        //        Yang manis bernama budi,
        //        Yang indah bernama bahasa',
        //            ])
        //            ->create([
        //                'user_id' => 1,
        //                'kod' => 'ammar',
        //                'name' => 'Wish for honey',
        //                'desc' => 'This is a message for honey',
        //                'passcode' => null,
        //                'password' => null,
        //                'is_active' => false,
        //                'is_secure' => 'password',
        //            ]);
    }
}
