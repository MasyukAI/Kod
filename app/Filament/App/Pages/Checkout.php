<?php

declare(strict_types=1);

namespace App\Filament\App\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Override;

final class Checkout extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'polaris-payment-icon';

    protected string $view = 'filament.app.pages.checkout';

    protected static ?int $navigationSort = 40;

    protected ?string $heading = '';

    #[Override]
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
