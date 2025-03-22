<?php

declare(strict_types=1);

namespace App\Livewire\Account;

use Filament\Notifications\Notification;
use Override;
use Wallo\FilamentCompanies\Http\Livewire\SetPasswordForm;

final class SetPassword extends SetPasswordForm
{
    #[Override]
    public function passwordSet(): void
    {
        Notification::make()
            ->title(__('filament-companies::default.notifications.password_set.title'))
            ->success()
            ->body(__('filament-companies::default.notifications.password_set.body'))
            ->send();
    }
}
