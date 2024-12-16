<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum KodType: string implements HasLabel
{
    case URL = 'url';
    case MESSAGE = 'message';
    //    case WHATSAPP = 'whatsapp';

    public static function fromValue($value): KodType
    {
        return match ($value) {
            'url' => self::URL,
            'modal' => self::MESSAGE,
            //            'whatsapp' => self::WHATSAPP,
        };
    }

    public function getLabel(): ?string
    {
        return match ($this) {
            self::URL => 'URL',
            self::MESSAGE, => 'Message',
            //            self::WHATSAPP => 'WhatsApp',
        };
    }
}
