<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ActionType: string implements HasLabel
{
    case OPEN_URL = 'Open Url';
    case OPEN_SECURE_URL = 'Open Secure URL';

    case DISPLAY_MESSAGE = 'Display Message';

    public static function fromValue($value): ActionType
    {
        return match ($value) {
            'Open Url' => self::OPEN_URL,
            'Open Secure URL' => self::OPEN_SECURE_URL,
            'Display Message' => self::DISPLAY_MESSAGE,
        };
    }

    public function getLabel(): ?string
    {
        return match ($this) {
            self::OPEN_URL => 'Open URL',
            self::OPEN_SECURE_URL, => 'Open Secure URL',
            self::DISPLAY_MESSAGE => 'Display Message',
        };
    }
}
