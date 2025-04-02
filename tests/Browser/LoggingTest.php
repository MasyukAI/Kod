<?php

declare(strict_types=1);

use App\Models\Kod as KodModel;
use App\Models\KodLog;
use Laravel\Dusk\Browser;

it('log update hub accessed_at/authenticated_at - link', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'google',
        'is_secure' => 'passcode',
        'passcode' => Hash::make('111222'),
        'is_active' => true,
    ]);

    $action = $kod->actions()->create([
        'name' => 'action',
        'action_type_id' => App\Enums\ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.google.com',
    ]);

    $this->browse(function (Browser $browser): void {
        $browser
            ->visit('/@google');

        $log = KodLog::first();

        expect($log->searched_at)->toBeNull()
            ->and($log->accessed_at)->toBeTruthy()
            ->and($log->authenticated_at)->toBeNull();

        //        $browser
        //            ->waitForText('Enter Passcode')
        //            ->waitUsing(3, 300, fn () => $browser->assertFocused('input[id="pin1"]'))
        //            ->type('input[id="pin1"]', 1)
        //            ->type('input[id="pin2"]', 1)
        //            ->type('input[id="pin3"]', 1)
        //            ->type('input[id="pin4"]', 2)
        //            ->type('input[id="pin5"]', 2)
        //            ->type('input[id="pin6"]', 2)
        //            ->waitUntilMissingText('Enter Passcode')
        //            ->waitForLocation('/@google')
        //            ->assertPathIs('/@google');
        //
        //        $log->refresh();
        //
        //        expect($log->searched_at)->toBeNull()
        //            ->and($log->accessed_at)->toBeTruthy()
        //            ->and($log->authenticated_at)->toBeTruthy()
        //            ->and(KodLog::where('kod', '@google')->count())->toBe(1);

    });
});

it('log update kod searched_at/accessed_at/authenticated_at - link', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'google',
        'is_secure' => 'passcode',
        'passcode' => Hash::make('111222'),
        'is_active' => true,
    ]);

    $action = $kod->actions()->create([
        'name' => 'action',
        'action_type_id' => App\Enums\ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.google.com',
    ]);

    $this->browse(function (Browser $browser): void {
        $browser
            ->visit('/google');

        $log = KodLog::first();

        expect($log->searched_at)->toBeNull()
            ->and($log->accessed_at)->toBeTruthy()
            ->and($log->authenticated_at)->toBeNull();

        $browser
            ->waitForText('Enter Passcode')
            ->waitUsing(3, 300, fn () => $browser->assertFocused('input[id="pin1"]'))
            ->type('input[id="pin1"]', 1)
            ->type('input[id="pin2"]', 1)
            ->type('input[id="pin3"]', 1)
            ->type('input[id="pin4"]', 2)
            ->type('input[id="pin5"]', 2)
            ->type('input[id="pin6"]', 2)
            ->waitUntilMissingText('Enter Passcode')
            ->waitForLocation('https://www.google.com/');

        $log->refresh();

        expect($log->searched_at)->toBeNull()
            ->and($log->accessed_at)->toBeTruthy()
            ->and($log->authenticated_at)->toBeTruthy()
            ->and(KodLog::where('kod', 'google')->count())->toBe(1);
    });
});

it('log update hub accessed_at/authenticated_at - search', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'google',
        'is_secure' => 'passcode',
        'passcode' => Hash::make('111222'),
        'is_active' => true,
    ]);

    $action = $kod->actions()->create([
        'name' => 'action',
        'action_type_id' => App\Enums\ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.google.com',
    ]);

    $this->browse(function (Browser $browser): void {
        $browser
            ->visit('/')
            ->type('@inputKod', '@google')
            ->waitForText('Go to Hub');

        $log = KodLog::first();

        expect($log->searched_at)->toBeTruthy()
            ->and($log->accessed_at)->toBeNull()
            ->and($log->authenticated_at)->toBeNull();

        //        $browser
        //            ->keys('@inputKod', '{enter}')
        //            ->waitForText('Enter Passcode')
        //            ->waitUsing(1, 1, fn () => $browser->assertFocused('input[id="pin1"]'));
        //
        //        $log->refresh();
        //
        //        expect($log->searched_at)->toBeTruthy()
        //            ->and($log->accessed_at)->toBeTruthy()
        //            ->and($log->authenticated_at)->toBeNull();
        //
        //        $browser
        //            ->type('input[id="pin1"]', 1)
        //            ->type('input[id="pin2"]', 1)
        //            ->type('input[id="pin3"]', 1)
        //            ->type('input[id="pin4"]', 2)
        //            ->type('input[id="pin5"]', 2)
        //            ->type('input[id="pin6"]', 2)
        //            ->waitUntilMissingText('Enter Passcode')
        //            ->waitForLocation('/@google');
        //
        //        $log->refresh();
        //
        //        expect($log->searched_at)->toBeTruthy()
        //            ->and($log->accessed_at)->toBeTruthy()
        //            ->and($log->authenticated_at)->toBeTruthy()
        //            ->and(KodLog::where('kod', '@google')->count())->toBe(1);
    });
});

it('log update kod searched_at/accessed_at/authenticated_at - search', function (): void {
    $kod = KodModel::factory()->create([
        'user_id' => $this->user->id,
        'kod' => 'google',
        'is_secure' => 'passcode',
        'passcode' => Hash::make('111222'),
        'is_active' => true,
    ]);

    $action = $kod->actions()->create([
        'name' => 'action',
        'action_type_id' => App\Enums\ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.google.com',
    ]);

    $this->browse(function (Browser $browser): void {
        $browser
            ->visit('/')
            ->type('@inputKod', 'google')
            ->waitForText('Go to Google');

        $log = KodLog::first();

        expect($log->searched_at)->toBeTruthy()
            ->and($log->accessed_at)->toBeNull()
            ->and($log->authenticated_at)->toBeNull();

        $browser
            ->keys('@inputKod', '{enter}')
            ->waitForText('Enter Passcode')
            ->waitUsing(1, 1, fn () => $browser->assertFocused('input[id="pin1"]'));

        $log->refresh();

        expect($log->searched_at)->toBeTruthy()
            ->and($log->accessed_at)->toBeTruthy()
            ->and($log->authenticated_at)->toBeNull();

        $browser
            ->type('input[id="pin1"]', 1)
            ->type('input[id="pin2"]', 1)
            ->type('input[id="pin3"]', 1)
            ->type('input[id="pin4"]', 2)
            ->type('input[id="pin5"]', 2)
            ->type('input[id="pin6"]', 2)
            ->waitUntilMissingText('Enter Passcode')
            ->waitForLocation('https://www.google.com/');

        $log->refresh();

        expect($log->searched_at)->toBeTruthy()
            ->and($log->accessed_at)->toBeTruthy()
            ->and($log->authenticated_at)->toBeTruthy()
            ->and(KodLog::where('kod', 'google')->count())->toBe(1);
    });
});
