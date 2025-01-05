<?php

declare(strict_types=1);

// it('sets the right value to properties with invalid kod', function () {
//    Livewire::test(Kod::class, ['inputKod' => 'invalidKod'])
//        ->assertSet('inputKod', 'invalidKod')
//        ->assertSet('submit', true);
// });
//
// it('can load the page with valid kod', function () {
//    Livewire::test(Kod::class, ['inputKod' => 'validKod'])
//        ->assertRedirect('https://www.google.com');
// });

// it('redirected successfully', function () {
//    $response = $this->get('/cheesypeesy');
//    $response->assertRedirect('https://www.google.com');
// });
//
// it('shows invalid message if non-existent Kod is typed', function () {
//    // e.g. route => GET /someRandomKod
//    $response = get(route('kod', ['inputKod' => 'someRandomKod']));
//    $response->assertOk();
//    $response->assertSee('Invalid Kod'); // or however your view displays an invalid code
// });
//
// // --------------
// // Active Kod With an Action
// // --------------
//
// it('redirects immediately if an active Kod has an Open URL action (http)', function () {
//    // 1) Create an ActionType for "Open URL"
//    $actionType = ActionType::factory()->create([
//        'key' => 'url',
//        'protocol' => 'http://',
//        'action' => 'Open URL',
//    ]);
//
//    // 2) Create a Kod in DB that is active, with a simple name "cheesypeesy"
//    $kod = KodModel::factory()->create([
//        'kod' => 'cheesypeesy',
//        'name' => 'Cheesy Peesy',
//        'is_active' => true,
//        'is_secure' => false,
//    ]);
//
//    // 3) Attach an Action
//    Action::factory()->create([
//        'action_type_id' => $actionType->id,
//        'kod_id' => $kod->id,
//        'value' => 'example.com', // so final URL = "http://example.com"
//        'is_active' => true,
//    ]);
//
//    // 4) Access the route /cheesypeesy
//    $response = get(route('kod', ['inputKod' => 'cheesypeesy']));
//
//    // If your code does a server-side redirect for directLink + http action:
//    // The final redirect should be to "http://example.com"
//    $response->assertRedirect('http://example.com');
// });
//
// // --------------
// // Secure Kod (PassCode)
// // --------------
//
// it('prompts for 6-digit passcode if Kod is_secure=passcode', function () {
//    $kod = KodModel::factory()->create([
//        'kod' => 'secretkod',
//        'is_active' => true,
//        'is_secure' => 'passcode',
//        'passcode' => Hash::make('123456'),
//    ]);
//
//    $response = get(route('kod', ['inputKod' => 'secretkod']));
//    $response->assertStatus(200);
//
//    // The Livewire view should now be in "passcode" input mode
//    $response->assertSee('Enter Passcode'); // or however you label it
// });
//
// it('allows correct passcode and then executes Kod action', function () {
//    // Suppose the Kod is "secretkod", passcode=123456
//    $kod = KodModel::factory()->create([
//        'kod' => 'secretkod',
//        'name' => 'Secret Kod',
//        'is_active' => true,
//        'is_secure' => 'passcode',
//        'passcode' => Hash::make('123456'),
//    ]);
//
//    // Action for redirect to https://example.org
//    $actionType = ActionType::factory()->create([
//        'key' => 'url',
//        'protocol' => 'https://',
//        'action' => 'Open Secure URL',
//    ]);
//
//    Action::factory()->create([
//        'kod_id' => $kod->id,
//        'action_type_id' => $actionType->id,
//        'value' => 'example.org',
//        'is_active' => true,
//    ]);
//
//    // We can do a Livewire test to handle passcode
//    Livewire::test(App\Livewire\Kod::class, [
//        'inputKod' => 'secretkod',
//    ])
//        ->call('handleInputKod')  // parse & query
//        ->call('handlePasscode', ['1', '2', '3', '4', '5', '6'])
//        ->assertEmitted('validPasscode');
//
//    // Then we might check if it sets the action or tries to redirect
//    // (In a real scenario, you'd do a separate functional test confirming final redirect or message.)
// });
//
// // --------------
// // Inactive Kod
// // --------------
//
// it('shows invalid if Kod exists but is inactive', function () {
//    $kod = KodModel::factory()->create([
//        'kod' => 'wondersky',
//        'is_active' => false, // Inactive
//    ]);
//
//    $response = get(route('kod', ['inputKod' => 'wondersky']));
//
//    $response->assertStatus(200);
//    // Possibly something like "Invalid Kod" or "Kod is inactive" in your UI
//    $response->assertSee('Invalid Kod');
// });
//
// // --------------
// // Country Prefix & Sub
// // --------------
//
// it('supports Kods with country code and sub', function () {
//    $kod = KodModel::factory()->create([
//        'kod' => 'powerbrand',
//        'sub' => 'powerbrand/location',
//        'country' => 'uk',
//        'is_active' => true,
//    ]);
//
//    // For demonstration, just ensure route resolution works: /uk/powerbrand/location
//    $response = get('/uk/powerbrand/location');
//    $response->assertOk();  // The Livewire component is displayed
// });
