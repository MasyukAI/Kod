<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Livewire\Kod;
use App\Models\Kod as KodModel;
use App\Models\User;
use Livewire\Livewire;
use Illuminate\Support\Facades\Cache;

uses(DatabaseTransactions::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    Cache::flush();
});

it('caches kod queries correctly', function (): void {
    // Create action type for URL
    $actionType = App\Models\ActionType::where('key', 'url')
        ->where('protocol', 'https://')
        ->first();

    if (!$actionType) {
        $actionType = App\Models\ActionType::create([
            'key' => 'url',
            'protocol' => 'https://',
            'action' => 'Open Secure URL',
            'sort' => 1,
        ]);
    }

    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'cached',
        'country' => null,
        'is_active' => true,
    ]);

    $kod->actions()->create([
        'name' => 'Cached Action',
        'action_type_id' => $actionType->id,
        'is_active' => true,
        'value' => 'www.example.com',
    ]);

    // First request should trigger caching through form input
    $component = Livewire::test(Kod::class);
    
    // This triggers updatedInputKod() and queryKod()
    $component->set('inputKod', 'cached');

    // Let the component process
    $component->call('$refresh');

    // Cache key uses sprintf('q_%s$%s$%s', $country, $theKod, $subPart)
    $cacheKey = sprintf('q_%s$%s$%s', null, 'cached', 'null');
    expect(Cache::has($cacheKey))->toBeTrue();

    // Modify the kod but don't clear cache
    $kod->update(['is_active' => false]);

    // Should still see cached result
    $component = Livewire::test(Kod::class);
    $component->set('inputKod', 'cached');
    $component->call('$refresh');
    expect($component->get('hint'))->not->toBe('');

    // Clear cache and verify new state
    Cache::flush();

    // Should now see updated state
    $component = Livewire::test(Kod::class);
    $component->set('inputKod', 'cached');
    $component->call('$refresh');
    expect($component->get('hint'))->toBe('');
});

it('handles cache with auth correctly', function (): void {
    $actionType = App\Models\ActionType::where('key', 'url')
        ->where('protocol', 'https://')
        ->first();

    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'cached',
        'country' => null,
        'is_active' => true,
    ]);

    $kod->actions()->create([
        'name' => 'Cached Action',
        'action_type_id' => $actionType->id,
        'is_active' => true,
        'value' => 'www.example.com',
    ]);

    // Cache key should include auth user ID
    $this->actingAs($this->user);

    // Trigger caching
    $component = Livewire::test(Kod::class);
    $component->set('inputKod', 'cached');
    $component->call('$refresh');

    $cacheKey = sprintf('q_%s$%s$%s$%s', null, 'cached', 'null', $this->user->id);
    expect(Cache::has($cacheKey))->toBeTrue();
});

it('caches null results correctly', function (): void {
    // Query non-existent kod
    $component = Livewire::test(Kod::class);
    $component->set('inputKod', 'nonexistent');
    $component->call('$refresh');

    // Cache key format matches component
    $cacheKey = sprintf('q_%s$%s$%s', null, 'nonexistent', 'null');
    
    // When no result found, it caches as 'cached_null'
    expect(Cache::get($cacheKey))->toBe('cached_null');

    // Should handle null correctly in the component
    expect($component->get('hint'))->toBe('');
});

it('prefetches http urls correctly', function (): void {
    // Create action type for URL
    $actionType = App\Models\ActionType::where('key', 'url')
        ->where('protocol', 'https://')
        ->first();

    if (!$actionType) {
        $actionType = App\Models\ActionType::create([
            'key' => 'url',
            'protocol' => 'https://',
            'action' => 'Open Secure URL',
            'sort' => 1,
        ]);
    }

    // Create a kod with HTTPS URL to trigger prefetch
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'prefetch',
        'country' => null,
        'is_active' => true,
    ]);

    $action = $kod->actions()->create([
        'name' => 'Prefetch Action',
        'action_type_id' => $actionType->id,
        'is_active' => true,
        'value' => 'www.example.com',
    ]);

    // Load the relationships needed for prefetch
    $kod->load(['actions' => function ($query) {
        $query->where('is_active', true);
    }, 'actions.type']);

    // Prefetch happens during updatedInputKod
    $component = Livewire::test(Kod::class);
    
    // This will trigger updatedInputKod which calls prefetchIfHttp
    $component->set('inputKod', 'prefetch');

    // Should dispatch preconnect with full HTTPS URL
    $component->assertDispatched('preconnect', 'https://www.example.com');
});

it('handles cache for complex kods', function (): void {
    $actionType = App\Models\ActionType::where('key', 'url')
        ->where('protocol', 'https://')
        ->first();

    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'sub',
        'country' => 'us',
        'sub' => 'complex/path',
        'is_active' => true,
    ]);

    $kod->actions()->create([
        'name' => 'Complex Action',
        'action_type_id' => $actionType->id,
        'is_active' => true,
        'value' => 'www.example.com',
    ]);

    // Test with complex URL format
    $component = Livewire::test(Kod::class);
    $component->set('inputKod', 'us/complex/path');
    $component->call('$refresh');

    // Cache key follows exact component format
    $cacheKey = sprintf('q_%s$%s$%s', 'us', 'complex', 'path');
    expect(Cache::has($cacheKey))->toBeTrue();
});

it('flushes cache with flush kod', function (): void {
    Cache::put('test_key', 'test_value', now()->addHour());
    
    // Test the flush functionality
    $component = Livewire::test(Kod::class);
    $component->set('inputKod', 'flush');
    $component->call('$refresh');

    expect(Cache::has('test_key'))->toBeFalse();
});