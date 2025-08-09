<?php

declare(strict_types=1);

use App\Enums\ActionType;
use App\Models\Kod as KodModel;
use App\Models\User;
use Laravel\Dusk\Browser;

beforeEach(function (): void {
    $this->user = User::factory()->create(['email_verified_at' => now()]);
});

it('renders the homepage successfully', function (): void {
    $user = $this->user;
    $this->browse(function (Browser $browser) use ($user): void {
        $browser->loginAs($user->id);

        $browser->assertAuthenticated();
        $browser->visit('/');
        $browser->assertPresent('@inputKod');
        $browser->assertScript('document.getElementById("inputKod").getAttribute("placeholder") === "enter kod"');
        $browser->assertFocused('@inputKod');
        $browser->assertPresent('img[alt="Kod"]');
        $browser->assertSourceHas('dusk="less-than"');
        $browser->assertSourceHas('dusk="more-than"');
        $browser->assertScript('document.querySelector("img[alt=\'Kod\']").complete && document.querySelector("img[alt=\'Kod\']").naturalHeight > 0');
        $browser->assertSee('How KOD Works');
        $browser->assertSee('About');
        $browser->assertSee('Privacy');
        $browser->assertSee('Terms');
        $browser->assertPresent('img[alt="'.$user->name.'"]');
    });
});

it('types only allowed characters', function (): void {
    $user = $this->user;
    $this->browse(function (Browser $browser) use ($user): void {
        $browser->loginAs($user->id);
        $browser->visit('/');
        $browser->click('@inputKod')
            ->type('@inputKod', 'hello')
            ->assertScript('document.getElementById("inputKod").textContent === "hello"')
            ->type('@inputKod', '@~`!1@2#3$ 4%5^ 6&7* 8(9) 0_-+=')
            ->assertScript('document.getElementById("inputKod").textContent === "@~1@234567890_-"');
    });
});

// it('toggles dark mode correctly', function (): void {
//     $user = $this->user;
//     $this->browse(function (Browser $browser) use ($user): void {
//         $browser->loginAs($user->id);
//         $browser->visit('/');
//         $browser->pause(500);
//         $browser->assertPresent('@darkModeToggle');
//         $browser->click('@darkModeToggle');
//         $browser->assertScript('!document.documentElement.classList.contains("dark")');
//         $browser->click('@darkModeToggle');
//         $browser->pause(500);
//         $browser->assertScript('document.documentElement.classList.contains("dark")');
//     });
// });

it('redirected successfully', function (): void {
    //     Create the Kod record
    $user = $this->user;
    $kod = KodModel::factory()->create([
        'user_id' => $user->id,
        'kod' => 'google',
        'is_active' => true,
    ]);

    // Attach the action to the Kod
    $action = $kod->actions()->create([
        'name' => 'action',
        'action_type_id' => ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'www.google.com', // Use HTTPS to avoid mismatched expectations
    ]);

    $this->browse(function (Browser $browser) use ($user): void {
        $browser->loginAs($user->id);
        $browser
            ->visit('/google')
            ->assertUrlIs('https://www.google.com/');
    });
});
