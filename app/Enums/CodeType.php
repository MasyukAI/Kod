<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum CodeType: string implements HasLabel
{
    case URL = 'url';
    case MESSAGE = 'message';

    public function getLabel(): ?string
    {
        return $this->name;
    }
}
