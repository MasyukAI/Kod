<?php

declare(strict_types=1);

use App\Models\Country;
use App\Models\Kod;
use App\Models\ReservedKod;
use App\Models\User;
use App\Rules\CreateKod;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;

uses(DatabaseTransactions::class);

beforeEach(function (): void {
    $country = Country::where('iso2', 'MY')->first();
    $this->user = User::factory()->create([
        'country_id' => $country->id,
    ]);
    Auth::login($this->user);
});

describe('Length Validation Tests', function (): void {
    it('fails for too short kod', function (): void {
        $rule = new CreateKod(false, 'suffix');
        $fail = fn ($message) => expect($message)->toBe('The Kod must be between 5 and 30 characters.');

        $rule->validate('kod', 'test', $fail);
    });

    it('fails for too long kod', function (): void {
        $rule = new CreateKod(false, 'suffix');
        $fail = fn ($message) => expect($message)->toBe('The Kod must be between 5 and 30 characters.');

        $rule->validate('kod', str_repeat('a', 31), $fail);
    });

    it('passes for valid length kod', function (): void {
        $rule = new CreateKod(false, 'suffix');
        $failCalled = false;
        $fail = function () use (&$failCalled): void {
            $failCalled = true;
        };

        $rule->validate('kod', 'valid-kod', $fail);
        expect($failCalled)->toBeFalse();
    });
});

describe('Character Validation Tests', function (): void {
    it('fails for invalid characters', function (): void {
        $rule = new CreateKod(false, 'suffix');
        $expectedMessage = 'The Kod may only contain letters, numbers, and the symbols ~, -, _, and .';
        $fail = fn ($message) => expect($message)->toBe($expectedMessage);

        $rule->validate('kod', 'invalid@kod', $fail);
        $rule->validate('kod', 'invalid#kod', $fail);
        $rule->validate('kod', 'invalid/kod', $fail);
    });

    it('passes for valid characters', function (): void {
        $rule = new CreateKod(false, 'suffix');
        $failCalled = false;
        $fail = function () use (&$failCalled): void {
            $failCalled = true;
        };

        $rule->validate('kod', 'valid-kod', $fail);
        $rule->validate('kod', 'valid_kod', $fail);
        $rule->validate('kod', 'valid.kod', $fail);
        $rule->validate('kod', 'valid~kod', $fail);

        expect($failCalled)->toBeFalse();
    });
});

describe('Existing Kod Tests', function (): void {
    it('fails for existing kod', function (): void {
        $rule = new CreateKod(false, 'suffix', true);
        $fail = fn ($message) => expect($message)->toBe('This Kod has already been taken.');

        $rule->validate('kod', 'existing-kod', $fail);
    });
});

describe('Reserved Kod Tests', function (): void {
    it('fails for reserved kod', function (): void {
        $rule = new CreateKod(false, 'suffix', false, true);
        $fail = fn ($message) => expect($message)->toBe('This Kod is reserved.');

        $rule->validate('kod', 'reserved-kod', $fail);
    });

    it('fails for globally reserved kod', function (): void {
        ReservedKod::create([
            'kod' => 'globalreserved',
            'country' => null,
        ]);

        $rule = new CreateKod(false, 'suffix');
        $failCalled = false;
        $fail = function ($message) use (&$failCalled): void {
            expect($message)->toBe('This Kod is reserved.');
            $failCalled = true;
        };

        $rule->validate('kod', 'globalreserved', $fail);
        expect($failCalled)->toBeTrue();

        // Test with country-specific rule
        $failCalled = false;
        $countryRule = new CreateKod(true, 'suffix');
        $countryRule->validate('kod', 'globalreserved', $fail);
        expect($failCalled)->toBeTrue();
    });
});

describe('Country Specific Tests', function (): void {
    it('fails for existing kod in country', function (): void {
        $baseKod = 'testkod123';
        $fullKod = $baseKod.'kod'; // With suffix

        // Create active kod with suffix
        Kod::factory()->create([
            'kod' => $fullKod,
            'country' => 'MY',
            'user_id' => $this->user->id,
            'is_active' => true,
            'parent_id' => null,
        ]);

        // Verify the record exists first
        expect(Kod::where('kod', $fullKod)
            ->where('country', 'MY')
            ->where('user_id', $this->user->id)
            ->exists()
        )->toBeTrue('Test kod was not created properly');

        $rule = new CreateKod(true, 'suffix');
        $failCalled = false;
        $fail = function ($message) use (&$failCalled): void {
            expect($message)->toBe('This Kod has already been taken.');
            $failCalled = true;
        };

        $rule->validate('kod', $baseKod, $fail);
        expect($failCalled)->toBeTrue('Validation did not fail for existing kod');
    });

    it('fails for reserved kod in country', function (): void {
        ReservedKod::create([
            'kod' => 'reservedkod123',
            'country' => 'MY',
        ]);

        $rule = new CreateKod(true, 'suffix');
        $failCalled = false;
        $fail = function ($message) use (&$failCalled): void {
            expect($message)->toBe('This Kod is reserved.');
            $failCalled = true;
        };

        $rule->validate('kod', 'reservedkod123', $fail);
        expect($failCalled)->toBeTrue();
    });

    it('passes for valid new kod in country', function (): void {
        $rule = new CreateKod(true, 'suffix');
        $failCalled = false;
        $fail = function () use (&$failCalled): void {
            $failCalled = true;
        };

        $rule->validate('kod', 'newvalidkod', $fail);
        expect($failCalled)->toBeFalse();
    });
});

describe('Affix Handling Tests', function (): void {
    it('validates suffix correctly', function (): void {
        Kod::factory()->create([
            'kod' => 'testkodkod', // With suffix
            'country' => null,
            'user_id' => $this->user->id,
            'is_active' => true,
            'parent_id' => null,
        ]);

        $rule = new CreateKod(false, 'suffix');
        $failCalled = false;
        $fail = function ($message) use (&$failCalled): void {
            expect($message)->toBe('This Kod has already been taken.');
            $failCalled = true;
        };

        $rule->validate('kod', 'testkod', $fail);
        expect($failCalled)->toBeTrue();
    });

    it('validates prefix correctly', function (): void {
        Kod::factory()->create([
            'kod' => 'kodtestprefix', // With prefix
            'country' => null,
            'user_id' => $this->user->id,
            'is_active' => true,
            'parent_id' => null,
        ]);

        $rule = new CreateKod(false, 'prefix');
        $failCalled = false;
        $fail = function ($message) use (&$failCalled): void {
            expect($message)->toBe('This Kod has already been taken.');
            $failCalled = true;
        };

        $rule->validate('kod', 'testprefix', $fail);
        expect($failCalled)->toBeTrue();
    });

    it('passes for new kod with affix', function (): void {
        $suffixRule = new CreateKod(false, 'suffix');
        $prefixRule = new CreateKod(false, 'prefix');
        $failCalled = false;
        $fail = function () use (&$failCalled): void {
            $failCalled = true;
        };

        $suffixRule->validate('kod', 'newvalidkod', $fail);
        $prefixRule->validate('kod', 'newvalidkod', $fail);

        expect($failCalled)->toBeFalse();
    });
});
