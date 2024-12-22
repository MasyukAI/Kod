<?php

declare(strict_types=1);

namespace App\Notifications\Kods;

use App\Enums\Icon;
use Filament\Notifications\Notification;

final class KodCreatedNotification
{
    public function __construct(private $record) {}

    public function __invoke(): void
    {
        Notification::make()
            ->success()
            ->icon(Icon::KOD->value)
            ->title('Kod Created')
            ->body('&lt; '.$this->record->fullKod.' &gt; has been created successfully.')
            ->send();
    }
}
