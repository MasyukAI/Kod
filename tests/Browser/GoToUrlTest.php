<?php

use Laravel\Dusk\Browser;

test('redirect to instagram', function () {
    $this->browse(function (Browser $browser) {
        $browser->visit('/')
            // Assert that an input form with placeholder "enter kod" exists
            ->assertInputValue('input[placeholder="enter kod"]', '')
            // Type "ig" into the input field
            ->type('input[placeholder="enter kod"]', 'ig')
            // Wait for "Go to Instagram" text to appear below the input field
            ->waitForText('Go to Instagram', 1)
            // Assert that "Go to Instagram" text is visible
            ->assertSee('Go to Instagram')
            ->keys('input[name="inputCode"]', '{enter}') // Simulate hitting the return key

            ->waitForLocation('https://www.instagram.com') // Replace with the expected redirect URL
            ->assertPathIs('https://www.instagram.com');
    });
});
