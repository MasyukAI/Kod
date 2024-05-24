<?php

use App\Models\Code;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('will Go to intended url when code is valid, active & no passcode', function () {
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
//
//it('will display the code is not active if it is and no passcode & type url', function () {
//    Code::factory()->create([
//        'code' => 'fb',
//        'type' => 'url',
//        'value' => 'https://www.facebook.com',
//        'passcode' => null,
//        'status' => false,
//    ]);
//
//    $response = $this->get('/fb');
//
//    expect($response->status())->toBe(200)
//        ->and($response->content())->toContain('The code is not active');
//});
//
//it('will display the code is not active if it is with passcode & type url', function () {
//    Code::factory()->create([
//        'code' => 'fb',
//        'type' => 'url',
//        'value' => 'https://www.facebook.com',
//        'passcode' => 123456,
//        'status' => false,
//    ]);
//
//    $response = $this->get('/fb');
//
//    expect($response->status())->toBe(200)
//        ->and($response->content())->toContain('The code is not active');
//});
//
//it('will ask for passcode if the code is valid, active & has passcode & type url', function () {
//    Code::factory()->create([
//        'code' => 'fb',
//        'type' => 'url',
//        'value' => 'https://www.facebook.com',
//        'passcode' => 123456,
//        'status' => true,
//    ]);
//
//    $response = $this->get('/fb');
//
//    expect($response->status())->toBe(200)
//        ->and($response->content())->toContain('Enter the passcode');
//});
