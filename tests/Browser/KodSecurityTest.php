<?php

declare(strict_types=1);
//
// use App\Models\User;
// use App\Models\Kod;
// use Laravel\Dusk\Browser;
//
// test('it can set passcode protection', function () {
//    $kod = Kod::factory()->create([
//        'user_id' => $user->id,
//        'kod' => 'securitytest',
//        'name' => 'Security Test Kod',
//        'is_active' => true
//    ]);
//
//    $this->browse(function (Browser $browser) use ($kod) {
//        $browser->loginAs($this->user)
//               ->visit('/app/kods')
//               ->waitForText('securitytest')
//               // Open security modal
//               ->click("[data-id='{$kod->id}'] [data-security-trigger]")
//               ->waitForText('Type')
//               // Set passcode protection
//               ->radio('is_secure', 'passcode')
//               ->waitFor('.passcode-field')
//               ->type('[name="passcode"]', '123456')
//               ->click('[type="submit"]')
//               ->waitForText('updated successfully')
//               // Verify security icon changed
//               ->assertPresent("[data-id='{$kod->id}'] .heroicon-c-lock-closed");
//    });
// });
//
// test('it validates passcode format', function () {
//    $kod = Kod::factory()->create([
//        'user_id' => $user->id,
//        'kod' => 'validatetest',
//        'name' => 'Validate Test Kod',
//        'is_active' => true
//    ]);
//
//    $this->browse(function (Browser $browser) use ($kod) {
//        $browser->loginAs($this->user)
//               ->visit('/app/kods')
//               ->waitForText('validatetest')
//               // Open security modal
//               ->click("[data-id='{$kod->id}'] [data-security-trigger]")
//               ->waitForText('Type')
//               // Try invalid passcode
//               ->radio('is_secure', 'passcode')
//               ->waitFor('.passcode-field')
//               ->type('[name="passcode"]', '12345') // Too short
//               ->click('[type="submit"]')
//               ->assertSee('must be 6 digits')
//               // Try non-numeric
//               ->type('[name="passcode"]', '12345a')
//               ->click('[type="submit"]')
//               ->assertSee('must be numeric');
//    });
// });
//
// test('it can set password protection', function () {
//    $kod = Kod::factory()->create([
//        'user_id' => $user->id,
//        'kod' => 'passwordtest',
//        'name' => 'Password Test Kod',
//        'is_active' => true
//    ]);
//
//    $this->browse(function (Browser $browser) use ($user, $kod) {
//        $browser->loginAs($this->user)
//               ->visit('/app/kods')
//               ->waitForText('passwordtest')
//               // Open security modal
//               ->click("[data-id='{$kod->id}'] [data-security-trigger]")
//               ->waitForText('Type')
//               // Set password protection
//               ->radio('is_secure', 'password')
//               ->waitFor('.password-field')
//               ->type('[name="password"]', 'secure123')
//               ->click('[type="submit"]')
//               ->waitForText('updated successfully')
//               // Verify security icon changed
//               ->assertPresent("[data-id='{$kod->id}'] .heroicon-c-lock-closed");
//    });
// });
//
// test('it can disable security', function () {
//    $kod = Kod::factory()->create([
//        'user_id' => $user->id,
//        'kod' => 'disabletest',
//        'name' => 'Disable Test Kod',
//        'is_active' => true,
//        'is_secure' => 'password'
//    ]);
//
//    $this->browse(function (Browser $browser) use ($user, $kod) {
//        $browser->loginAs($this->$user)
//               ->visit('/app/kods')
//               ->waitForText('disabletest')
//               // Open security modal
//               ->click("[data-id='{$kod->id}'] [data-security-trigger]")
//               ->waitForText('Type')
//               // Disable security
//               ->radio('is_secure', '0')
//               ->click('[type="submit"]')
//               ->waitForText('updated successfully')
//               // Verify security icon changed
//               ->assertPresent("[data-id='{$kod->id}'] .heroicon-c-lock-open");
//    });
// });
//
// test('it preserves existing security when empty', function () {
//    $kod = Kod::factory()->create([
//        'user_id' => $this->user->id,
//        'kod' => 'preservetest',
//        'name' => 'Preserve Test Kod',
//        'is_active' => true,
//        'is_secure' => 'password'
//    ]);
//
//    $this->browse(function (Browser $browser) use ($kod) {
//        $browser->loginAs($this->user)
//               ->visit('/app/kods')
//               ->waitForText('preservetest')
//               // Open security modal
//               ->click("[data-id='{$kod->id}'] [data-security-trigger]")
//               ->waitForText('Type')
//               // Leave password field empty
//               ->radio('is_secure', 'password')
//               ->click('[type="submit"]')
//               ->waitForText('updated successfully')
//               // Verify security is still enabled
//               ->assertPresent("[data-id='{$kod->id}'] .heroicon-c-lock-closed");
//    });
// });
