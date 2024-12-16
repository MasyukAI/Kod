<?php

declare(strict_types=1);

use App\Livewire\Kod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('renders the homepage successfully', function () {
    Livewire::test(Kod::class)
        ->assertStatus(200);

    $response = $this->get('/');

    $response
        ->assertSeeLivewire(Kod::class)
        ->assertStatus(200)
        ->assertSee('img')
        ->assertSee('enter kod')
        ->assertSee('About')
        ->assertSee('How Kod Works')
        ->assertSee('Privacy')
        ->assertSee('Terms')
        ->assertSee('Sign In');

    // Additional assertions to ensure specific HTML structure (not possible to check image load state)
    $html = $response->getContent();

    // Optional: use regex or DOM parsing to confirm specific attributes if needed
    expect($html)->toContain('contenteditable')
        ->and($html)->toContain('placeholder="enter kod"')
        ->and($html)->toContain('alt="KOD"');
});

//it('has code ig', function () {
//
//    Kod::factory()->make([
//        'code' => 'ig',
//        'ss' => 'ig',
//        'action_type_id' => 2,
//        'value' => 'https://www.instagram.com',
//        'passcode' => null,
//        'status' => true,
//    ]);
//
//    $this->assertDatabaseHas('codes', [
//        'code' => 'ig',
//    ]);
//});

//it('can redirect if code is valid', function () {
//    Kod::factory()->make([
//        'code' => 'ig',
//        'action_type_id' => 2,
//        'value' => 'https://www.instagram.com',
//        'passcode' => null,
//        'status' => true,
//    ]);
//
//    Livewire::test(Kod::class)
//        ->set('inputKod', 'ig')
//        ->call('search')
//        ->assertRedirect('https://www.instagram.com');
//});
