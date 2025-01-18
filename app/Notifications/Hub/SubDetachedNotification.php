<?php

declare(strict_types=1);

namespace App\Notifications\Hub;

use App\Enums\Icon;
use Filament\Notifications\Notification;

final class SubDetachedNotification
{
    public function __construct(private $data, private $record) {}

    public function __invoke(): void
    {

        Notification::make()
            ->success()
            ->icon(Icon::SUB->value)
            ->title('Sub detached from Hub')
            ->body('&lt; '.$this->record->fullKod.'/'.$this->data['kod'].' &gt; has been detached from @'.$this->record->fullKod.' successfully.')
            ->send();
    }
}
