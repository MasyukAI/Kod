<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Livewire\Hub;
use App\Livewire\Kod;
use App\Models\Kod as KodModel;
use App\Models\User;
use App\Models\KodLog;
use Symfony\Component\Uid\Ulid;

uses(DatabaseTransactions::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('record invalid kod/hub - link', function (): void {
    Livewire::test(Kod::class, ['inputKod' => 'invalidKod']);

    $all = KodLog::all();
    $log = KodLog::first();

    expect($all->count())->toBe(1)
        ->and($log->id)->toBeTruthy(Ulid::isValid($log->id))
        ->and($log->kod)->toBe('invalidKod')
        ->and($log->kod_id)->toBeNull()
        ->and($log->is_active)->toBeNull()
        ->and($log->is_secure)->toBeNull()
        ->and($log->method)->toBe('link')
        ->and($log->referer)->toBeNull()
        ->and($log->is_hub)->toBeFalsy()
        ->and($log->action_type_id)->toBeNull()
        ->and($log->value)->toBeNull();

    Livewire::test(Hub::class, ['inputKod' => 'invalidKod']);

    $all2 = KodLog::all();
    $log2 = KodLog::latest('id')->first();

    expect($all2->count())->toBe(2)
        ->and($log2->id)->toBeTruthy(Ulid::isValid($log->id))
        ->and($log2->kod)->toBe('@invalidKod')
        ->and($log2->kod_id)->toBeNull()
        ->and($log2->is_active)->toBeNull()
        ->and($log2->is_secure)->toBeNull()
        ->and($log2->method)->toBe('link')
        ->and($log2->referer)->toBeNull()
        ->and($log2->is_hub)->toBeTruthy()
        ->and($log2->action_type_id)->toBeNull()
        ->and($log2->value)->toBeNull();
});

it('record invalid kod/hub - search', function (): void {
    Livewire::test(Kod::class)
        ->set('inputKod', 'invalidKod')
        ->call('search');

    $all = KodLog::all();
    $log = KodLog::first();

    expect($all->count())->toBe(1)
        ->and($log->id)->toBeTruthy(Ulid::isValid($log->id))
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
        ->and($log2->id)->toBeTruthy(Ulid::isValid($log->id))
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

it('record inactive kod/hub - link', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'inactiveKod',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'inactiveKod']);

    $all = KodLog::all();
    $log = KodLog::first();

    expect($all->count())->toBe(1)
        ->and($log->id)->toBeTruthy(Ulid::isValid($log->id))
        ->and($log->kod)->toBe('inactiveKod')
        ->and($log->kod_id)->toBeTruthy(Ulid::isValid($log->kod_id))
        ->and($log->is_active)->toBeFalsy()
        ->and($log->is_secure)->toBeFalsy()
        ->and($log->method)->toBe('link')
        ->and($log->referer)->toBeNull()
        ->and($log->is_hub)->toBeFalsy()
        ->and($log->action_type_id)->toBeNull()
        ->and($log->value)->toBeNull();

    Livewire::test(Hub::class, ['inputKod' => 'inactiveKod']);

    $all2 = KodLog::all();
    $log2 = KodLog::latest('id')->first();

    expect($all2->count())->toBe(2)
        ->and($log2->id)->toBeTruthy(Ulid::isValid($log->id))

        ->and($log2->kod)->toBe('@inactiveKod')
        ->and($log2->kod_id)->toBe($log->kod_id)
        ->and($log2->is_active)->toBeFalsy()
        ->and($log2->is_secure)->toBeFalsy()
        ->and($log2->method)->toBe('link')
        ->and($log2->referer)->toBeNull()
        ->and($log2->is_hub)->toBeTruthy()
        ->and($log2->action_type_id)->toBeNull()
        ->and($log2->value)->toBeNull();
});

it('record inactive kod/hub - search', function (): void {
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
        ->and($log->id)->toBeTruthy(Ulid::isValid($log->id))
        ->and($log->kod)->toBe('inactiveKod')
        ->and($log->kod_id)->toBeTruthy(Ulid::isValid($log->kod_id))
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

    $all2 = KodLog::all();
    $log2 = KodLog::latest('id')->first();

    expect($all2->count())->toBe(2)
        ->and($log2->id)->toBeTruthy(Ulid::isValid($log->id))

        ->and($log2->kod)->toBe('@inactiveKod')
        ->and($log2->kod_id)->toBe($log->kod_id)
        ->and($log2->is_active)->toBeFalsy()
        ->and($log2->is_secure)->toBeFalsy()
        ->and($log2->method)->toBe('search')
        ->and($log2->referer)->toBeNull()
        ->and($log2->is_hub)->toBeTruthy()
        ->and($log2->action_type_id)->toBeNull()
        ->and($log2->value)->toBeNull();
});

