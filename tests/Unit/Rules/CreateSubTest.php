<?php

declare(strict_types=1);

use App\Models\Kod;
use App\Models\Preset;
use App\Models\User;
use App\Rules\CreateSub;
use Illuminate\Foundation\Testing\DatabaseTransactions;

uses(DatabaseTransactions::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
    $this->parentKod = Kod::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'parent',
        'is_active' => true,
    ]);
});

describe('Character Validation Tests', function (): void {
    it('fails for empty string (empty string fails regex pattern)', function (): void {
        // Empty string fails the regex pattern requiring at least one valid character
        $rule = new CreateSub($this->parentKod->id);
        $failCalled = false;
        $fail = function ($message) use (&$failCalled): void {
            expect($message)->toBe('The Sub may only contain letters, numbers, and the symbols ~, -, _, and .');
            $failCalled = true;
        };

        $rule->validate('sub', '', $fail);
        expect($failCalled)->toBeTrue('Character validation should fail for empty string');
    });

    it('fails for invalid characters', function (): void {
        $rule = new CreateSub($this->parentKod->id);
        $expectedMessage = 'The Sub may only contain letters, numbers, and the symbols ~, -, _, and .';
        $failCalled = false;
        $fail = function ($message) use ($expectedMessage, &$failCalled): void {
            expect($message)->toBe($expectedMessage);
            $failCalled = true;
        };

        $rule->validate('sub', 'invalid@sub', $fail);
        expect($failCalled)->toBeTrue('Should fail for @ symbol');

        $failCalled = false;
        $rule->validate('sub', 'invalid#sub', $fail);
        expect($failCalled)->toBeTrue('Should fail for # symbol');

        $failCalled = false;
        $rule->validate('sub', 'invalid/sub', $fail);
        expect($failCalled)->toBeTrue('Should fail for / symbol');
    });

    it('passes for valid characters', function (): void {
        $rule = new CreateSub($this->parentKod->id);
        $failCalled = false;
        $fail = function () use (&$failCalled): void {
            $failCalled = true;
        };

        $rule->validate('sub', 'valid-sub', $fail);
        $rule->validate('sub', 'valid_sub', $fail);
        $rule->validate('sub', 'valid.sub', $fail);
        $rule->validate('sub', 'valid~sub', $fail);

        expect($failCalled)->toBeFalse('Character validation should pass for all valid symbols');
    });
});

describe('Length Validation Tests', function (): void {
    it('fails for too long sub (length > 33)', function (): void {
        $rule = new CreateSub($this->parentKod->id);
        $failCalled = false;
        $fail = function ($message) use (&$failCalled): void {
            expect($message)->toBe('The Sub must not exceed 33 characters.');
            $failCalled = true;
        };

        $rule->validate('sub', str_repeat('a', 34), $fail);
        expect($failCalled)->toBeTrue('Length validation should fail for too long string');
    });

    it('passes for valid length sub (1-33 characters)', function (): void {
        $rule = new CreateSub($this->parentKod->id);
        $failCalled = false;
        $fail = function () use (&$failCalled): void {
            $failCalled = true;
        };

        $rule->validate('sub', 'valid-sub', $fail);
        expect($failCalled)->toBeFalse('Length validation should pass for valid length');
    });
});

describe('Existence Tests', function (): void {
    it('fails for existing sub parameter', function (): void {
        $rule = new CreateSub($this->parentKod->id, true);
        $failCalled = false;
        $fail = function ($message) use (&$failCalled): void {
            expect($message)->toBe('This Sub has already been created.');
            $failCalled = true;
        };

        $rule->validate('sub', 'existing-sub', $fail);
        expect($failCalled)->toBeTrue('Should fail when exists parameter is true');
    });

    it('fails for existing sub in database', function (): void {
        // Create a sub kod under the parent
        Kod::factory()->create([
            'kod' => 'existingsub',
            'parent_id' => $this->parentKod->id,
            'user_id' => $this->user->id,
            'sub' => 'parent/existingsub',
        ]);

        $rule = new CreateSub($this->parentKod->id);
        $failCalled = false;
        $fail = function ($message) use (&$failCalled): void {
            expect($message)->toBe('This Sub has already been created.');
            $failCalled = true;
        };

        $rule->validate('sub', 'existingsub', $fail);
        expect($failCalled)->toBeTrue('Should fail when sub exists in database');
    });
});

describe('Preset Tests', function (): void {
    it('fails for preset parameter', function (): void {
        $rule = new CreateSub($this->parentKod->id, null, true);
        $failCalled = false;
        $fail = function ($message) use (&$failCalled): void {
            expect($message)->toBe('This Sub is reserved for preset. Try add preset instead.');
            $failCalled = true;
        };

        $rule->validate('sub', 'preset-sub', $fail);
        expect($failCalled)->toBeTrue('Should fail when preset parameter is true');
    });

    it('fails for existing preset in database', function (): void {
        // Create a preset
        Preset::create([
            'name' => 'Test Preset',
            'sub' => 'testpreset',
            'action_type_id' => 1,
        ]);

        $rule = new CreateSub($this->parentKod->id);
        $failCalled = false;
        $fail = function ($message) use (&$failCalled): void {
            expect($message)->toBe('This Sub is reserved for preset. Try add preset instead.');
            $failCalled = true;
        };

        $rule->validate('sub', 'testpreset', $fail);
        expect($failCalled)->toBeTrue('Should fail when sub exists as preset');
    });
});

describe('Valid Sub Tests', function (): void {
    it('passes for new valid sub', function (): void {
        $rule = new CreateSub($this->parentKod->id);
        $failCalled = false;
        $fail = function () use (&$failCalled): void {
            $failCalled = true;
        };

        $rule->validate('sub', 'newsub', $fail);
        expect($failCalled)->toBeFalse('Should pass for new valid sub');

        // Verify no records exist
        expect(Kod::where('kod', 'newsub')
            ->where('parent_id', $this->parentKod->id)
            ->exists()
        )->toBeFalse('Sub should not exist in database');

        expect(Preset::where('sub', 'newsub')->exists())
            ->toBeFalse('Sub should not exist as preset');
    });

    it('passes with numbers and valid symbols', function (): void {
        $rule = new CreateSub($this->parentKod->id);
        $failCalled = false;
        $fail = function () use (&$failCalled): void {
            $failCalled = true;
        };

        $rule->validate('sub', 'sub123-test_name.value~special', $fail);
        expect($failCalled)->toBeFalse('Should pass with all valid characters');
    });
});
