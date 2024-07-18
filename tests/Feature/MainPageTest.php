<?php

use App\Models\Kod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('can load the page', function () {
    $response = $this->get('/');

    expect($response->status())->toBe(200)
        ->and($response->content())->toContain('enter kod');
});

it('can load the page with invalid kod', function () {
    $response = $this->get('/qE4@rF');

    expect($response->status())->toBe(200)
        ->and($response->content())->toContain('qE4@rF');
});

it('can redirect if kod is valid with active status & no passcode & type url', function () {
    Kod::factory()
        ->hasActions(1, ['type' => 'url', 'value' => 'www.instagram.com'])
        ->create([
            'kod' => 'ig',
            'passcode' => null,
            'is_secure' => 0,
            'is_active' => true,
        ]);

    $response = $this->get('/ig');

    expect($response->status())->toBe(302)
        ->and($response->headers->get('Location'))->toBe('https://www.instagram.com');
});

it('will display the kod is not active if it is and no passcode & type url', function () {
    Kod::factory()
        ->hasActions(1, ['type' => 'url', 'value' => 'www.facebook.com'])
        ->create([
            'kod' => 'fb',
            'passcode' => null,
            'is_secure' => 0,
            'is_active' => false,
        ]);

    $response = $this->get('/fb');

    expect($response->status())->toBe(200)
        ->and($response->content())->toContain('Inactive Kod');
});

it('will display the kod is not active if it is with passcode & type url', function () {
    Kod::factory()
        ->hasActions(1, ['type' => 'url', 'value' => 'www.maxxima.my'])
        ->create([
            'kod' => 'maxxima',
            'passcode' => Hash::make('111222'),
            'is_secure' => 'passcode',
            'is_active' => false,
        ]);

    $response = $this->get('/maxxima');

    expect($response->status())->toBe(200)
        ->and($response->content())->toContain('Inactive Kod');
});

it('will show message if code is valid & active & no passcode & type message', function () {
    Kod::factory()
        ->hasActions(1, ['type' => 'message', 'value' => 'i love you'])
        ->create([
            'kod' => 'honey',
            'is_secure' => 0,
            'is_active' => true,
        ]);

    $response = $this->get('/honey');

    expect($response->status())->toBe(200)
        ->and($response->content())->toContain('i love you');
});
