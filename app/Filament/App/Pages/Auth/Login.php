<?php

declare(strict_types=1);

namespace App\Filament\App\Pages\Auth;

use Illuminate\Contracts\Support\Htmlable;

final class Login extends \Filament\Auth\Pages\Login
{
    public function getHeading(): string | Htmlable
    {
        return '';
    }
}
