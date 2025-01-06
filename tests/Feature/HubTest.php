<?php

declare(strict_types=1);

use App\Livewire\Hub;
use App\Livewire\Kod;
use App\Models\Hub as HubPivot;
use App\Models\Kod as KodModel;

it('redirect to home with invalid kod - link', function () {
    Livewire::test(Hub::class, ['inputKod' => 'invalidKod'])
        ->assertStatus(302)
        ->assertRedirect('/invalidKod');

    $this->get('/invalidKod') // Simulates accessing the redirected URL
        ->assertStatus(200)
        ->assertSee('invalidKod');
});

it('redirect to home with inactive kod - link', function () {
    KodModel::factory()->create([
        'kod' => 'inactive',
    ]);

    Livewire::test(Hub::class, ['inputKod' => 'inactiveKod'])
        ->assertStatus(302)
        ->assertRedirect('/inactiveKod');

    $this->get('/inactiveKod') // Simulates accessing the redirected URL
        ->assertStatus(200)
        ->assertSee('inactiveKod');
});

it('loads page with active kod - link', function () {
    KodModel::factory()->create([
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => 1,
        'is_active' => true,
        'value' => 'example.com',
    ]);

    Livewire::test(Hub::class, ['inputKod' => 'active'])
        ->assertStatus(200)
        ->assertSet('inputKod', 'active')
        ->assertViewHas('inputKod', 'active');
});

it('loads page with active kod - search', function () {
    KodModel::factory()->create([
        'kod' => 'active',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => 2,
        'is_active' => true,
        'value' => 'example.com',
    ]);

    Livewire::test(Kod::class)
        ->set('inputKod', '@active')
        ->call('search')
        ->assertRedirect('/@active');

    $this->get('/@active') // Simulates accessing the redirected URL
        ->assertStatus(200)
        ->assertSee('active');

    Livewire::test(Hub::class, ['inputKod' => 'active'])
        ->assertStatus(200)
        ->assertSet('inputKod', 'active')
        ->assertViewHas('inputKod', 'active');
});

it('loads page with subs', function () {
    // 1) Create parent Kod
    $action = KodModel::factory()->create([
        'kod' => 'crzymind',
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => 2,
        'is_active' => true,
        'value' => 'example.com',
    ]);

    // 2) Create sub Kods
    $sub1 = KodModel::factory()->create([
        'user_id' => $action->kod->user_id,
        'kod' => 'facebook',
        'sub' => 'crzymind/facebook',
        'parent_id' => $action->kod->id,
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => 1,
        'is_active' => true,
        'value' => 'facebook.com',
    ]);

    $sub2 = KodModel::factory()->create([
        'user_id' => $action->kod->user_id,
        'kod' => 'instagram',
        'sub' => 'crzymind/instagram',
        'parent_id' => $action->kod->id,
        'is_active' => true,
    ])->actions()->create([
        'name' => 'action',
        'action_type_id' => 1,
        'is_active' => true,
        'value' => 'facebook.com',
    ]);

    // 3) Link them in the 'hubs' pivot
    HubPivot::create([
        'kod_id' => $action->kod->id,
        'sub_id' => $sub1->kod->id,
        'sort' => 1,
    ]);
    HubPivot::create([
        'kod_id' => $action->kod->id,
        'sub_id' => $sub2->kod->id,
        'sort' => 2,
    ]);

    // 4) Access the route /@crzymind
    $response = $this->get('/@crzymind');
    $response->assertStatus(200);

    // Check the presence of sub names or links
    $response
        ->assertSee('crzymind/facebook')
        ->assertSee('crzymind/instagram');
});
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
