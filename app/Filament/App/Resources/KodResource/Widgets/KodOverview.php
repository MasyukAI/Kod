<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\Widgets;

use App\Models\Kod;
use App\Models\KodLog;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Override;

final class KodOverview extends BaseWidget
{
    public Kod $record;

    #[Override]
    protected function getStats(): array
    {
        return [
            Stat::make('<> Accessed Today', fn () => KodLog::where('kod_id', $this->record->id)
                ->where('is_hub', false)
                ->whereDate('accessed_at', today())
                ->count('id')),
            Stat::make('<> Accessed All Time', fn () => KodLog::where('kod_id', $this->record->id)
                ->whereNotNull('accessed_at')
                ->where('is_hub', false)
                ->count('id')),
            Stat::make('@ Accessed Today', fn () => KodLog::where('kod_id', $this->record->id)
                ->whereDate('accessed_at', today())
                ->where('is_hub', true)
                ->count('id')),

            Stat::make('@ Accessed All Time', fn () => KodLog::where('kod_id', $this->record->id)
                ->whereNotNull('accessed_at')
                ->where('is_hub', true)
                ->count('id')),
        ];
    }
}
