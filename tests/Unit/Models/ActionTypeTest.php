<?php

declare(strict_types=1);

use App\Models\Action;
use App\Models\ActionType;
use App\Models\Kod;
use Illuminate\Foundation\Testing\DatabaseTransactions;

uses(DatabaseTransactions::class);

describe('Seeded Data Tests', function (): void {
    it('has correct seeded HTTPS action type', function (): void {
        $httpsType = ActionType::find(2); // Using seeded HTTPS action type ID

        expect($httpsType)->not->toBeNull()
            ->and($httpsType->key)->toBe('url')
            ->and($httpsType->protocol)->toBe('https://')
            ->and($httpsType->action)->toBe('Open Secure URL');
    });

    it('has correct seeded action types', function (): void {
        $actionTypes = ActionType::all();

        // Test URL action types
        $httpsType = $actionTypes->firstWhere('id', 2);
        expect($httpsType)->not->toBeNull()
            ->and($httpsType->protocol)->toBe('https://');

        // Test existence of other essential action types
        $actions = ['Open URL', 'Open Secure URL', 'Display Message', 'Connect with FaceTime',
            'Connect with WhatsApp', 'Make Call', 'Compose Email', 'Connect with iMessage', 'Send SMS'];

        foreach ($actions as $action) {
            expect(ActionType::where('action', $action)->exists())->toBeTrue();
        }
    });
});

describe('Sortable Functionality Tests', function (): void {
    it('maintains sort order for action types', function (): void {
        $types = ActionType::orderBy('sort')->get();
        $sortedTypes = $types->sortBy('sort');

        expect($types->pluck('id')->toArray())
            ->toBe($sortedTypes->pluck('id')->toArray());
    });

    it('can reorder action types', function (): void {
        $firstType = ActionType::orderBy('sort')->first();
        $lastType = ActionType::orderBy('sort', 'desc')->first();

        $originalFirstSort = $firstType->sort;
        $originalLastSort = $lastType->sort;

        // Move first to last
        $firstType->sort = $originalLastSort + 1;
        $firstType->save();

        expect($firstType->fresh()->sort)->toBeGreaterThan($originalLastSort);

        // Move last to first
        $lastType->sort = $originalFirstSort - 1;
        $lastType->save();

        expect($lastType->fresh()->sort)->toBeLessThan($originalFirstSort);
    });

    it('maintains sort order when creating new action type', function (): void {
        $lastSort = ActionType::max('sort');

        $newType = ActionType::create([
            'key' => 'test',
            'protocol' => 'test://',
            'action' => 'Test Action',
        ]);

        expect($newType->sort)->toBeGreaterThan($lastSort);
    });
});

describe('Relationship Tests', function (): void {
    it('has many actions', function (): void {
        $actionType = ActionType::find(2); // Using seeded HTTPS action type
        $kod = Kod::factory()->create();

        Action::factory()->count(3)->create([
            'action_type_id' => $actionType->id,
            'kod_id' => $kod->id,
        ]);

        $actionType->load('actions');

        expect($actionType->actions)->toHaveCount(3)
            ->each->toBeInstanceOf(Action::class);
    });

    it('handles deletion with related actions', function (): void {
        // Create a new action type for testing deletion
        $actionType = ActionType::create([
            'key' => 'test_delete',
            'protocol' => 'test://',
            'action' => 'Test Delete',
        ]);

        $kod = Kod::factory()->create();

        Action::factory()->count(3)->create([
            'action_type_id' => $actionType->id,
            'kod_id' => $kod->id,
        ]);

        $actionType->load('actions');
        $actionIds = $actionType->actions->pluck('id');

        // Delete actions first to avoid foreign key constraint
        Action::whereIn('id', $actionIds)->delete();
        $actionType->delete();

        expect(ActionType::find($actionType->id))->toBeNull()
            ->and(Action::whereIn('id', $actionIds)->count())->toBe(0);
    });
});

describe('Attribute Tests', function (): void {
    it('has correct protocol for url types', function (): void {
        $httpType = ActionType::where('action', 'Open URL')->first();
        $httpsType = ActionType::where('action', 'Open Secure URL')->first();

        expect($httpType->protocol)->toBe('http://')
            ->and($httpsType->protocol)->toBe('https://');
    });

    it('has correct protocols for special types', function (): void {
        $mapping = [
            'Make Call' => 'tel:',
            'Send SMS' => 'sms:',
            'Connect with FaceTime' => 'facetime:',
            'Compose Email' => 'email:',
        ];

        foreach ($mapping as $action => $expectedProtocol) {
            $type = ActionType::where('action', $action)->first();
            expect($type)->not->toBeNull()
                ->and($type->protocol)->toBe($expectedProtocol);
        }
    });
});

describe('Integration Tests', function (): void {
    it('creates action with correct type', function (): void {
        $actionType = ActionType::find(2); // Using seeded HTTPS action type
        $kod = Kod::factory()->create();

        $action = Action::factory()->create([
            'action_type_id' => $actionType->id,
            'kod_id' => $kod->id,
            'value' => 'example.com',
        ]);

        expect($action->type->protocol)->toBe('https://')
            ->and($action->url)->toBe('https://example.com');
    });
});
