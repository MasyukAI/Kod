<?php

declare(strict_types=1);

use App\Livewire\Hub;
use App\Livewire\Kod;
use App\Models\Kod as KodModel;
use App\Models\KodLog;

it('record invalid kod / hub - link', function () {
    Livewire::test(Kod::class, ['inputKod' => 'invalidKod']);

    $all = KodLog::all();
    $log = KodLog::first();

    expect($all->count())->toBe(1)
        ->and($log)->toBeTruthy()
        ->and($log->id)->toBeString()
//        ->and($log->session_id)->toBe(Session::getId())
        ->and($log->kod)->toBe('invalidKod')
        ->and($log->kod_id)->toBeNull()
        ->and($log->is_active)->toBeNull()
        ->and($log->is_secure)->toBeNull()
        ->and($log->method)->toBe('link')
        ->and($log->referer)->toBeNull()
        ->and($log->is_hub)->toBeFalsy()
        ->and($log->action_type_id)->toBeNull()
        ->and($log->value)->toBeNull();

    Livewire::test(Hub::class, ['inputKod' => 'invalidKod2']);

    $all2 = KodLog::all();
    $log2 = KodLog::latest('id')->first();

    expect($all2->count())->toBe(2)
        ->and($log2)->toBeTruthy()
        ->and($log2->id)->toBeString()
//        ->and($log2->session_id)->toBe(Session::getId())
        ->and($log2->kod)->toBe('@invalidKod2')
        ->and($log2->kod_id)->toBeNull()
        ->and($log2->is_active)->toBeNull()
        ->and($log2->is_secure)->toBeNull()
        ->and($log2->method)->toBe('link')
        ->and($log2->referer)->toBeNull()
        ->and($log2->is_hub)->toBeTruthy()
        ->and($log2->action_type_id)->toBeNull()
        ->and($log2->value)->toBeNull();
});

it('record invalid kod / hub - search', function () {
    Livewire::test(Kod::class)
        ->set('inputKod', 'invalidKod')
        ->call('search');

    $all = KodLog::all();
    $log = KodLog::first();

    expect($all->count())->toBe(1)
        ->and($log)->toBeTruthy()
        ->and($log->id)->toBeString()
//        ->and($log->session_id)->toBe(Session::getId())
        ->and($log->kod)->toBe('invalidKod')
        ->and($log->kod_id)->toBeNull()
        ->and($log->is_active)->toBeNull()
        ->and($log->is_secure)->toBeNull()
        ->and($log->method)->toBe('search')
        ->and($log->referer)->toBeNull()
        ->and($log->is_hub)->toBeFalsy()
        ->and($log->action_type_id)->toBeNull()
        ->and($log->value)->toBeNull();

    Livewire::test(Kod::class)
        ->set('inputKod', '@invalidKod')
        ->call('search');

    $all2 = KodLog::all();
    $log2 = KodLog::latest('id')->first();

    expect($all2->count())->toBe(2)
        ->and($log2)->toBeTruthy()
        ->and($log2->id)->toBeString()
//        ->and($log2->session_id)->toBe(Session::getId())
        ->and($log2->kod)->toBe('@invalidKod')
        ->and($log2->kod_id)->toBeNull()
        ->and($log2->is_active)->toBeNull()
        ->and($log2->is_secure)->toBeNull()
        ->and($log2->method)->toBe('search')
        ->and($log2->referer)->toBeNull()
        ->and($log2->is_hub)->toBeTruthy()
        ->and($log2->action_type_id)->toBeNull()
        ->and($log2->value)->toBeNull();
});

it('record inactive kod / hub - link', function () {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'inactiveKod',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'inactiveKod']);

    $all = KodLog::all();
    $log = KodLog::first();

    expect($all->count())->toBe(1)
        ->and($log)->toBeTruthy()
        ->and($log->id)->toBeString()
//        ->and($log->session_id)->toBe(Session::getId())
        ->and($log->kod)->toBe('inactiveKod')
        ->and($log->kod_id)->toBe($log->kod_id)
        ->and($log->is_active)->toBeFalsy()
        ->and($log->is_secure)->toBeFalsy()
        ->and($log->method)->toBe('link')
        ->and($log->referer)->toBeNull()
        ->and($log->is_hub)->toBeFalsy()
        ->and($log->action_type_id)->toBeNull()
        ->and($log->value)->toBeNull();

    Livewire::test(Hub::class, ['inputKod' => 'inactiveKod2']);

    $all = KodLog::all();
    $log = KodLog::latest('id')->first();

    expect($all->count())->toBe(2)
        ->and($log)->toBeTruthy()
        ->and($log->id)->toBeString()
//        ->and($log->session_id)->toBe(Session::getId())
        ->and($log->kod)->toBe('@inactiveKod2')
        ->and($log->kod_id)->toBe($log->kod_id)
        ->and($log->is_active)->toBeFalsy()
        ->and($log->is_secure)->toBeFalsy()
        ->and($log->method)->toBe('link')
        ->and($log->referer)->toBeNull()
        ->and($log->is_hub)->toBeTruthy()
        ->and($log->action_type_id)->toBeNull()
        ->and($log->value)->toBeNull();
});

it('record inactive kod / hub - search', function () {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'inactiveKod',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', 'inactiveKod')
        ->call('search');

    $all = KodLog::all();
    $log = KodLog::first();

    expect($all->count())->toBe(1)
        ->and($log)->toBeTruthy()
        ->and($log->id)->toBeString()
//        ->and($log->session_id)->toBe(Session::getId())
        ->and($log->kod)->toBe('inactiveKod')
        ->and($log->kod_id)->toBe($log->kod_id)
        ->and($log->is_active)->toBeFalsy()
        ->and($log->is_secure)->toBeFalsy()
        ->and($log->method)->toBe('search')
        ->and($log->referer)->toBeNull()
        ->and($log->is_hub)->toBeFalsy()
        ->and($log->action_type_id)->toBeNull()
        ->and($log->value)->toBeNull();

    Livewire::test(Kod::class)
        ->set('inputKod', '@inactiveKod')
        ->call('search');

    $all = KodLog::all();
    $log = KodLog::latest('id')->first();

    expect($all->count())->toBe(2)
        ->and($log)->toBeTruthy()
        ->and($log->id)->toBeString()
//        ->and($log->session_id)->toBe(Session::getId())
        ->and($log->kod)->toBe('@inactiveKod')
        ->and($log->kod_id)->toBe($log->kod_id)
        ->and($log->is_active)->toBeFalsy()
        ->and($log->is_secure)->toBeFalsy()
        ->and($log->method)->toBe('search')
        ->and($log->referer)->toBeNull()
        ->and($log->is_hub)->toBeTruthy()
        ->and($log->action_type_id)->toBeNull()
        ->and($log->value)->toBeNull();
});
