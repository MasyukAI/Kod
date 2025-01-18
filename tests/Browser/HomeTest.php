<?php

declare(strict_types=1);

use App\Models\Kod as KodModel;
use App\Models\User;
use Laravel\Dusk\Browser;

it('renders the homepage successfully', function (): void {
    $this->browse(function (Browser $browser): void {
        $browser->visit('/')
            ->assertPresent('@inputKod')
            ->assertScript('document.getElementById("inputKod").getAttribute("placeholder") === "enter kod"')
            ->assertFocused('@inputKod')
            ->assertPresent('img[alt="Kod"]')
            ->assertSourceHas('dusk="less-than"')
            ->assertSourceHas('dusk="more-than"')
            ->assertScript('document.querySelector("img[alt=\'Kod\']").complete && document.querySelector("img[alt=\'Kod\']").naturalHeight > 0')
            ->assertSee('Directory')
            ->assertSee('How Kod Works')
            ->assertSee('About')
            ->assertSee('Privacy')
            ->assertSee('Terms')
            ->assertSee('Sign In');
    });
});

it('types only allowed characters', function (): void {
    $this->browse(function (Browser $browser): void {
        $browser->visit('/')
            ->click('@inputKod')
            ->type('@inputKod', 'hello')
            ->assertScript('document.getElementById("inputKod").textContent === "hello"')
            ->type('@inputKod', '@~`!1@2#3$ 4%5^ 6&7* 8(9) 0_-+=')
            ->assertScript('document.getElementById("inputKod").textContent === "@~1234567890_-"');
    });
});

it('toggles dark mode correctly', function (): void {
    $this->browse(function (Browser $browser): void {
        $browser->visit('/')
            ->assertPresent('@darkModeToggle')
            ->click('@darkModeToggle')
            ->assertScript('!document.documentElement.classList.contains("dark")')
            ->click('@darkModeToggle')
            ->assertScript('document.documentElement.classList.contains("dark")');
    });
});

it('redirected successfully', function (): void {
    //     Create the Kod record
    $kod = KodModel::factory()->create([
        'user_id' => User::first()->id,
        'kod' => 'google',
        'is_active' => true,
    ]);

    // Attach the action to the Kod
    $action = $kod->actions()->create([
        'name' => 'action',
        'action_type_id' => App\Enums\ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.google.com', // Use HTTPS to avoid mismatched expectations
    ]);

    $this->browse(function (Browser $browser): void {
        $browser
            ->visit('/google')
            ->assertUrlIs('https://www.google.com/');
    });
});

// //test('it will display Go to url or web name if code is valid & active & no passcode', function () {
// //
// //    $this->browse(function (Browser $browser) {
// //        $browser->visit('/')
// //            // Assert that an input form with placeholder "enter kod" exists
// //            ->assertInputValue('input[placeholder="enter kod"]', '')
// //            // Type "ig" into the input field
// //            ->type('input[placeholder="enter kod"]', 'tt')
// //            // Wait for "Go to Instagram" text to appear below the input field
// //            ->waitForText('Go to TikTok', 3)
// //            // Assert that "Go to Instagram" text is visible
// //            ->assertSee('Go to TikTok')
// //            ->assertSourceHas('valid-code')
// //            ->keys('input[placeholder="enter kod"]', '{enter}')
// //            ->waitUntilMissingText('Go to TikTok')
// //            ->assertUrlIs('https://www.tiktok.com/explore');
// //    });
// //});

// test('visit via link, ask for passcode, enter the right passcode, then redirect', function () {
//
//    $this->browse(function (Browser $browser) {
//        $browser->visit('/x')
//            ->waitForText('Enter the passcode')
//            ->assertSee('Enter the passcode')
//            ->waitFor('input[id="pin1"]')
//            ->assertFocused('input[id="pin1"]')
//            ->type('input[id="pin1"]', 1)
//            ->assertInputValue('input[id="pin1"]', 1)
//            ->assertFocused('input[id="pin2"]')
//            ->type('input[id="pin2"]', 1)
//            ->assertInputValue('input[id="pin2"]', 1)
//            ->assertFocused('input[id="pin3"]')
//            ->type('input[id="pin3"]', 1)
//            ->assertInputValue('input[id="pin3"]', 1)
//            ->assertFocused('input[id="pin4"]')
//            ->type('input[id="pin4"]', 2)
//            ->assertInputValue('input[id="pin4"]', 2)
//            ->assertFocused('input[id="pin5"]')
//            ->type('input[id="pin5"]', 2)
//            ->assertInputValue('input[id="pin5"]', 2)
//            ->assertFocused('input[id="pin6"]')
//            ->type('input[id="pin6"]', 2)
//            ->assertInputValue('input[id="pin6"]', 2)
//            ->waitUntilMissingText('Enter the passcode')
//            ->assertUrlIs('https://x.com/');
//    });
// });
//
// //test('it will display Go to url or web name if code is valid & active & no passcode', function () {
// //
// //    $this->browse(function (Browser $browser) {
// //        $browser->visit('/')
// //            // Assert that an input form with placeholder "enter kod" exists
// //            ->assertInputValue('input[placeholder="enter kod"]', '')
// //            // Type "ig" into the input field
// //            ->type('input[placeholder="enter kod"]', 'tt')
// //            // Wait for "Go to Instagram" text to appear below the input field
// //            ->waitForText('Go to TikTok', 3)
// //            // Assert that "Go to Instagram" text is visible
// //            ->assertSee('Go to TikTok')
// //            ->assertSourceHas('valid-code')
// //            ->keys('input[placeholder="enter kod"]', '{enter}')
// //            ->waitUntilMissingText('Go to TikTok')
// //            ->assertUrlIs('https://www.tiktok.com/explore');
// //    });
// //});
//
// test('it will display nothing if code is valid & active with passcode', function () {
//
//    $this->browse(function (Browser $browser) {
//        $browser->visit('/')
//            // Assert that an input form with placeholder "enter kod" exists
//            ->assertInputValue('input[placeholder="enter kod"]', '')
//            // Type "ig" into the input field
//            ->type('input[placeholder="enter kod"]', 'x')
//            // Wait for "Go to Instagram" text to appear below the input field
//            // Assert that "Go to Instagram" text is visible
//            ->assertDontSee('Go to X');
//    });
// });
//
// it('will ask for passcode if the kod is valid, active & has passcode & type url', function () {
//
//    $this->browse(function (Browser $browser) {
//        $browser->visit('/x')
//            ->assertSee('Enter the passcode');
//    });
// });

// it('will display message if code is valid, active & no passcode & type message', function () {
//
//    $this->browse(function (Browser $browser) {
//        $browser->visit('/honey')
//            ->waitForText('Main layangan di tengah taman')
//            ->assertSee('Main layangan di tengah taman');
//    });
// });
