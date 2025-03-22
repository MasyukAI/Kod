<?php

declare(strict_types=1);

use App\Models\Action;
use App\Models\ActionType;
use App\Models\Kod;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;

uses(DatabaseTransactions::class);

describe('Relationship Tests', function (): void {
    it('belongs to an action type', function (): void {
        $kod = Kod::factory()->create();

        $action = Action::factory()->create([
            'action_type_id' => 2, // Using seeded HTTPS action type
            'kod_id' => $kod->id,
        ]);

        $action->load('type');

        expect($action->type)->toBeInstanceOf(ActionType::class)
            ->and($action->type->key)->toBe('url')
            ->and($action->type->protocol)->toBe('https://')
            ->and($action->type->action)->toBe('Open Secure URL');
    });

    it('belongs to a kod', function (): void {
        $kod = Kod::factory()->create();

        $action = Action::factory()->create([
            'kod_id' => $kod->id,
        ]);

        expect($action->kod)->toBeInstanceOf(Kod::class)
            ->and($action->kod->id)->toBe($kod->id);
    });
});

describe('Scope Tests', function (): void {
    beforeEach(function (): void {
        // Clean up existing records
        Action::query()->forceDelete();
    });

    it('filters active actions', function (): void {
        $kod = Kod::factory()->create();

        // Create test actions
        Action::query()->delete();

        DB::beginTransaction();

        $activeAction = Action::create([
            'name' => 'Active Action',
            'action_type_id' => 2,
            'kod_id' => $kod->id,
            'value' => 'test.com',
            'is_active' => true,
        ]);

        Action::create([
            'name' => 'Inactive Action',
            'action_type_id' => 2,
            'kod_id' => $kod->id,
            'value' => 'inactive.com',
            'is_active' => false,
        ]);

        DB::commit();

        $result = Action::active()->first();

        expect($result)->not->toBeNull()
            ->and($result->is_active)->toBeTrue()
            ->and($result->id)->toBe($activeAction->id)
            ->and($result->value)->toBe('test.com');
    });
});

describe('Attribute Tests', function (): void {
    it('generates url combining protocol and value', function (): void {
        $kod = Kod::factory()->create();

        $action = Action::factory()->create([
            'action_type_id' => 2, // Using seeded HTTPS action type
            'kod_id' => $kod->id,
            'value' => 'example.com',
        ]);

        $action->load('type');

        expect($action->url)->toBe('https://example.com');
    });
});

describe('Trait Tests', function (): void {
    it('uses ulids for ids', function (): void {
        $kod = Kod::factory()->create();

        $action = Action::factory()->create([
            'kod_id' => $kod->id,
        ]);

        // ULID format: 26 characters, can include lowercase letters
        expect($action->id)->toMatch('/^[0-9A-Za-z]{26}$/');
    });

    it('handles model deletion', function (): void {
        $kod = Kod::factory()->create();

        $action = Action::create([
            'name' => 'Test Action',
            'action_type_id' => 2,
            'kod_id' => $kod->id,
            'value' => 'delete-test.com',
            'is_active' => true,
        ]);

        $id = $action->id;
        $preDeleteCount = Action::count();

        // Store values for verification
        $storedName = $action->name;
        $storedValue = $action->value;

        // Delete the action
        $action->delete();

        // Verify the action is removed from normal queries
        expect(Action::find($id))->toBeNull()
            ->and(Action::count())->toBe($preDeleteCount - 1);

        // Verify the action properties were correct before deletion
        expect($storedName)->toBe('Test Action')
            ->and($storedValue)->toBe('delete-test.com');
    });
});

describe('Integration Tests', function (): void {
    it('creates action with url type and value', function (): void {
        $kod = Kod::factory()->create();

        $action = Action::factory()->create([
            'action_type_id' => 2, // Using seeded HTTPS action type
            'kod_id' => $kod->id,
            'name' => 'Test Action',
            'value' => 'example.com',
            'is_active' => true,
        ]);

        $action->load('type');

        expect($action->name)->toBe('Test Action')
            ->and($action->value)->toBe('example.com')
            ->and($action->is_active)->toBeTrue()
            ->and($action->type->protocol)->toBe('https://')
            ->and($action->url)->toBe('https://example.com');
    });

    it('handles multiple actions for same kod', function (): void {
        $kod = Kod::factory()->create();

        $activeAction = Action::factory()->create([
            'kod_id' => $kod->id,
            'action_type_id' => 2, // Using seeded HTTPS action type
            'is_active' => true,
        ]);

        $inactiveAction = Action::factory()->inactive()->create([
            'kod_id' => $kod->id,
            'action_type_id' => 2,
        ]);

        $kod->load('action');

        expect($kod->action->id)->toBe($activeAction->id)
            ->and(Action::where('kod_id', $kod->id)->count())->toBe(2);
    });
});
