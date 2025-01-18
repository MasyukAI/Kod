<?php

declare(strict_types=1);

namespace App\Notifications\Hub;

use App\Enums\Icon;
use Filament\Notifications\Notification;

final class LogoUploadedNotification
{
    public function __construct(private $record) {}

    public function __invoke(): void
    {
        $replaced = $this->record->hasMedia('hub-logos');

        Notification::make()
            ->success()
            ->icon(Icon::HUB->value)
            ->title('Logo '.($replaced ? 'Replaced' : 'Uploaded').' for Hub')
            ->body('A logo has been '.($replaced ? 'replaced' : 'uploaded').' for @'.$this->record->fullKod.' successfully.')
            ->send();
    }
}
