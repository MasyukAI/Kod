<?php

declare(strict_types=1);

use App\Enums\ActionType;
use App\Livewire\Kod;
use App\Models\Kod as KodModel;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;

uses(DatabaseTransactions::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
    // Mock the Google Vision Service
    mockGoogleVisionService();
});

it('renders the homepage successfully', function (): void {
    Livewire::test(Kod::class)
        ->assertStatus(200);

    $response = $this->get('/');

    $response
        ->assertSee('wire:snapshot', false)
        ->assertStatus(200)
        ->assertSee('img')
        ->assertSeeHtml('dusk="more-than"')
        ->assertSeeHtml('dusk="less-than"')
        ->assertSee('enter kod')
        // ->assertSee('Directory')
        ->assertSee('How KOD Works')
        ->assertSee('About')
        ->assertSee('Privacy')
        ->assertSee('Terms')
        ->assertSee('Sign In')
        ->assertDontSee('id="kodOcrButton"', false);

    $html = $response->getContent();

    expect($html)->toContain('contenteditable')
        ->and($html)->toContain('placeholder="enter kod"')
        ->and($html)->toContain('alt="KOD"');
});

it('loads filament scripts without referencing legacy static livewire assets', function (): void {
    $response = $this->get('/');

    $response
        ->assertOk()
        ->assertSee('/js/filament/support/support.js', false)
        ->assertSee('/js/filament/schemas/schemas.js', false)
        ->assertDontSee('/livewire/livewire.min.js', false);
});

it('loads page with invalid kod - link', function (): void {
    Livewire::test(Kod::class, ['inputKod' => 'invalidKod'])
        ->assertStatus(200)
        ->assertViewIs('livewire.kod')
        ->assertViewHas('inputKod', 'invalidKod');
});

it('loads page with invalid kod - search', function (): void {
    Livewire::test(Kod::class)
        ->set('inputKod', 'invalidKod')
        ->assertStatus(200)
        ->assertViewIs('livewire.kod')
        ->assertViewHas('inputKod', 'invalidKod');
});

it('shows red symbol for invalid kod - link', function (): void {
    Livewire::test(Kod::class, ['inputKod' => 'invalidKod'])
        ->assertDontSeeHtml('dusk="more-than"')
        ->assertDontSeeHtml('dusk="less-than"')
        ->assertDontSeeHtml('dusk="more-than-green"')
        ->assertDontSeeHtml('dusk="less-than-green"')
        ->assertSeeHtml('dusk="more-than-red"')
        ->assertSeeHtml('dusk="less-than-red"');
});

it('shows red symbol for invalid kod - search', function (): void {
    Livewire::test(Kod::class)
        ->assertSeeHtml('dusk="more-than"')
        ->assertSeeHtml('dusk="less-than"')
        ->set('inputKod', 'invalidKod')
        ->assertViewIs('livewire.kod')
        ->assertViewHas('inputKod', 'invalidKod')
        ->call('search')
        ->assertSet('submit', true)
        ->assertDontSeeHtml('dusk="more-than"')
        ->assertDontSeeHtml('dusk="less-than"')
        ->assertSeeHtml('dusk="more-than-red"')
        ->assertSeeHtml('dusk="less-than-red"');
});

it('loads page with inactive kod', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'inactive',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'inactive'])
        ->assertStatus(200)
        ->assertViewIs('livewire.kod')
        ->assertViewHas('inputKod', 'inactive');
});

it('shows red symbols for inactive kod - link', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'inactive',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'inactive'])
        ->assertDontSeeHtml('dusk="more-than"')
        ->assertDontSeeHtml('dusk="less-than"')
        ->assertDontSeeHtml('dusk="more-than-green"')
        ->assertDontSeeHtml('dusk="less-than-green"')
        ->assertSeeHtml('dusk="more-than-red"')
        ->assertSeeHtml('dusk="less-than-red"');
});

