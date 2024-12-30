<?php

declare(strict_types=1);

namespace App\Notifications\Kods;

use App\Enums\Icon;
use Filament\Notifications\Notification;

final class KodUpdatedNotification
{
    public function __construct(private $record, private $sub = null) {}

    public function __invoke(): void
    {
        Notification::make()
            ->success()
            ->icon(fn () => $this->sub ? Icon::SUB->value : Icon::KOD->value)
            ->title(fn () => $this->sub ? 'Sub Updated' : 'Kod Updated')
            ->body('&lt; '.$this->record->fullKod.' &gt; has been updated successfully.')
            ->send();
    }
}
