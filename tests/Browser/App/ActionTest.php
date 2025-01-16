<?php

declare(strict_types=1);

use App\Enums\ActionType;
use App\Models\Kod as KodModel;
use App\Models\User;
use Laravel\Dusk\Browser;

it('truncate preset suffix', function () {
    $kod = KodModel::factory()->create([
        'user_id' => User::first()->id,
        'kod' => 'testkod',
        'is_active' => false,
    ]);

    $fb = KodModel::factory()->create([
        'user_id' => User::first()->id,
        'parent_id' => $kod->id,
        'kod' => 'facebook',
        'sub' => 'testkod/facebook',
        'preset_id' => 13,
        'is_active' => true,
    ])->actions()->create([
        'name' => 'facebook',
        'action_type_id' => ActionType::getId('Open Secure URL'),
        'is_active' => true,
        'value' => 'GoodMorning',
    ]);

    $this->browse(function (Browser $browser) use ($fb) {
        $browser->loginAs(User::first())
            ->visit('https://'.config('filament.app_domain').'/kods/'.$fb->kod->id.'/actions')
            ->waitFor('@actions-action')
            ->click('@actions-action')
            ->click('@action-edit')
            ->waitForInput('mountedTableActionsData.0.secure_url')
            ->clear('mountedTableActionsData.0.secure_url')
            ->type('mountedTableActionsData.0.secure_url', 'https://www.facebook.com/GoodNight')
            ->waitUsing(3, 700, function () use ($browser) {
                return $browser->inputValue('mountedTableActionsData.0.secure_url') === 'GoodNight';
            })
            ->assertInputValue('mountedTableActionsData.0.secure_url', 'GoodNight')
            ->press('Save')
            ->waitForText('Action Updated', 10);
    });

    $fb->refresh();

    expect($fb->value)->toBe('GoodNight');
});