it('record active kod/hub - link', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => App\Enums\ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.example.com',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'active']);

    $all = KodLog::all();
    $log = KodLog::first();

    expect($all->count())->toBe(1)
        ->and($log->id)->toBeTruthy(Ulid::isValid($log->id))
        ->and($log->kod)->toBe('active')
        ->and($log->kod_id)->toBeTruthy(Ulid::isValid($log->kod_id))
        ->and($log->is_active)->toBeTruthy()
        ->and($log->is_secure)->toBeFalsy()
        ->and($log->method)->toBe('link')
        ->and($log->referer)->toBeNull()
        ->and($log->is_hub)->toBeFalsy()
        ->and($log->action_type_id)->toBe(App\Enums\ActionType::getId('Open Secure URL'))
        ->and($log->value)->toBe('www.example.com');

    Livewire::test(Hub::class, ['inputKod' => 'active']);

    $all2 = KodLog::all();
    $log2 = KodLog::latest('id')->first();

    expect($all2->count())->toBe(2)
        ->and($log2->kod_id)->toEqual($log->kod_id)
        ->and($log2->id)->toBeTruthy(Ulid::isValid($log->id))
        ->and($log2->kod)->toBe('@active')
        ->and($log2->kod_id)->toBe($log->kod_id)
        ->and($log2->is_active)->toBeTruthy()
        ->and($log2->is_secure)->toBeFalsy()
        ->and($log2->method)->toBe('link')
        ->and($log2->referer)->toBeNull()
        ->and($log2->is_hub)->toBeTruthy()
        ->and($log2->action_type_id)->toBeNull()
        ->and($log2->value)->toBeNull();
});

it('record active kod/hub with passcode/password - link', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_secure' => 'passcode',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => App\Enums\ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.example.com',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'active']);

    $all = KodLog::all();
    $log = KodLog::first();

    expect($all->count())->toBe(1)
        ->and($log->id)->toBeTruthy(Ulid::isValid($log->id))
        ->and($log->kod)->toBe('active')
        ->and($log->kod_id)->toBeTruthy(Ulid::isValid($log->kod_id))
        ->and($log->is_active)->toBeTruthy()
        ->and($log->is_secure)->toBe('passcode')
        ->and($log->method)->toBe('link')
        ->and($log->referer)->toBeNull()
        ->and($log->is_hub)->toBeFalsy()
        ->and($log->action_type_id)->toBe(App\Enums\ActionType::getId('Open Secure URL'))
        ->and($log->value)->toBe('www.example.com');

    Livewire::test(Hub::class, ['inputKod' => 'active']);

    $all2 = KodLog::all();
    $log2 = KodLog::latest('id')->first();

    expect($all2->count())->toBe(2)
        ->and($log2->kod_id)->toEqual($log->kod_id)
        ->and($log2->id)->toBeTruthy(Ulid::isValid($log->id))
        ->and($log2->kod)->toBe('@active')
        ->and($log2->kod_id)->toBe($log->kod_id)
        ->and($log2->is_active)->toBeTruthy()
        ->and($log2->is_secure)->toBe('passcode')
        ->and($log2->method)->toBe('link')
        ->and($log2->referer)->toBeNull()
        ->and($log2->is_hub)->toBeTruthy()
        ->and($log2->action_type_id)->toBeNull()
        ->and($log2->value)->toBeNull();
});

