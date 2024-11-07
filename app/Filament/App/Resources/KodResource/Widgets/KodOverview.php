<?php

namespace App\Filament\App\Resources\KodResource\Widgets;

use App\Models\KodLog;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Model;

class KodOverview extends BaseWidget
{
    public Model $record;

    protected function getStats(): array
    {
        return [
            Stat::make('<> Accessed Today', function () {
                return KodLog::where('kod_id', $this->record->id)
                    ->whereNotNull('accessed_at')
                    ->where('is_hub', false)
                    ->count('id');
            }),
            Stat::make('@ Accessed Today', function () {
                return KodLog::where('kod_id', $this->record->id)
                    ->whereNotNull('accessed_at')
                    ->where('is_hub', true)
                    ->count('id');
            }),
        ];
    }
}
