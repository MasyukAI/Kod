<?php

use App\Livewire\Kod;
use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test(Kod::class)
        ->assertStatus(200);

    $this->get('/')
        ->assertSeeLivewire(Kod::class);
});

it('can set inputCode', function () {
    Livewire::test(Kod::class)
        ->set('inputCode', 'Confessions of a serial soaker')
        ->assertSet('inputCode', 'Confessions of a serial soaker');
});
