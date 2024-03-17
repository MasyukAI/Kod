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
        // User::factory(10)->create();

//        User::factory()->create([
//            'name' => 'Saiffil Fariz',
//            'email' => 'saiffil@maxx.my',
//            'password' => bcrypt('1234')
//        ]);

        Code::factory(10)->create();
        https://apps.apple.com/my/app/township/id781424368?mt=12
    }
}