it('shows red symbol for inactive kod - search', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'inactive',
    ]);

    Livewire::test(Kod::class)
        ->assertSeeHtml('dusk="more-than"')
        ->assertSeeHtml('dusk="less-than"')
        ->set('inputKod', 'inactive')
        ->assertViewIs('livewire.kod')
        ->assertViewHas('inputKod', 'inactive')
        ->call('search')
        ->assertSet('submit', true)
        ->assertDontSeeHtml('dusk="more-than"')
        ->assertDontSeeHtml('dusk="less-than"')
        ->assertSeeHtml('dusk="more-than-red"')
        ->assertSeeHtml('dusk="less-than-red"');
});

it('loads page with inactive/sub kod', function (): void {
    $inactive = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'inactive',
    ]);

    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'sub',
        'sub' => 'inactive/sub',
        'parent_id' => $inactive->id,
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'inactive/sub'])
        ->assertStatus(200)
        ->assertViewIs('livewire.kod')
        ->assertViewHas('inputKod', 'inactive/sub');
});

it('shows red symbols for inactive/sub kod - link', function (): void {
    $inactive = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'inactive',
    ]);

    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'sub',
        'sub' => 'inactive/sub',
        'parent_id' => $inactive->id,
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'inactive/sub'])
        ->assertDontSeeHtml('dusk="more-than"')
        ->assertDontSeeHtml('dusk="less-than"')
        ->assertDontSeeHtml('dusk="more-than-green"')
        ->assertDontSeeHtml('dusk="less-than-green"')
        ->assertSeeHtml('dusk="more-than-red"')
        ->assertSeeHtml('dusk="less-than-red"');
});

it('shows red symbols for inactive/sub kod - search', function (): void {
    $inactive = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'inactive',
    ]);

    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'sub',
        'sub' => 'inactive/sub',
        'parent_id' => $inactive->id,
    ]);

    Livewire::test(Kod::class)
        ->assertSeeHtml('dusk="more-than"')
        ->assertSeeHtml('dusk="less-than"')
        ->set('inputKod', 'inactive/sub')
        ->assertViewIs('livewire.kod')
        ->assertViewHas('inputKod', 'inactive/sub')
        ->call('search')
        ->assertSet('submit', true)
        ->assertDontSeeHtml('dusk="more-than"')
        ->assertDontSeeHtml('dusk="less-than"')
        ->assertSeeHtml('dusk="more-than-red"')
        ->assertSeeHtml('dusk="less-than-red"');
});

it('loads page with my/inactive kod', function (): void {
    Livewire::test(Kod::class, ['inputKod' => 'my/inactive'])
        ->assertStatus(200)
        ->assertViewIs('livewire.kod')
        ->assertViewHas('inputKod', 'my/inactive');
});

it('shows red symbols for my/inactive kod - link', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'inactive',
        'country' => 'my',
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'my/inactive'])
        ->assertDontSeeHtml('dusk="more-than"')
        ->assertDontSeeHtml('dusk="less-than"')
        ->assertDontSeeHtml('dusk="more-than-green"')
        ->assertDontSeeHtml('dusk="less-than-green"')
        ->assertSeeHtml('dusk="more-than-red"')
        ->assertSeeHtml('dusk="less-than-red"');
});

it('shows red symbols for my/inactive kod - search', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'inactive',
        'country' => 'my',
    ]);

    Livewire::test(Kod::class)
        ->assertSeeHtml('dusk="more-than"')
        ->assertSeeHtml('dusk="less-than"')
        ->set('inputKod', 'my/inactive')
        ->assertViewIs('livewire.kod')
        ->assertViewHas('inputKod', 'my/inactive')
        ->call('search')
        ->assertSet('submit', true)
        ->assertDontSeeHtml('dusk="more-than"')
        ->assertDontSeeHtml('dusk="less-than"')
        ->assertSeeHtml('dusk="more-than-red"')
        ->assertSeeHtml('dusk="less-than-red"');
});

