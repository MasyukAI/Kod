<?php

declare(strict_types=1);

namespace App\Notifications\Hub;

use App\Enums\Icon;
use Filament\Notifications\Notification;

final class LogoDeletedNotification
{
    public function __construct(private $record) {}

    public function __invoke()
    {
        Notification::make()
            ->success()
            ->icon(Icon::HUB->value)
            ->icon
            ->title('Logo Deleted for Hub')
            ->body('The logo for @'.$this->record->fullKod.' has been deleted successfully.')
            ->send();
    }
}
