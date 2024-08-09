<?php

namespace App\Filament\Admin\Pages\Auth;

use Illuminate\Contracts\Support\Htmlable;

class Login extends \Filament\Pages\Auth\Login
{
    public function getHeading(): Htmlable|string
    {
        return '';
    }
}
