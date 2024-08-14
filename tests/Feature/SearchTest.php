<?php

use App\Models\ActionType;
use App\Models\Kod;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('will Go to intended url when kod is valid, active & no passcode', function () {
    ActionType::factory()->create([
        'key' => 'url',
        'action' => 'Open a URL',
        'protocol' => 'http://',
    ]);
    ActionType::factory()->create([
        'key' => 'url',
        'action' => 'Open a URL (Secure)',
        'protocol' => 'https://',
    ]);
    Kod::factory()
        ->hasActions(1, ['action_type_id' => 2, 'value' => 'www.instagram.com'])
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
//
//it('will display the code is not active if it is and no passcode & type url', function () {
//    Kod::factory()->create([
//        'code' => 'fb',
//        'action_type_id' => 2,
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
//    Kod::factory()->create([
//        'code' => 'fb',
//        'action_type_id' => 2,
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
//    Kod::factory()->create([
//        'code' => 'fb',
//        'action_type_id' => 2,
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
