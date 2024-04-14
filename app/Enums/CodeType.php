<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum CodeType: string implements HasLabel
{
    case URL = 'url';
    case MESSAGE = 'message';
    case QrCode = 'QrCode';
    case Transfer = 'Transfer';

    public function getLabel(): ?string
    {
        return $this->name;
    }
}
