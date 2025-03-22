<?php

declare(strict_types=1);
//
// use App\Models\User;
// use App\Models\Kod;
// use Laravel\Dusk\Browser;
//
// test('it can generate qr codes', function () {
//    $kod = Kod::factory()->create([
//        'user_id' => $this->user->id,
//        'kod' => 'qrtest',
//        'name' => 'QR Test Kod',
//        'is_active' => true
//    ]);
//
//    $this->browse(function (Browser $browser) use ($kod) {
//        $browser->loginAs($this->user)
//               ->visit('/app/kods')
//               ->waitForText('qrtest')
//               // Navigate to QR page
//               ->click("[data-id='{$kod->id}'] [data-actions-trigger]") // Open action menu
//               ->waitForText('QR')
//               ->clickLink('QR')
//               ->assertPathIs("/app/kods/{$kod->id}/qr")
//               // Verify QR elements
//               ->assertPresent('.fi-qr-preview')
//               ->assertPresent('[data-qr-type="regular"]')
//               ->assertPresent('[data-qr-type="hub"]');
//    });
// });
//
// test('it can customize qr settings', function () {
//    $user = User::factory()->create([
//        'email' => $this->getUniqueEmail(),
//        'password' => bcrypt('password'),
//    ]);
//
//    $kod = Kod::factory()->create([
//        'user_id' => $user->id,
//        'kod' => 'customqr',
//        'name' => 'Custom QR Test',
//        'is_active' => true
//    ]);
//
//    $this->browse(function (Browser $browser) use ($user, $kod) {
//        $browser->loginAs($user)
//               ->visit("/app/kods/{$kod->id}/qr")
//               // Test QR customization options
//               ->assertPresent('[name="size"]')
//               ->assertPresent('[name="margin"]')
//               ->assertPresent('[name="color"]')
//               // Change settings
//               ->type('[name="size"]', '300')
//               ->type('[name="margin"]', '2')
//               ->type('[name="color"]', '#000000')
//               // Verify preview updates
//               ->waitFor('.fi-qr-preview-updated');
//    });
// });
//
// test('it can manage hub', function () {
//    $user = User::factory()->create([
//        'email' => $this->getUniqueEmail(),
//        'password' => bcrypt('password'),
//    ]);
//
//    $kod = Kod::factory()->create([
//        'user_id' => $user->id,
//        'kod' => 'hubtest',
//        'name' => 'Hub Test Kod',
//        'is_active' => true
//    ]);
//
//    $this->browse(function (Browser $browser) use ($user, $kod) {
//        $browser->loginAs($user)
//               ->visit('/app/kods')
//               ->waitForText('hubtest')
//               // Navigate to Hub page
//               ->click("[data-id='{$kod->id}'] [data-actions-trigger]") // Open action menu
//               ->waitForText('Hub')
//               ->clickLink('Hub')
//               ->assertPathIs("/app/kods/{$kod->id}/hub")
//               // Test hub management
//               ->assertSee('Hub Management')
//               ->assertPresent('[data-button-action="add-to-hub"]');
//    });
// });
//
// test('it can add kods to hub', function () {
//    $user = User::factory()->create([
//        'email' => $this->getUniqueEmail(),
//        'password' => bcrypt('password'),
//    ]);
//
//    $mainKod = Kod::factory()->create([
//        'user_id' => $user->id,
//        'kod' => 'mainhub',
//        'name' => 'Main Hub Kod',
//        'is_active' => true
//    ]);
//
//    $subKod = Kod::factory()->create([
//        'user_id' => $user->id,
//        'kod' => 'subkod',
//        'name' => 'Sub Kod',
//        'is_active' => true
//    ]);
//
//    $this->browse(function (Browser $browser) use ($user, $mainKod, $subKod) {
//        $browser->loginAs($user)
//               ->visit("/app/kods/{$mainKod->id}/hub")
//               // Add a kod to hub
//               ->click('[data-button-action="add-to-hub"]')
//               ->waitForText('Select Kods')
//               ->check("[name='kods[]'][value='{$subKod->id}']")
//               ->click('[type="submit"]')
//               ->waitForText('added to hub')
//               // Verify kod appears in hub
//               ->assertSee('subkod');
//    });
// });
//
// test('it can reorder hub items', function () {
//    $user = User::factory()->create([
//        'email' => $this->getUniqueEmail(),
//        'password' => bcrypt('password'),
//    ]);
//
//    $mainKod = Kod::factory()->create([
//        'user_id' => $user->id,
//        'kod' => 'orderhub',
//        'name' => 'Order Hub Kod',
//        'is_active' => true
//    ]);
//
//    $subKods = Kod::factory()->count(2)->create([
//        'user_id' => $user->id,
//        'is_active' => true
//    ]);
//
//    $this->browse(function (Browser $browser) use ($user, $mainKod, $subKods) {
//        $browser->loginAs($user)
//               ->visit("/app/kods/{$mainKod->id}/hub")
//               // Add kods to hub
//               ->click('[data-button-action="add-to-hub"]')
//               ->waitForText('Select Kods')
//               ->check("[name='kods[]'][value='{$subKods[0]->id}']")
//               ->check("[name='kods[]'][value='{$subKods[1]->id}']")
//               ->click('[type="submit"]')
//               ->waitForText('added to hub')
//               // Test reordering
//               ->assertPresent('.fi-ta-reorder')
//               ->dragUp('.fi-ta-reorder:first-child', 100)
//               ->waitForText('Order updated');
//    });
// });
//
// test('it can remove from hub', function () {
//    $user = User::factory()->create([
//        'email' => $this->getUniqueEmail(),
//        'password' => bcrypt('password'),
//    ]);
//
//    $mainKod = Kod::factory()->create([
//        'user_id' => $user->id,
//        'kod' => 'removehub',
//        'name' => 'Remove Hub Test',
//        'is_active' => true
//    ]);
//
//    $subKod = Kod::factory()->create([
//        'user_id' => $user->id,
//        'kod' => 'removesub',
//        'name' => 'Remove Sub Test',
//        'is_active' => true
//    ]);
//
//    $this->browse(function (Browser $browser) use ($user, $mainKod, $subKod) {
//        $browser->loginAs($user)
//               ->visit("/app/kods/{$mainKod->id}/hub")
//               // Add an item to hub
//               ->click('[data-button-action="add-to-hub"]')
//               ->waitForText('Select Kods')
//               ->check("[name='kods[]'][value='{$subKod->id}']")
//               ->click('[type="submit"]')
//               ->waitForText('added to hub')
//               // Remove from hub
//               ->click("[data-id='{$subKod->id}'] [data-button-action='delete']")
//               ->waitForDialog()
//               ->press('Confirm')
//               ->waitForText('removed from hub')
//               // Verify kod is removed
//               ->assertDontSee('removesub');
//    });
// });
