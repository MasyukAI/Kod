<?php

declare(strict_types=1);

use App\Enums\ActionType;
use App\Livewire\Kod;
use App\Models\Kod as KodModel;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;

require_once __DIR__ . '/TestHelpers.php';

uses(DatabaseTransactions::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();

    // Mock the Google Vision Service
    mockGoogleVisionService();
});

it('can redirect to open url', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'google',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Open URL'),
        'is_active' => true,
        'value' => 'www.google.com',
    ]);

    // Test direct link behavior by mounting component with inputKod
    Livewire::test(Kod::class, ['inputKod' => 'google'])
        ->assertRedirect('http://www.google.com');

    // Test search behavior
    Livewire::test(Kod::class)
        ->set('inputKod', 'google')
        ->call('search')
        ->assertDispatched('goToUrl', 'http://www.google.com', 'Open URL');
});

it('can redirect to open secure url', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'google',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.google.com',
    ]);

    // Test direct link behavior by mounting component with inputKod
    Livewire::test(Kod::class, ['inputKod' => 'google'])
        ->assertRedirect('https://www.google.com');

    // Test search behavior
    Livewire::test(Kod::class)
        ->set('inputKod', 'google')
        ->call('search')
        ->assertDispatched('goToUrl', 'https://www.google.com', 'Open Secure URL');
});

it('can display message', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Display Message'),
        'is_active' => true,
        'message' => json_encode([
            'type' => 'doc',
            'content' => [
                ['type' => 'paragraph', 'content' => [['type' => 'text', 'text' => 'Active Is The Best']]],
            ],
        ]),
    ]);

    // Test message display through modal
    $component = Livewire::test(Kod::class, ['inputKod' => 'active']);
    $component->call('getDisplayMessage');

    // Message should be in the modal content
    $component->assertSeeHtml('Active Is The Best');

    // Test through search functionality
    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->call('search')
        ->assertSeeHtml('Active Is The Best');
});

it('can connect with facetime phone', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Connect with FaceTime'),
        'is_active' => true,
        'value' => '+60123456789',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->call('search')
        ->assertDispatched('goToUrl', 'facetime:+60123456789', 'Connect with FaceTime');
});

it('can connect with facetime email', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Connect with FaceTime'),
        'is_active' => true,
        'value' => 'address@email.com',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->call('search')
        ->assertDispatched('goToUrl', 'facetime:address@email.com', 'Connect with FaceTime');
});

it('can connect with whatsapp', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Connect with WhatsApp'),
        'is_active' => true,
        'value' => '{"whatsapp_phone":"+60123456789","whatsapp_message":null}',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'active'])
        ->assertRedirect('https://wa.me/60123456789');

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->call('search')
        ->assertDispatched('goToUrl', 'https://wa.me/60123456789', 'Connect with WhatsApp');

    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'activeMessage',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Connect with WhatsApp'),
        'is_active' => true,
        'value' => '{"whatsapp_phone":"+60123456789","whatsapp_message":"Hello, Assalamualaikum"}',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'activeMessage'])
        ->assertRedirect('https://wa.me/60123456789?text=Hello%2C+Assalamualaikum');

    Livewire::test(Kod::class)
        ->set('inputKod', 'activeMessage')
        ->call('search')
        ->assertDispatched('goToUrl', 'https://wa.me/60123456789?text=Hello%2C+Assalamualaikum', 'Connect with WhatsApp');
});

it('can make call standard', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Make Call'),
        'is_active' => true,
        'value' => '+60123456789',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->call('search')
        ->assertDispatched('goToUrl', 'tel://+60123456789', 'Make Call');
});

it('can make call toll free', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Make Call'),
        'is_active' => true,
        'value' => '1-800-25-2525',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->call('search')
        ->assertDispatched('goToUrl', 'tel://1-800-25-2525', 'Make Call');
});

it('can compose email', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Compose Email'),
        'is_active' => true,
        'value' => 'address@email.com',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->call('search')
        ->assertDispatched('goToUrl', 'mailto:address@email.com', 'Compose Email');
});

it('can connect with imessage phone', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Connect with iMessage'),
        'is_active' => true,
        'value' => '{"imessage_address":"+60123456789","imessage_message":"Hello, Assalamualaikum"}',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->call('search')
        ->assertDispatched('goToUrl', 'imessage:+60123456789?&body=Hello%2C+Assalamualaikum', 'Connect with iMessage');
});

it('can connect with imessage email', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Connect with iMessage'),
        'is_active' => true,
        'value' => '{"imessage_address":"address@email.com","imessage_message":"Hello, Assalamualaikum"}',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->call('search')
        ->assertDispatched('goToUrl', 'imessage:address@email.com?&body=Hello%2C+Assalamualaikum', 'Connect with iMessage');
});

it('can send sms', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Send SMS'),
        'is_active' => true,
        'value' => '{"sms_phone":"+60123456789","sms_message":"Hello, Assalamualaikum"}',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->call('search')
        ->assertDispatched('goToUrl', 'sms:+60123456789?&body=Hello%2C+Assalamualaikum', 'Send SMS');
});
