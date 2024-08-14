<?php

use App\Livewire\Kod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('renders successfully', function () {
    Livewire::test(Kod::class)
        ->assertStatus(200);

    $this->get('/')
        ->assertSeeLivewire(Kod::class);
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
