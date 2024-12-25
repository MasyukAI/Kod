<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;

enum Icon: string implements HasIcon
{
    case KOD = 'untitledui-code-snippet';
    case SUB = 'untitledui-code-snippet-02';
    case HUB = 'phosphor-at-bold';

    case QR = 'solar-qr-code-outline';

    public function getIcon(): string
    {
        return match ($this) {
            self::KOD => 'untitledui-code-snippet',
            self::SUB => 'untitledui-code-snippet-02',
            self::HUB => 'phosphor-at-bold',
            self::QR => 'solar-qr-code-outline',
        };
    }
}
