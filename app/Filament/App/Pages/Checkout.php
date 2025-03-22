<?php

declare(strict_types=1);

namespace App\Filament\App\Pages;

use Filament\Pages\Page;
use Override;

final class Checkout extends Page
{
    protected static ?string $navigationIcon = 'polaris-payment-icon';

    protected static string $view = 'filament.app.pages.checkout';

    protected static ?int $navigationSort = 40;

    protected ?string $heading = '';

    #[Override]
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
