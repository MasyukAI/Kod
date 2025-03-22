<?php

declare(strict_types=1);
//
// use App\Models\User;
// use App\Models\Kod;
// use App\Models\Action;
// use Laravel\Dusk\Browser;
//
// beforeEach(function () {
//   $this->kod = Kod::factory()->create([
//       'user_id' => $this->user->id,
//       'kod' => 'actiontest',
//       'name' => 'Action Test Kod',
//       'is_active' => true
//   ]);
// });
//
// test('it can create url action', function () {
//    $this->browse(function (Browser $browser) {
//        $browser->loginAs($this->user)
//               ->visit('https://'.config('filament.app_domain').'/kods/'.$this->kod->id.'/actions')
//               // Create new action
//               ->waitFor('@create-action')
//               ->click('@create-action')
//               ->waitForText('New')
//               ->waitForText('Action Type')
//               ->pause(2000) // Give more time for the form to load
//               // Select URL action type using radio deck
//               ->waitFor('[name="data[action_type_id]"]')
//               ->radio('data[action_type_id]', '1') // Select URL action type
//               ->waitFor('.fi-url-input')
//               // Fill action details
//               ->type('[name="data[value]"]', 'https://example.com')
//               ->type('[name="data[name]"]', 'Test URL Action')
//               ->check('[name="data[is_active]"]')
//               // Submit
//               ->click('[type="submit"]')
//               ->waitForText('created successfully')
//               // Verify action appears
//               ->assertSee('https://example.com')
//               ->assertSee('Open Secure URL');
//    });
// });
//
// //test('it validates url format', function () {
// //    $this->browse(function (Browser $browser) {
// //        $browser->loginAs($this->user)
// //               ->visit("/app/kods/{$this->kod->id}/actions")
// //               ->click('[data-button-action="create"]')
// //               ->waitForText('New Action')
// //               // Select URL action type
// //               ->select('[name="action_type_id"]', '1') // URL type ID
// //               ->waitFor('.fi-url-input')
// //               // Test invalid URL
// //               ->type('[name="value"]', 'invalid-url')
// //               ->type('[name="name"]', 'Invalid URL Test')
// //               ->check('[name="is_active"]')
// //               ->click('[type="submit"]')
// //               // Verify validation message
// //               ->assertSee('must be a valid URL')
// //               // Test valid URL
// //               ->type('[name="value"]', 'https://example.com')
// //               ->click('[type="submit"]')
// //               ->waitForText('created successfully');
// //    });
// //});
// //
// //test('it can create modal action', function () {
// //    $this->browse(function (Browser $browser) {
// //        $browser->loginAs($this->user)
// //               ->visit("/app/kods/{$this->kod->id}/actions")
// //               ->click('[data-button-action="create"]')
// //               ->waitForText('New Action')
// //               // Select Modal action type
// //               ->select('[name="action_type_id"]', '2') // Modal type ID
// //               ->waitFor('.fi-modal-input')
// //               // Fill action details
// //               ->type('[name="value"]', 'Test modal message')
// //               ->type('[name="name"]', 'Test Modal Action')
// //               ->check('[name="is_active"]')
// //               // Submit
// //               ->click('[type="submit"]')
// //               ->waitForText('created successfully')
// //               // Verify action appears
// //               ->assertSee('Test modal message')
// //               ->assertSee('Display Message');
// //    });
// //});
// //
// //test('it can toggle action status', function () {
// //    $action = Action::factory()->create([
// //        'kod_id' => $this->kod->id,
// //        'action_type_id' => 1, // URL type ID
// //        'value' => 'https://example.com',
// //        'name' => 'Toggle Test Action',
// //        'is_active' => true
// //    ]);
// //
// //    $this->browse(function (Browser $browser) {
// //        $browser->loginAs($this->user)
// //               ->visit("/app/kods/{$this->kod->id}/actions")
// //               // Toggle action status
// //               ->click("[data-id='{$action->id}'] .fi-ta-toggle")
// //               ->waitForText('updated successfully')
// //               // Verify status changed
// //               ->assertPresent("[data-id='{$action->id}'] [aria-checked='false']");
// //    });
// //});
// //
// //test('it can edit action', function () {
// //    $action = Action::factory()->create([
// //        'kod_id' => $this->kod->id,
// //        'action_type_id' => 1, // URL type ID
// //        'value' => 'https://example.com',
// //        'name' => 'Edit Test Action',
// //        'is_active' => true
// //    ]);
// //
// //    $this->browse(function (Browser $browser) use ($action) {
// //        $browser->loginAs($this->user)
// //               ->visit("/app/kods/{$this->kod->id}/actions")
// //               // Edit the action
// //               ->click("[data-id='{$action->id}'] [data-button-action='edit']")
// //               ->waitForText('Edit Action')
// //               ->type('[name="value"]', 'https://updated-example.com')
// //               ->type('[name="name"]', 'Updated Action Name')
// //               ->click('[type="submit"]')
// //               ->waitForText('updated successfully')
// //               // Verify changes
// //               ->assertSee('https://updated-example.com')
// //               ->assertSee('Updated Action Name');
// //    });
// //});
// //
// //test('it can delete action', function () {
// //    $action = Action::factory()->create([
// //        'kod_id' => $this->kod->id,
// //        'action_type_id' => 1, // URL type ID
// //        'value' => 'https://example.com',
// //        'name' => 'Delete Test Action',
// //        'is_active' => true
// //    ]);
// //
// //    $this->browse(function (Browser $browser) use ($action) {
// //        $browser->loginAs($this->user)
// //               ->visit("/app/kods/{$this->kod->id}/actions")
// //               // Delete the action
// //               ->click("[data-id='{$action->id}'] [data-button-action='delete']")
// //               ->waitForDialog()
// //               ->press('Confirm')
// //               ->waitForText('deleted successfully')
// //               // Verify action is removed
// //               ->assertDontSee('Delete Test Action');
// //    });
// //});
// //
// //test('it shows action type specific fields', function () {
// //    $this->browse(function (Browser $browser) {
// //        $browser->loginAs($this->user)
// //               ->visit("/app/kods/{$this->kod->id}/actions")
// //               ->click('[data-button-action="create"]')
// //               ->waitForText('New Action')
// //               // Check URL type fields
// //               ->select('[name="action_type_id"]', '1') // URL type ID
// //               ->waitFor('.fi-url-input')
// //               ->assertPresent('.fi-protocol-select')
// //               // Check Modal type fields
// //               ->select('[name="action_type_id"]', '2') // Modal type ID
// //               ->waitFor('.fi-modal-input')
// //               ->assertPresent('.fi-message-editor');
// //    });
// //});