it('loads page with my/inactive/sub kod', function (): void {
    $inactive = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'inactive',
        'country' => 'my',
    ]);

    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'sub',
        'sub' => 'inactive/sub',
        'country' => 'my',
        'parent_id' => $inactive->id,
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'my/inactive/sub'])
        ->assertStatus(200)
        ->assertViewIs('livewire.kod')
        ->assertViewHas('inputKod', 'my/inactive/sub');
});

it('shows red symbols for my/inactive/sub kod - link', function (): void {
    $inactive = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'inactive',
        'country' => 'my',
    ]);

    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'sub',
        'sub' => 'inactive/sub',
        'country' => 'my',
        'parent_id' => $inactive->id,
    ]);

    Livewire::test(Kod::class, ['inputKod' => 'my/inactive/sub'])
        ->assertDontSeeHtml('dusk="more-than"')
        ->assertDontSeeHtml('dusk="less-than"')
        ->assertDontSeeHtml('dusk="more-than-green"')
        ->assertDontSeeHtml('dusk="less-than-green"')
        ->assertSeeHtml('dusk="more-than-red"')
        ->assertSeeHtml('dusk="less-than-red"');
});

it('shows red symbols for my/inactive/sub kod - searcb', function (): void {
    $inactive = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'inactive',
        'country' => 'my',
    ]);

    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'sub',
        'sub' => 'inactive/sub',
        'country' => 'my',
        'parent_id' => $inactive->id,
    ]);

    Livewire::test(Kod::class)
        ->assertSeeHtml('dusk="more-than"')
        ->assertSeeHtml('dusk="less-than"')
        ->set('inputKod', 'my/inactive/sub')
        ->assertViewIs('livewire.kod')
        ->assertViewHas('inputKod', 'my/inactive/sub')
        ->call('search')
        ->assertSet('submit', true)
        ->assertDontSeeHtml('dusk="more-than"')
        ->assertDontSeeHtml('dusk="less-than"')
        ->assertSeeHtml('dusk="more-than-red"')
        ->assertSeeHtml('dusk="less-than-red"');
});

it('shows green symbols & hint for active kod', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Open URL'),
        'is_active' => true,
        'value' => 'www.google.com',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', 'active')
        ->assertSet('inputKod', 'active')
        ->assertViewHas('inputKod', 'active')
        ->assertSet('hint', 'Go to Google')
        ->assertSee('Go to Google')
        ->assertDontSeeHtml('dusk="more-than"')
        ->assertDontSeeHtml('dusk="less-than"')
        ->assertSeeHtml('dusk="more-than-green"')
        ->assertSeeHtml('dusk="less-than-green"');
});

it('shows green symbols & hint for my/active kod', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'active',
        'country' => 'my',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Open URL'),
        'is_active' => true,
        'value' => 'www.google.com',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', 'my/active')
        ->assertSet('inputKod', 'my/active')
        ->assertViewHas('inputKod', 'my/active')
        ->assertSet('hint', 'Go to Google')
        ->assertSee('Go to Google')
        ->assertDontSeeHtml('dusk="more-than"')
        ->assertDontSeeHtml('dusk="less-than"')
        ->assertSeeHtml('dusk="more-than-green"')
        ->assertSeeHtml('dusk="less-than-green"');
});

it('shows green symbols & hint for my/active/sub kod', function (): void {
    KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'sub',
        'sub' => 'active/sub',
        'country' => 'my',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Open URL'),
        'is_active' => true,
        'value' => 'www.google.com',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', 'my/active/sub')
        ->assertSet('inputKod', 'my/active/sub')
        ->assertViewHas('inputKod', 'my/active/sub')
        ->assertSet('hint', 'Go to Google')
        ->assertSee('Go to Google')
        ->assertDontSeeHtml('dusk="more-than"')
        ->assertDontSeeHtml('dusk="less-than"')
        ->assertSeeHtml('dusk="more-than-green"')
        ->assertSeeHtml('dusk="less-than-green"');
});
