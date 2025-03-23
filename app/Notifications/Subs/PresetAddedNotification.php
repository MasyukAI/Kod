<?php

declare(strict_types=1);

namespace App\Notifications\Subs;

use App\Enums\Icon;
use Filament\Notifications\Notification;

final class PresetAddedNotification
{
    public function __construct(private $preset) {}

    public function __invoke(): void
    {
        Notification::make()
            ->success()
            ->icon(Icon::SUB->value)
            ->title('Preset Added')
            ->body($this->preset->name.' preset has been added successfully.')
            ->send();
    }
}
