<?php

declare(strict_types=1);

use App\Livewire\Kod;
use App\Models\Kod as KodModel;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;

uses(DatabaseTransactions::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();

    mockGoogleVisionService();
    Cache::flush();
});

it('caches kod queries correctly', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'cached',
        'country' => null,
        'is_active' => true,
    ]);

    $kod->actions()->create([
        'name' => 'Cached Action',
        'action_type_id' => App\Enums\ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.example.com',
    ]);

    // First request should trigger caching through form input
    $component = Livewire::test(Kod::class);

    // This triggers updatedInputKod() and queryKod()
    $component->set('inputKod', 'cached');

    // Cache key uses sprintf('q_%s$%s$%s', $country, $theKod, $subPart)
    $cacheKey = sprintf('q_%s$%s$%s', null, 'cached', 'null');
    expect(Cache::has($cacheKey))->toBeTrue();

    // Modify the kod but don't clear cache
    $kod->update(['is_active' => false]);

    // Should still see cached result
    $component = Livewire::test(Kod::class);
    $component->set('inputKod', 'cached');
    expect($component->get('hint'))->toBe('Go to www.example.com');

    // Clear cache and verify new state
    Cache::flush();

    // Should now see updated state
    $component = Livewire::test(Kod::class);
    $component->set('inputKod', 'cached');
    expect($component->get('hint'))->toBe('');
});

it('handles cache with auth correctly', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'cached',
        'country' => null,
        'is_active' => true,
    ]);

    $kod->actions()->create([
        'name' => 'Cached Action',
        'action_type_id' => App\Enums\ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.example.com',
    ]);

    // Cache key should include auth user ID
    $this->actingAs($this->user);

    // Trigger caching
    $component = Livewire::test(Kod::class);
    $component->set('inputKod', 'cached');

    $cacheKey = sprintf('q_%s$%s$%s$%s', null, 'cached', 'null', $this->user->id);
    expect(Cache::has($cacheKey))->toBeTrue();
});

it('caches null results correctly', function (): void {
    // Query non-existent kod
    $component = Livewire::test(Kod::class);
    $component->set('inputKod', 'nonexistent');

    // Cache key format matches component
    $cacheKey = sprintf('q_%s$%s$%s', null, 'nonexistent', 'null');

    // When no result found, it caches as 'cached_null'
    expect(Cache::get($cacheKey))->toBe('cached_null');

    // Should handle null correctly in the component
    expect($component->get('hint'))->toBe('');
});

it('prefetches http urls correctly', function (): void {
    // Create a kod with HTTPS URL to trigger prefetch
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'prefetch',
        'country' => null,
        'is_active' => true,
    ]);

    $action = $kod->actions()->create([
        'name' => 'Prefetch Action',
        'action_type_id' => App\Enums\ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.example.com',
    ]);

    // Prefetch happens during updatedInputKod
    $component = Livewire::test(Kod::class);

    // This will trigger updatedInputKod which calls prefetchIfHttp
    $component->set('inputKod', 'prefetch');

    // Should dispatch preconnect with full HTTPS URL
    $component->assertDispatched('preconnect', 'https://www.example.com');
});

it('handles cache for complex kods', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'sub',
        'country' => 'us',
        'sub' => 'complex/sub',
        'is_active' => true,
    ]);

    $kod->actions()->create([
        'name' => 'Complex Action',
        'action_type_id' => App\Enums\ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.example.com',
    ]);

    // Test with complex URL format
    $component = Livewire::test(Kod::class);
    $component->set('inputKod', 'us/complex/sub');

    // Cache key follows exact component format
    $cacheKey = sprintf('q_%s$%s$%s', 'us', 'complex', 'sub');
    expect(Cache::has($cacheKey))->toBeTrue();
});
