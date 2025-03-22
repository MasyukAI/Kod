<?php

declare(strict_types=1);

use App\Models\Hub;
use App\Models\Kod;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\DatabaseTransactions;

uses(DatabaseTransactions::class);

describe('Pivot Functionality Tests', function (): void {
    it('creates hub relationship between kods', function (): void {
        $parentKod = Kod::factory()->create(['is_active' => true]);
        $subKod = Kod::factory()->create(['is_active' => true]);

        $hub = Hub::create([
            'kod_id' => $parentKod->id,
            'sub_id' => $subKod->id,
            'sort' => 1,
        ]);

        expect($hub)->toBeInstanceOf(Hub::class)
            ->and($hub->kod_id)->toBe($parentKod->id)
            ->and($hub->sub_id)->toBe($subKod->id)
            ->and($hub->sort)->toBe(1);
    });

    it('manages timestamps', function (): void {
        $parentKod = Kod::factory()->create();
        $subKod = Kod::factory()->create();

        // Create a new hub relationship
        $beforeCreate = now();
        sleep(1); // Ensure timestamps will be different

        $hub = Hub::query()->create([
            'kod_id' => $parentKod->id,
            'sub_id' => $subKod->id,
            'sort' => 1,
        ]);

        expect($hub->timestamps)->toBeTrue()
            ->and($hub->created_at)->toBeInstanceOf(CarbonImmutable::class)
            ->and($hub->created_at)->toBeGreaterThan($beforeCreate);
    });

    it('uses correct table name', function (): void {
        $hub = new Hub();

        expect($hub->getTable())->toBe('hubs');
    });
});

describe('Sortable Functionality Tests', function (): void {
    it('orders items within kod group', function (): void {
        $parentKod = Kod::factory()->create();
        $subKods = Kod::factory()->count(3)->create();

        // Create hub entries with different sort orders
        foreach ($subKods as $index => $subKod) {
            Hub::create([
                'kod_id' => $parentKod->id,
                'sub_id' => $subKod->id,
                'sort' => $index + 1,
            ]);
        }

        // Get sorted items
        $sortedHubs = Hub::query()
            ->where('kod_id', $parentKod->id)
            ->orderBy('sort')
            ->get();

        expect($sortedHubs)->toHaveCount(3)
            ->and($sortedHubs->pluck('sort')->toArray())->toBe([1, 2, 3]);
    });

    it('builds sort query for specific kod', function (): void {
        $parentKod = Kod::factory()->create();
        $anotherParentKod = Kod::factory()->create();

        // Create hubs for first parent
        $subKods1 = Kod::factory()->count(2)->create();
        foreach ($subKods1 as $index => $subKod) {
            Hub::create([
                'kod_id' => $parentKod->id,
                'sub_id' => $subKod->id,
                'sort' => $index + 1,
            ]);
        }

        // Create hubs for second parent
        $subKods2 = Kod::factory()->count(2)->create();
        foreach ($subKods2 as $index => $subKod) {
            Hub::create([
                'kod_id' => $anotherParentKod->id,
                'sub_id' => $subKod->id,
                'sort' => $index + 1,
            ]);
        }

        // Test sort query for first parent
        $firstHub = Hub::where('kod_id', $parentKod->id)->first();
        $sortQuery = $firstHub->buildSortQuery();

        expect($sortQuery->get())->toHaveCount(2)
            ->and($sortQuery->get()->pluck('kod_id'))->toContain($parentKod->id)
            ->and($sortQuery->get()->pluck('kod_id'))->not->toContain($anotherParentKod->id);
    });

    it('maintains sort order when reordering', function (): void {
        $parentKod = Kod::factory()->create();
        $subKods = Kod::factory()->count(3)->create();

        $hubs = collect();

        // Create initial order with gaps in sort values
        foreach ($subKods as $index => $subKod) {
            $hubs->push(Hub::create([
                'kod_id' => $parentKod->id,
                'sub_id' => $subKod->id,
                'sort' => ($index + 1) * 10, // Creates gaps: 10, 20, 30
            ]));
        }

        $firstHub = $hubs->first();
        $lastHub = $hubs->last();

        // Update sort order of first hub to move it after last
        $firstHub->sort = $lastHub->sort + 10;
        $firstHub->save();

        expect($firstHub->fresh()->sort)->toBeGreaterThan($lastHub->sort);

        // Update sort order of last hub to move it before first
        $lastSort = $firstHub->fresh()->sort;
        $lastHub->sort = $hubs[1]->sort - 5;
        $lastHub->save();

        expect($lastHub->fresh()->sort)->toBeLessThan($hubs[1]->sort);
    });
});

describe('ULID Generation Tests', function (): void {
    it('uses ulids for ids', function (): void {
        $parentKod = Kod::factory()->create();
        $subKod = Kod::factory()->create();

        $hub = Hub::create([
            'kod_id' => $parentKod->id,
            'sub_id' => $subKod->id,
            'sort' => 1,
        ]);

        // ULID format: 26 characters, allows both uppercase and lowercase
        expect($hub->id)->toMatch('/^[0-9A-Za-z]{26}$/');
    });
});

describe('Integration Tests', function (): void {
    it('creates complete hub structure', function (): void {
        $parentKod = Kod::factory()->create(['is_active' => true]);
        $subKods = Kod::factory()->count(3)->create(['is_active' => true]);

        // Create hub entries
        foreach ($subKods as $index => $subKod) {
            $parentKod->hub()->attach($subKod, ['sort' => $index + 1]);
        }

        $parentKod->load('hub');

        expect($parentKod->hub)->toHaveCount(3)
            ->and($parentKod->hub->pluck('pivot.sort')->toArray())->toBe([1, 2, 3]);
    });

    it('maintains sort order within multiple kod groups', function (): void {
        $parentKods = Kod::factory()->count(2)->create(['is_active' => true]);
        $subKods = Kod::factory()->count(4)->create(['is_active' => true]);

        // Create different orders for each parent
        foreach ($parentKods as $parentKod) {
            foreach ($subKods->take(2) as $index => $subKod) {
                $parentKod->hub()->attach($subKod, ['sort' => $index + 1]);
            }
        }

        foreach ($parentKods as $parentKod) {
            $parentKod->load('hub');
            expect($parentKod->hub)->toHaveCount(2)
                ->and($parentKod->hub->pluck('pivot.sort')->toArray())->toBe([1, 2]);
        }
    });
});
