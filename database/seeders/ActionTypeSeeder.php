<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ActionType;
use Illuminate\Database\Seeder;

final class ActionTypeSeeder extends Seeder
{
    public function run()
    {
        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'http://',
                'action' => 'Open URL',
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'https://',
                'action' => 'Open Secure URL',
            ]);

        ActionType::factory()
            ->create([
                'key' => 'modal',
                'protocol' => 'filament-message',
                'action' => 'Display Message',
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'facetime:',
                'action' => 'Connect with FaceTime',
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'whatsapp:',
                'action' => 'Connect with WhatsApp',
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'tel:',
                'action' => 'Make Call',
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'email:',
                'action' => 'Compose Email',
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'imessage:',
                'action' => 'Connect with iMessage',
            ]);

        ActionType::factory()
            ->create([
                'key' => 'url',
                'protocol' => 'sms:',
                'action' => 'Send SMS',
            ]);
    }
}
