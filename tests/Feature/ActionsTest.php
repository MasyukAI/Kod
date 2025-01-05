<?php

declare(strict_types=1);

use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

// it('redirect to open url', function () {
//    KodModel::factory()->create([
//        'user_id' => $this->user->id,
//        'name' => 'Google',
//        'kod' => 'google',
//        'is_active' => true,
//    ])->actions()->create([
//        'action_type_id' => App\Enums\ActionType::getId('Open URL'),
//        'is_active' => true,
//        'value' => 'www.google.com',
//    ]);
//
//    Livewire::test(Kod::class, ['inputKod' => 'google'])
//        ->assertRedirect('http://google.com');
// });

// 1	url	http://	Open URL	2	2025-01-04 22:32:57	2025-01-04 22:32:57
// 2	url	https://	Open Secure URL	1	2025-01-04 22:32:57	2025-01-04 22:32:57
// 3	modal	filament-message	Display Message	9	2025-01-04 22:32:57	2025-01-04 22:32:57
// 4	url	facetime:	Connect with FaceTime	8	2025-01-04 22:32:57	2025-01-04 22:32:57
// 5	url	whatsapp:	Connect with WhatsApp	3	2025-01-04 22:32:57	2025-01-04 22:32:57
// 6	url	tel:	Make Call	6	2025-01-04 22:32:57	2025-01-04 22:32:57
// 7	url	email:	Compose Email	7	2025-01-04 22:32:57	2025-01-04 22:32:57
// 8	url	imessage:	Connect with iMessage	5	2025-01-04 22:32:57	2025-01-04 22:32:57
// 9	url	sms:	Send SMS	4	2025-01-04 22:32:57	2025-01-04 22:32:57
