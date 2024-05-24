<?php

use App\Models\Code;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('can load the page', function () {
    $response = $this->get('/');

    expect($response->status())->toBe(200)
        ->and($response->content())->toContain('enter kod');
});

it('can load the page with invalid code', function () {
    $response = $this->get('/qE4@rF');

    expect($response->status())->toBe(200)
        ->and($response->content())->toContain('qE4@rF');
});

it('can redirect if code is valid with active status & no passcode & type url', function () {
    Code::factory()
        ->hasActions(1, ['type' => 'url', 'value' => 'https://www.instagram.com'])
        ->create([
            'code' => 'ig',
            'passcode' => null,
            'is_secure' => null,
            'is_active' => true,
        ]);

    $response = $this->get('/ig');

    expect($response->status())->toBe(302)
        ->and($response->headers->get('Location'))->toBe('https://www.instagram.com');
});

it('will display the code is not active if it is and no passcode & type url', function () {
    Code::factory()
        ->hasActions(1, ['type' => 'url', 'value' => 'https://www.facebook.com'])
        ->create([
            'code' => 'fb',
            'passcode' => null,
            'is_secure' => null,
            'is_active' => false,
        ]);

    $response = $this->get('/fb');

    expect($response->status())->toBe(200)
        ->and($response->content())->toContain('Inactive Code');
});

it('will display the code is not active if it is with passcode & type url', function () {
    Code::factory()
        ->hasActions(1, ['type' => 'url', 'value' => 'http://www.maxxima.my'])
        ->create([
            'code' => 'maxxima',
            'passcode' => Hash::make('111222'),
            'is_secure' => 'passcode',
            'is_active' => false,
        ]);

    $response = $this->get('/maxxima');

    expect($response->status())->toBe(200)
        ->and($response->content())->toContain('Inactive Code');
});

it('will show message if code is valid & active & no passcode & type message', function () {
    Code::factory()
        ->hasActions(1, ['type' => 'message', 'value' => 'i love you'])
        ->create([
            'code' => 'honey',
            'is_secure' => null,
            'is_active' => true,
        ]);

    $response = $this->get('/honey');

    expect($response->status())->toBe(200)
        ->and($response->content())->toContain('i love you');
});
