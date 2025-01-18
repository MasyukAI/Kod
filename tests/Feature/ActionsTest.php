<?php

declare(strict_types=1);

use App\Livewire\Kod;
use App\Models\Kod as KodModel;

it('can redirect to open url', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'google',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => App\Enums\ActionType::getId('Open URL'),
        'is_active' => true,
        'value' => 'www.google.com',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'google'])
        ->assertRedirect('http://www.google.com');

    $this->get('/google') // Simulates accessing the redirected URL
        ->assertRedirect('http://www.google.com');

    Livewire::test(Kod::class)
        ->set('inputKod', 'google')
        ->assertSet('inputKod', 'google')
        ->call('search')
        ->assertDispatched('goToUrl', 'http://www.google.com', 'Open URL');
});

it('can redirect to open secure url', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'google',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => App\Enums\ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.google.com',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'google'])
        ->assertRedirect('https://www.google.com');

    $this->get('/google') // Simulates accessing the redirected URL
        ->assertRedirect('https://www.google.com');

    Livewire::test(Kod::class)
        ->set('inputKod', 'google')
        ->assertSet('inputKod', 'google')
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
        'action_type_id' => App\Enums\ActionType::getId('Display Message'),
        'is_active' => true,
        'value' => 'Active Is The Best',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'active'])
        ->assertSee('Active Is The Best');

    $this->get('/active') // Simulates accessing the redirected URL
        ->assertSee('Active Is The Best');

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->call('search')
        ->assertSee('Active Is The Best');
});

it('can connect with facetime phone', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => App\Enums\ActionType::getId('Connect with FaceTime'),
        'is_active' => true,
        'value' => '+60123456789',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'active'])
        ->assertDispatched('goToUrl', 'facetime:+60123456789', 'Connect with FaceTime');

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->assertSet('inputKod', 'active')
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
        'action_type_id' => App\Enums\ActionType::getId('Connect with FaceTime'),
        'is_active' => true,
        'value' => 'address@email.com',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'active'])
        ->assertDispatched('goToUrl', 'facetime:address@email.com', 'Connect with FaceTime');

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->assertSet('inputKod', 'active')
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
        'action_type_id' => App\Enums\ActionType::getId('Connect with WhatsApp'),
        'is_active' => true,
        'value' => '{"whatsapp_phone":"+60123456789","whatsapp_message":null}',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'active'])
        ->assertRedirect('https://wa.me/60123456789');

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->assertSet('inputKod', 'active')
        ->call('search')
        ->assertDispatched('goToUrl', 'https://wa.me/60123456789', 'Connect with WhatsApp');

    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'activeMessage',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => App\Enums\ActionType::getId('Connect with WhatsApp'),
        'is_active' => true,
        'value' => '{"whatsapp_phone":"+60123456789","whatsapp_message":"Hello, Assalamualaikum"}',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'activeMessage'])
        ->assertRedirect('https://wa.me/60123456789?text=Hello%2C+Assalamualaikum');

    Livewire::test(Kod::class)
        ->set('inputKod', 'activeMessage')
        ->assertSet('inputKod', 'activeMessage')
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
        'action_type_id' => App\Enums\ActionType::getId('Make Call'),
        'is_active' => true,
        'value' => '+60123456789',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'active'])
        ->assertDispatched('goToUrl', 'tel://+60123456789', 'Make Call');

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->assertSet('inputKod', 'active')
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
        'action_type_id' => App\Enums\ActionType::getId('Make Call'),
        'is_active' => true,
        'value' => '1-800-25-2525',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'active'])
        ->assertDispatched('goToUrl', 'tel://1-800-25-2525', 'Make Call');

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->assertSet('inputKod', 'active')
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
        'action_type_id' => App\Enums\ActionType::getId('Compose Email'),
        'is_active' => true,
        'value' => 'address@email.com',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'active'])
        ->assertDispatched('goToUrl', 'mailto:address@email.com', 'Compose Email');

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->assertSet('inputKod', 'active')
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
        'action_type_id' => App\Enums\ActionType::getId('Connect with iMessage'),
        'is_active' => true,
        'value' => '{"imessage_address":"+60123456789","imessage_message":"Hello, Assalamualaikum"}',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'active'])
        ->assertDispatched('goToUrl', 'imessage:+60123456789?&body=Hello%2C+Assalamualaikum');

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->assertSet('inputKod', 'active')
        ->call('search')
        ->assertDispatched('goToUrl', 'imessage:+60123456789?&body=Hello%2C+Assalamualaikum');
});

it('can connect with imessage email', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => App\Enums\ActionType::getId('Connect with iMessage'),
        'is_active' => true,
        'value' => '{"imessage_address":"address@email.com","imessage_message":"Hello, Assalamualaikum"}',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'active'])
        ->assertDispatched('goToUrl', 'imessage:address@email.com?&body=Hello%2C+Assalamualaikum');

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->assertSet('inputKod', 'active')
        ->call('search')
        ->assertDispatched('goToUrl', 'imessage:address@email.com?&body=Hello%2C+Assalamualaikum');
});

it('can send sms', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => App\Enums\ActionType::getId('Send SMS'),
        'is_active' => true,
        'value' => '{"sms_phone":"+60123456789","sms_message":"Hello, Assalamualaikum"}',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'active'])
        ->assertDispatched('goToUrl', 'sms:+60123456789?&body=Hello%2C+Assalamualaikum');

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->assertSet('inputKod', 'active')
        ->call('search')
        ->assertDispatched('goToUrl', 'sms:+60123456789?&body=Hello%2C+Assalamualaikum');
});
