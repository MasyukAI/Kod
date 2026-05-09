<?php

declare(strict_types=1);

namespace App\Filament\App\Pages\Earn;

use App\Filament\App\Widgets\EarnOverview;
use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use Override;
use UnitEnum;

final class Dashboard extends BaseDashboard
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $title = 'Dashboard';

    protected static string|UnitEnum|null $navigationGroup = 'Earn';

    protected static string $routePath = 'earn';

    #[Override]
    public static function canAccess(): bool
    {
        return false;
    }

    #[Override]
    protected function getHeaderWidgets(): array
    {
        return [
            EarnOverview::class,
        ];
    }
}
