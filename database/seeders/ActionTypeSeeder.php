<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ActionType;
use Illuminate\Database\Seeder;

final class ActionTypeSeeder extends Seeder
{
    public function run(): void
    {
        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'http://',
                'action' => 'Open URL',
                'sort' => 2,
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'https://',
                'action' => 'Open Secure URL',
                'sort' => 1,
            ]);

        ActionType::factory()
            ->create([
                'key' => 'modal',
                'protocol' => 'filament-message',
                'action' => 'Display Message',
                'sort' => 9,
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'facetime:',
                'action' => 'Connect with FaceTime',
                'sort' => 8,
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'whatsapp:',
                'action' => 'Connect with WhatsApp',
                'sort' => 3,
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'tel:',
                'action' => 'Make Call',
                'sort' => 6,
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'email:',
                'action' => 'Compose Email',
                'sort' => 7,
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'imessage:',
                'action' => 'Connect with iMessage',
                'sort' => 5,
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'sms:',
                'action' => 'Send SMS',
                'sort' => 4,
            ]);
    }
}
