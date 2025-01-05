<?php

declare(strict_types=1);

use App\Livewire\Hub;
use App\Models\Kod as KodModel;

it('redirect to home with invalid kod - link', function () {
    Livewire::test(Hub::class, ['inputKod' => 'invalidKod'])
        ->assertStatus(302)
        ->assertRedirect('/invalidKod');
});

it('redirect to home with inactive kod - link', function () {
    KodModel::factory()->create([
        'kod' => 'inactive',
    ]);

    Livewire::test(Hub::class, ['inputKod' => 'inactive'])
        ->assertStatus(302)
        ->assertRedirect('/inactive');
});

// it('loads page with active kod - link', function () {
//    KodModel::factory()->create([
//        'kod' => 'active',
//        'is_active' => true,
//    ])->actions()->create([
//        'action_type_id' => 1,
//        'is_active' => true,
//        'value' => 'example.com',
//    ]);
//
//    Livewire::test(Hub::class, ['inputKod' => 'active'])
//        ->assertStatus(200)
//        ->assertSet('inputKod', 'active')
//        ->assertViewHas('inputKod', 'active');
// });
// it('shows the hub page for an active Kod with hub subs', function () {
//    // 1) Create parent Kod
//    $kod = KodModel::factory()->create([
//        'kod' => 'crzymind',
//        'is_active' => true,
//    ]);
//
//    // 2) Create some sub Kods
//    $sub1 = KodModel::factory()->create([
//        'kod' => 'crzymind/facebook',
//        'is_active' => true,
//    ]);
//    $sub2 = KodModel::factory()->create([
//        'kod' => 'crzymind/instagram',
//        'is_active' => true,
//    ]);
//
//    // 3) Link them in the 'hubs' pivot
//    HubPivot::create([
//        'kod_id' => $kod->id,
//        'sub_id' => $sub1->id,
//        'sort' => 1,
//    ]);
//    HubPivot::create([
//        'kod_id' => $kod->id,
//        'sub_id' => $sub2->id,
//        'sort' => 2,
//    ]);
//
//    // 4) Access the route /@crzymind
//    $response = get('/@crzymind');
//    $response->assertStatus(200);
//
//    // Possibly check the presence of sub names or links
//    $response->assertSee('facebook')
//        ->assertSee('instagram');
// });
//
// it('redirects if the Kod for a hub is inactive', function () {
//    // Inactive parent Kod
//    $kod = KodModel::factory()->create([
//        'kod' => 'crzymind',
//        'is_active' => false,
//    ]);
//
//    $response = get('/@crzymind');
//    // Based on your Hub logic, it might redirect back to /crzymind or show invalid
//    $response->assertRedirect('/crzymind'); // or check "Invalid Kod" or something
// });
