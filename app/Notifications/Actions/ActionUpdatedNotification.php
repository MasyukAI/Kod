<?php

namespace App\Notifications\Actions;

use Filament\Notifications\Notification;

class ActionUpdatedNotification
{
    public function __construct(private $record) {}

    public function __invoke()
    {
        Notification::make()
            ->success()
            ->icon('eos-keyboard-return')
            ->title('Action Updated')
            ->body($this->record->name.' action has been updated successfully.')
            ->send();
    }
}