it('record active kod/hub with passcode/password - search', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_secure' => 'passcode',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => App\Enums\ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.example.com',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->call('search');

    $all = KodLog::all();
    $log = KodLog::first();

    expect($all->count())->toBe(1)
        ->and($log->id)->toBeTruthy(Ulid::isValid($log->id))
        ->and($log->kod)->toBe('active')
        ->and($log->kod_id)->toBeTruthy(Ulid::isValid($log->kod_id))
        ->and($log->is_active)->toBeTruthy()
        ->and($log->is_secure)->toBe('passcode')
        ->and($log->method)->toBe('search')
        ->and($log->referer)->toBeNull()
        ->and($log->is_hub)->toBeFalsy()
        ->and($log->action_type_id)->toBe(App\Enums\ActionType::getId('Open Secure URL'))
        ->and($log->value)->toBe('www.example.com');

    Livewire::test(Kod::class)
        ->set('inputKod', '@active')
        ->call('search');

    $all2 = KodLog::all();
    $log2 = KodLog::latest('id')->first();

    expect($all2->count())->toBe(2)
        ->and($log2->kod_id)->toEqual($log->kod_id)
        ->and($log2->id)->toBeTruthy(Ulid::isValid($log->id))
        ->and($log2->kod)->toBe('@active')
        ->and($log2->kod_id)->toBe($log->kod_id)
        ->and($log2->is_active)->toBeTruthy()
        ->and($log2->is_secure)->toBe('passcode')
        ->and($log2->method)->toBe('search')
        ->and($log2->referer)->toBeNull()
        ->and($log2->is_hub)->toBeTruthy()
        ->and($log2->action_type_id)->toBeNull()
        ->and($log2->value)->toBeNull();
});

it('record refreshed access - link', function (): void {
    $this->get('/invalidKod');

    expect(KodLog::all()->count())->toBe(1);

    $this->get('/invalidKod');

    expect(KodLog::all()->count())->toBe(2);
});

it('handles session based logging correctly', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'session',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'Session Action',
        'action_type_id' => App\Enums\ActionType::getId('Open URL'),
        'is_active' => true,
        'value' => 'www.example.com',
    ]);

    // First access should create new log
    Livewire::test(Kod::class)
        ->set('inputKod', 'session')
        ->call('search');

    $firstLog = KodLog::first();
    $sessionId = $firstLog->session_id;

    expect($firstLog->searched_at)->not->toBeNull();

    // Second access within same session should update existing log
    Livewire::test(Kod::class)
        ->set('inputKod', 'session')
        ->call('search');

    $updatedLog = KodLog::where('session_id', $sessionId)->first();
    expect(KodLog::count())->toBe(1)
        ->and($updatedLog->accessed_at)->not->toBeNull();
});

it('logs authentication timestamps correctly', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'secure',
        'is_active' => true,
        'is_secure' => 'passcode',
        'passcode' => Hash::make('1234'),
    ])->actions()->create([
        'name' => 'Secure Action',
        'action_type_id' => App\Enums\ActionType::getId('Open URL'),
        'is_active' => true,
        'value' => 'www.example.com',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', 'secure')
        ->call('handlePasscode', ['1', '2', '3', '4']);

    $log = KodLog::first();
    expect($log->authenticated_at)->not->toBeNull();
});

it('creates new log when previous is not found in cache', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'test',
        'is_active' => true,
    ]);

    // First access
    Livewire::test(Kod::class)
        ->set('inputKod', 'test')
        ->call('search');

    $firstLog = KodLog::first();
    expect($firstLog->searched_at)->not->toBeNull();

    // Clear cache
    Cache::flush();

    // Second access should create new log since previous not in cache
    Livewire::test(Kod::class)
        ->set('inputKod', 'test')
        ->call('search');

    expect(KodLog::count())->toBe(2);
});

it('handles log updates for different methods correctly', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'method',
        'is_active' => true,
    ]);

    // Create initial log with search method
    Livewire::test(Kod::class)
        ->set('inputKod', 'method')
        ->call('search');

    $firstLog = KodLog::first();
    expect($firstLog->method)->toBe('search');

    // Access via link should create new log
    Livewire::test(Kod::class, ['inputKod' => 'method']);

    $secondLog = KodLog::latest('id')->first();
    expect($secondLog->method)->toBe('link')
        ->and($secondLog->id)->not->toBe($firstLog->id);

    // QR access should create new log
    $this->get('/method?qr=1');

    $thirdLog = KodLog::latest('id')->first();
    expect($thirdLog->method)->toBe('qr')
        ->and($thirdLog->id)->not->toBe($secondLog->id);
});

it('preserves log session across multiple accesses', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'session',
        'is_active' => true,
    ]);

    // Initial access
    Livewire::test(Kod::class)
        ->set('inputKod', 'session')
        ->call('search');

    $firstLog = KodLog::first();
    $sessionId = $firstLog->session_id;

    // Multiple subsequent accesses
    for ($i = 0; $i < 3; $i++) {
        Livewire::test(Kod::class)
            ->set('inputKod', 'session')
            ->call('search');

        $currentLog = KodLog::first();
        expect($currentLog->session_id)->toBe($sessionId);
    }

    expect(KodLog::count())->toBe(1);
});
