<?php

namespace Database\Seeders;

use App\Models\ActionType;
use Illuminate\Database\Seeder;

class ActionTypeSeeder extends Seeder
{
    public function run()
    {
        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'http://',
                'action' => 'Open a URL',
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'https://',
                'action' => 'Open a URL (Secure)',
            ]);

        ActionType::factory()
            ->create([
                'key' => 'modal',
                'protocol' => 'filament-message',
                'action' => 'Display a message',
            ]);
    }
}
