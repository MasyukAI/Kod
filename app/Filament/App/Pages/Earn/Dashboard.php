<?php

declare(strict_types=1);

namespace App\Filament\App\Pages\Earn;

use App\Filament\App\Widgets\EarnOverview;
use Filament\Pages\Dashboard as BaseDashboard;

final class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.app.pages.earn.dashboard';

    protected static ?string $title = 'Dashboard';

    protected static ?string $navigationGroup = 'Earn';

    protected static string $routePath = 'earn';

    protected function getHeaderWidgets(): array
    {
        return [
            EarnOverview::class,
        ];
    }

    public static function canAccess(): bool
    {
        return false;
    }
}
