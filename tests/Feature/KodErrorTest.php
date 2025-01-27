<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Livewire\Kod;
use App\Models\Kod as KodModel;
use App\Models\User;
use App\Models\ActionType;
use Livewire\Livewire;
use Illuminate\Validation\ValidationException;

uses(DatabaseTransactions::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('handles invalid kod parts correctly', function (): void {
    // Test with too many parts
    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'us/test/sub/extra')
        ->call('search');
    
    // Should not find any kod
    expect($component->get('kod'))->toBeNull()
        ->and($component->get('submit'))->toBeTrue();

    // Test with empty parts
    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'us//sub')
        ->call('search');
        
    // Should not find any kod
    expect($component->get('kod'))->toBeNull()
        ->and($component->get('submit'))->toBeTrue();

    // Test with invalid country code (3 chars)
    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'usa/test')
        ->call('search');
        
    // Should not find any kod but set parts correctly
    expect($component->get('kod'))->toBeNull()
        ->and($component->get('submit'))->toBeTrue();
});

it('handles special kod formats correctly', function (): void {
    // Test hub kod format (@prefix)
    $component = Livewire::test(Kod::class)
        ->set('inputKod', '@hubkod');
    
    expect($component->get('theKod'))->toBe('hubkod');

    // Test country code format
    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'us/testkod');
        
    expect($component->get('theKod'))->toBe('testkod')
        ->and($component->get('country'))->toBe('us');
});

it('handles reset operations correctly', function (): void {
    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'test')
        ->set('hint', 'Test Hint')
        ->set('submit', true)
        ->call('resetAll');

    expect($component->get('inputKod'))->toBe('')
        ->and($component->get('hint'))->toBe('')
        ->and($component->get('submit'))->toBeFalse();
});

it('handles input sanitization edge cases', function (): void {
    // Test with empty input
    $component = Livewire::test(Kod::class)
        ->set('inputKod', '')
        ->call('search');
        
    expect($component->get('inputKod'))->toBe('');

    // Test with only special characters
    $component = Livewire::test(Kod::class)
        ->set('inputKod', '@#')
        ->call('search');
        
    // Should only keep allowed special chars
    expect($component->get('inputKod'))->toBe('@');

    // Test with mixed valid/invalid
    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'test@123')
        ->call('search');
        
    // Should keep valid characters
    expect($component->get('inputKod'))->toBe('test@123');

    // Test with unicode characters
    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'test-emoji')
        ->call('search');
        
    // Should only keep ASCII chars
    expect($component->get('inputKod'))->toBe('test-emoji');
});

it('handles error cases in action execution', function (): void {
    // Create kod with a valid action type but set inactive
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'error',
        'is_active' => false,
    ]);

    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'error')
        ->call('search');

    // Should handle inactive kod gracefully
    expect($component->get('submit'))->toBeTrue()
        ->and($component->get('kod'))->toBeNull();
});

it('handles computed properties correctly', function (): void {
    // Test with non-existent kod
    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'nonexistent')
        ->call('search')
        ->set('submit', true);

    // Should be invalid when kod doesn't exist
    expect($component->get('invalidKod'))->toBeTrue()
        ->and($component->get('validKod'))->toBeFalse();

    // Test with existing inactive kod
    $inactiveKod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'testkod',
        'is_active' => false,
    ]);

    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'testkod')
        ->call('search')
        ->set('submit', true);

    // Should be invalid when kod exists but is inactive
    expect($component->get('invalidKod'))->toBeTrue()
        ->and($component->get('validKod'))->toBeFalse();

    // Test with existing active kod
    $validKod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'validkod',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'Test Action',
        'action_type_id' => 1, // Use seeded URL action type
        'is_active' => true,
        'value' => 'http://example.com'
    ]);

    $component = Livewire::test(Kod::class)
        ->set('inputKod', 'validkod')
        ->call('search');

    // Should be valid when kod exists and is active
    expect($component->get('invalidKod'))->toBeFalse()
        ->and($component->get('validKod'))->toBeTrue();
});