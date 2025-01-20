<?php

use App\Models\Action;
use App\Models\Company;
use App\Models\Kod;
use App\Models\KodLog;
use App\Models\Qr;
use App\Models\User;

// Relationship Tests
it('belongs to a user', function () {
    $kod = Kod::factory()->create([
        'user_id' => $this->user->id
    ]);
    
    expect($kod->user)->toBeInstanceOf(User::class);
});

it('belongs to a company', function () {
    $company = Company::factory()->create([
        'user_id' => $this->user->id
    ]);
    
    $kod = Kod::factory()->create([
        'company_id' => $company->id
    ]);
    
    expect($kod->company)->toBeInstanceOf(Company::class);
});

it('has one regular qr', function () {
    $kod = Kod::factory()->create([
        'user_id' => $this->user->id
    ]);
    
    Qr::factory()->create([
        'kod_id' => $kod->id,
        'is_hub' => false
    ]);
    
    $kod->refresh();
    
    expect($kod->qr)
        ->toBeInstanceOf(Qr::class);
    
    expect($kod->qr->is_hub)->toBeFalse();
});

it('has one hub qr', function () {
    $kod = Kod::factory()->create([
        'user_id' => $this->user->id
    ]);
    
    Qr::factory()->create([
        'kod_id' => $kod->id,
        'is_hub' => true
    ]);
    
    $kod->refresh();
    
    expect($kod->qrHub)
        ->toBeInstanceOf(Qr::class);
        
    expect($kod->qrHub->is_hub)->toBeTrue();
});

// Sub Kod Tests
it('has many subs', function () {
    $parentKod = Kod::factory()->create([
        'user_id' => $this->user->id
    ]);
    
    $subKod = Kod::factory()->create([
        'user_id' => $this->user->id,
        'parent_id' => $parentKod->id
    ]);
    
    $parentKod->refresh();
    
    expect($parentKod->subs->pluck('id')->toArray())
        ->toContain($subKod->id);
});

it('only returns active subs', function () {
    $parentKod = Kod::factory()->create([
        'user_id' => $this->user->id
    ]);
    
    $activeSubKod = Kod::factory()->create([
        'user_id' => $this->user->id,
        'parent_id' => $parentKod->id,
        'is_active' => true
    ]);
    
    $inactiveSubKod = Kod::factory()->create([
        'user_id' => $this->user->id,
        'parent_id' => $parentKod->id,
        'is_active' => false
    ]);
    
    $parentKod->refresh();
    
    expect($parentKod->activeSubs->pluck('id')->toArray())
        ->toContain($activeSubKod->id)
        ->not->toContain($inactiveSubKod->id);
});

// Action Tests
it('has one active action', function () {
    $kod = Kod::factory()->create([
        'user_id' => $this->user->id
    ]);
    
    $activeAction = Action::factory()->create([
        'kod_id' => $kod->id,
        'is_active' => true
    ]);
    
    Action::factory()->create([
        'kod_id' => $kod->id,
        'is_active' => false
    ]);
    
    expect($kod->action->id)->toBe($activeAction->id);
});

// Attribute Tests
it('generates full kod with country', function () {
    $kod = Kod::factory()->create([
        'user_id' => $this->user->id,
        'country' => 'us',
        'kod' => 'testkod',
        'sub' => null
    ]);
    
    expect($kod->fullKod)->toBe('us/testkod');
});

it('generates url with country', function () {
    $kod = Kod::factory()->create([
        'user_id' => $this->user->id,
        'country' => 'us',
        'kod' => 'testkod',
        'sub' => null
    ]);
    
    expect($kod->url)->toBe(config('app.url').'/us/testkod');
});

it('generates hub url with @ symbol', function () {
    $kod = Kod::factory()->create([
        'user_id' => $this->user->id,
        'country' => 'us',
        'kod' => 'testkod',
        'sub' => null
    ]);
    
    expect($kod->hubUrl)->toBe(config('app.url').'/@us/testkod');
});

// Owner Tests
it('detects correct owner type', function () {
    $userKod = Kod::factory()->create([
        'user_id' => $this->user->id,
        'company_id' => null
    ]);
    
    $company = Company::factory()->create([
        'user_id' => $this->user->id
    ]);
    
    $companyKod = Kod::factory()->create([
        'user_id' => null,
        'company_id' => $company->id
    ]);
    
    expect($userKod->owner_type)->toBe('user')
        ->and($companyKod->owner_type)->toBe('company');
});

// Validation Tests
it('requires either user or company', function () {
    Kod::factory()->create([
        'user_id' => null,
        'company_id' => null
    ]);
})->throws(Exception::class);

// Statistics Tests
it('counts total accesses correctly', function () {
    $kod = Kod::factory()->create([
        'user_id' => $this->user->id
    ]);
    
    KodLog::factory()->count(3)->create(['kod_id' => $kod->id]);
    
    expect($kod->totalAccesses())->toBe(3);
});

it('tracks accesses over time', function () {
    $kod = Kod::factory()->create([
        'user_id' => $this->user->id
    ]);
    
    $today = now();
    
    KodLog::factory()->create([
        'kod_id' => $kod->id,
        'accessed_at' => $today
    ]);
    KodLog::factory()->create([
        'kod_id' => $kod->id,
        'accessed_at' => $today
    ]);
    KodLog::factory()->create([
        'kod_id' => $kod->id,
        'accessed_at' => $today->subDay()
    ]);
    
    $stats = $kod->accessesOverTime();
    
    expect($stats->where('date', $today->format('Y-m-d'))->first()->count)->toBe(2)
        ->and($stats->where('date', $today->subDay()->format('Y-m-d'))->first()->count)->toBe(1);
});

it('calculates access methods distribution', function () {
    $kod = Kod::factory()->create([
        'user_id' => $this->user->id
    ]);
    
    KodLog::factory()->count(2)->create([
        'kod_id' => $kod->id,
        'method' => 'link'
    ]);
    KodLog::factory()->create([
        'kod_id' => $kod->id,
        'method' => 'qr'
    ]);
    
    $distribution = $kod->accessMethodsDistribution();
    
    expect($distribution->where('method', 'link')->first()->count)->toBe(2)
        ->and($distribution->where('method', 'qr')->first()->count)->toBe(1);
});