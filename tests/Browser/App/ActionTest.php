<?php

declare(strict_types=1);

// use App\Enums\ActionType;
// use App\Models\Kod as KodModel;
// use App\Models\User;
// use Laravel\Dusk\Browser;

// it('truncate preset suffix', function (): void {
//     $this->user = User::factory()->create(['email_verified_at' => now()]);
//     $kod = KodModel::factory()->create([
//         'user_id' => $this->user->id,
//         'kod' => 'testkod',
//         'is_active' => true,
//     ]);

//     $fb = KodModel::factory()->create([
//         'user_id' => $this->user->id,
//         'parent_id' => $kod->id,
//         'kod' => 'facebook',
//         'sub' => 'testkod/facebook',
//         'preset_id' => 13,
//         'is_active' => true,
//     ])->actions()->create([
//         'name' => 'facebook',
//         'action_type_id' => ActionType::getId('Open Secure URL'),
//         'is_active' => true,
//         'value' => 'GoodMorning',
//     ]);

//     $this->browse(function (Browser $browser) use ($fb): void {
//         $browser->loginAs($this->user)
//             ->refresh()
//             ->visit('https://'.config('filament.app_domain').'/kods/'.$fb->kod->id.'/actions')
//             ->assertSee('Actions')
//             ->waitFor('@actions-action', 15)
//             ->click('@actions-action')
//             ->click('@edit-action')
//             ->waitForInput('mountedTableActionsData.0.secure_url')
//             ->clear('mountedTableActionsData.0.secure_url')
//             ->type('mountedTableActionsData.0.secure_url', 'https://www.facebook.com/GoodNight')
//             ->waitUsing(3, 700, fn (): bool => $browser->inputValue('mountedTableActionsData.0.secure_url') === 'GoodNight')
//             ->assertInputValue('mountedTableActionsData.0.secure_url', 'GoodNight')
//             ->press('Save')
//             ->waitForText('Action Updated', 10);
//     });

//     $fb->refresh();

//     expect($fb->value)->toBe('GoodNight');
// });
