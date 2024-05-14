<?php

use Laravel\Dusk\Browser;

test('it will display Go to url or web name if code is valid & active & no passcode', function () {

    $this->browse(function (Browser $browser) {
        $browser->visit('/')
            // Assert that an input form with placeholder "enter kod" exists
            ->assertInputValue('input[placeholder="enter kod"]', '')
            // Type "ig" into the input field
            ->type('input[placeholder="enter kod"]', 'tt')
            // Wait for "Go to Instagram" text to appear below the input field
            ->waitForText('Go to TikTok', 3)
            // Assert that "Go to Instagram" text is visible
            ->assertSee('Go to TikTok')
            ->assertSourceHas('valid-code');
    });
});

test('it will display nothing if code is valid & active with passcode', function () {

    $this->browse(function (Browser $browser) {
        $browser->visit('/')
            // Assert that an input form with placeholder "enter kod" exists
            ->assertInputValue('input[placeholder="enter kod"]', '')
            // Type "ig" into the input field
            ->type('input[placeholder="enter kod"]', 'x')
            // Wait for "Go to Instagram" text to appear below the input field
            // Assert that "Go to Instagram" text is visible
            ->assertDontSee('Go to X');
    });
});

it('will ask for passcode if the code is valid, active & has passcode & type url', function () {

    $this->browse(function (Browser $browser) {
        $browser->visit('/x')
            ->assertSee('Enter the passcode');
    });
});

it('will display message if code is valid, active & no passcode & type message', function () {

    $this->browse(function (Browser $browser) {
        $browser->visit('/honey')
            ->waitForText('Main layangan di tengah taman')
            ->assertSee('Main layangan di tengah taman');
    });
});
