<?php

declare(strict_types=1);

namespace App\Notifications\Subs;

use App\Enums\Icon;
use Filament\Notifications\Notification;

final class SubCreatedNotification
{
    public function __construct(private $data, private $record) {}

    public function __invoke(): void
    {
        Notification::make()
            ->success()
            ->icon(Icon::SUB->value)
            ->title('Sub Created')
            ->body('&lt; '.$this->record->fullKod.'/'.$this->data['kod'].' &gt; has been created successfully.')
            ->send();
    }
}
