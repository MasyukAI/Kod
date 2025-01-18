<?php

declare(strict_types=1);

namespace App\Notifications\Actions;

use Filament\Notifications\Notification;

final class ActionDeletedNotification
{
    public function __construct(private $record) {}

    public function __invoke(): void
    {
        Notification::make()
            ->success()
            ->icon('eos-keyboard-return')
            ->title('Action Deleted')
            ->body($this->record->name.' action has been deleted successfully.')
            ->send();
    }
}
