<?php

declare(strict_types=1);

namespace App\Notifications\Hub;

use App\Models\Kod;
use Filament\Notifications\Notification;

final readonly class SubsAttachedNotification
{
    public function __construct(
        private Kod $kod,
        private int $count
    ) {}

    public function __invoke(): Notification
    {
        return Notification::make()
            ->success()
            ->title("{$this->count} Subs attached to Hub")
            ->body('All active Subs have been attached to @'.$this->kod->fullKod.' successfully.')
            ->send();
    }
}
