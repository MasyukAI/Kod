<?php

namespace App\Filament\Widgets;

use App\Models\Code;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CodeCount extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Codes', function () {
                return Code::withoutGlobalScopes()->count().' Codes';
            })->description('Total codes count'),
        ];
    }
}
