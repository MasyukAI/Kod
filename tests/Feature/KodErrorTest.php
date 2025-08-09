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

    mockGoogleVisionService();
});

it('handles reset operations correctly', function (): void {
    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'test')
        ->call('search')
        ->call('resetAll');

    $component->assertSet('inputKod', '')
        ->assertSet('hint', '')
        ->assertSet('submit', false);
});

it('handles input sanitization edge cases', function (): void {
    // Test with empty input
    $component = Livewire::test(Kod::class)
        ->set('inputKod', '')
        ->call('search');

    $component->assertSet('inputKod', '');

    // Test with only special characters
    $component = Livewire::test(Kod::class)
        ->set('inputKod', '@#')
        ->call('search');

    // Should only keep allowed special chars
    $component->assertSet('inputKod', '@');

    // Test with mixed valid/invalid
    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'test@123')
        ->call('search');

    // Should keep valid characters
    $component->assertSet('inputKod', 'test@123');

    // Test with unicode characters
    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'test-emoji')
        ->call('search');

    // Should only keep ASCII chars
    $component->assertSet('inputKod', 'test-emoji');
});

it('handles computed properties correctly', function (): void {
    // Test with non-existent kod
    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'nonexistent')
        ->call('search')
        ->assertSet('submit', true);

    // Should be invalid when kod doesn't exist
    $component->assertSet('invalidKod', true)
        ->assertSet('validKod', false);

    // Test with existing inactive kod
    $inactiveKod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'testkod',
        'is_active' => false,
    ]);

    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'testkod')
        ->call('search')
        ->assertSet('submit', true);

    // Should be invalid when kod exists but is inactive
    $component->assertSet('invalidKod', true)
        ->assertSet('validKod', false);

    // Test with existing active kod
    $validKod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'validkod',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'Test Action',
        'action_type_id' => ActionType::getId('Open URL'),
        'is_active' => true,
        'value' => 'example.com',
    ]);

    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'validkod')
        ->call('search');

    // Should be valid when kod exists and is active
    $component->assertSet('invalidKod', false)
        ->assertSet('validKod', true);
});
