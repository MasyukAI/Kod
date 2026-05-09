<?php

declare(strict_types=1);

namespace App\Filament\App\Pages\Auth;

use Override;

final class Login extends \Filament\Auth\Pages\Login
{
    #[Override]
    public function getHeading(): string
    {
        return '';
    }
}
