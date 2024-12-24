<?php

declare(strict_types=1);

namespace App\Notifications\Qr;

use App\Enums\Icon;
use Filament\Notifications\Notification;

final class QrResetNotification
{
    public function __construct(private $record, private $is_hub) {}

    public function __invoke(): void
    {
        Notification::make()
            ->success()
            ->icon(Icon::QR->value)
            ->title('QR Settings Reset')
            ->body('QR settings for &lt; '.($this->is_hub ? '@' : '').$this->record->fullKod.' &gt; has been reset successfully.')
            ->send();
    }
}
