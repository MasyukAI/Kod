<?php

declare(strict_types=1);
//
// use App\Models\User;
// use App\Models\Kod;
// use Laravel\Dusk\Browser;
//
// test('it can view list of kods', function () {
//    $user = User::factory()->create([
//        'email' => $this->getUniqueEmail(),
//        'password' => bcrypt('password'),
//    ]);
//
//    $kod = Kod::factory()->create([
//        'user_id' => $user->id,
//        'kod' => 'listtest',
//        'name' => 'List Test Kod',
//        'is_active' => true
//    ]);
//
//    $this->browse(function (Browser $browser) use ($user, $kod) {
//        $browser->loginAs($user)
//               ->visit('/app/kods')
//               ->waitFor('.fi-main')
//               ->waitForTableToLoad()
//               // Verify grid layout exists
//               ->assertPresent('.fi-resource-header')
//               ->assertSee('listtest')
//               // Check for create button
//               ->assertPresent('.fi-btn');
//    });
// });
//
// test('it can create new kod', function () {
//    $user = User::factory()->create([
//        'email' => $this->getUniqueEmail(),
//        'password' => bcrypt('password'),
//    ]);
//
//    $this->browse(function (Browser $browser) use ($user) {
//        $browser->loginAs($user)
//               ->visit('/app/kods')
//               ->waitFor('.fi-main')
//               ->waitForTableToLoad()
//               ->click('.fi-btn')
//               ->waitForModalToOpen()
//               // Fill in kod details
//               ->type('data.kod', 'test')
//               ->waitFor('.mdi-code-tags-check') // Wait for availability check
//               ->radio('data.affix', 'suffix')
//               ->type('data.name', 'Test Kod')
//               // Submit the form
//               ->click('.fi-modal [type="submit"]')
//               ->waitForText('created successfully')
//               // Verify kod appears in list
//               ->waitForTableToLoad()
//               ->assertSee('testkod');
//    });
// });
//
// test('it validates kod format', function () {
//    $user = User::factory()->create([
//        'email' => $this->getUniqueEmail(),
//        'password' => bcrypt('password'),
//    ]);
//
//    $this->browse(function (Browser $browser) use ($user) {
//        $browser->loginAs($user)
//               ->visit('/app/kods')
//               ->waitFor('.fi-main')
//               ->waitForTableToLoad()
//               ->click('.fi-btn')
//               ->waitForModalToOpen()
//               // Test short kod
//               ->type('data.kod', 'te')
//               ->assertSee('5-30 Characters')
//               // Test invalid characters
//               ->type('data.kod', 'test@#$')
//               ->assertSee('The kod format is invalid')
//               // Test valid kod
//               ->type('data.kod', 'validtest')
//               ->waitFor('.mdi-code-tags-check')
//               ->assertDontSee('The kod format is invalid');
//    });
// });
//
// test('it can toggle kod status', function () {
//    $user = User::factory()->create([
//        'email' => $this->getUniqueEmail(),
//        'password' => bcrypt('password'),
//    ]);
//
//    $kod = Kod::factory()->create([
//        'user_id' => $user->id,
//        'kod' => 'toggletest',
//        'name' => 'Toggle Test Kod',
//        'is_active' => true
//    ]);
//
//    $this->browse(function (Browser $browser) use ($user, $kod) {
//        $browser->loginAs($user)
//               ->visit('/app/kods')
//               ->waitFor('.fi-main')
//               ->waitForTableToLoad()
//               ->assertSee('toggletest')
//               // Toggle status
//               ->click('.fi-ta-toggle')
//               ->waitForText('updated successfully')
//               // Verify status changed
//               ->waitForTableToLoad()
//               ->assertPresent('.fi-ta-toggle[aria-checked="false"]');
//    });
// });
//
// test('it can navigate to actions page', function () {
//    $user = User::factory()->create([
//        'email' => $this->getUniqueEmail(),
//        'password' => bcrypt('password'),
//    ]);
//
//    $kod = Kod::factory()->create([
//        'user_id' => $user->id,
//        'kod' => 'actiontest',
//        'name' => 'Action Test Kod',
//        'is_active' => true
//    ]);
//
//    $this->browse(function (Browser $browser) use ($user, $kod) {
//        $browser->loginAs($user)
//               ->visit('/app/kods')
//               ->waitFor('.fi-main')
//               ->waitForTableToLoad()
//               ->assertSee('actiontest')
//               // Navigate to actions
//               ->click('.fi-dropdown-trigger') // Open action menu
//               ->waitFor('.fi-dropdown-list')
//               ->clickLink('Actions')
//               ->waitFor('.fi-main')
//               ->assertPathIs("/app/kods/{$kod->id}/actions")
//               ->assertSee('Actions');
//    });
// });
