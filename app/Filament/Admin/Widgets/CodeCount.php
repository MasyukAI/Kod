<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Kod;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CodeCount extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Codes', function () {
                return Kod::withoutGlobalScopes()->count().' Codes';
            })->description('Total codes count'),
        ];
    }
}
