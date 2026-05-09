<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\Kods\Widgets;

use App\Models\Kod;
use App\Models\KodLog;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

final class KodDailyAccessed extends BaseMatrixTheme
{
    public Kod $record;

    protected static ?string $chartId = 'kod-daily-accessed';

    protected static ?string $heading = '<> Accessed';

    //    protected static ?string $pollingInterval = null;

    protected int|string|array $columnSpan = 1;

    public function defineChartData(): array
    {
        $data = Trend::query(
            KodLog::where('kod_id', $this->record->id)
                ->whereNotNull('accessed_at')
                ->where('is_hub', false)
        )
            ->between(
                start: \Illuminate\Support\Facades\Date::parse($this->filters['date_start'] ?? now()->subWeek())->startOfDay(),
                end: \Illuminate\Support\Facades\Date::parse($this->filters['date_end'] ?? now())->endOfDay(),
            )
            ->perDay()
            ->count('id');

        return [
            'chart' => [
                'height' => 300,
            ],
            'series' => [
                [
                    'name' => '<> ',
                    'data' => $data->map(fn (TrendValue $value): mixed => $value->aggregate),
                    'type' => 'column',
                ],
            ],
            'xaxis' => [
                'categories' => $data->map(fn (TrendValue $value): string => \Illuminate\Support\Facades\Date::parse($value->date)->format('j M')),
            ],
            'colors' => ['#FFFFFF'],
        ];
    }

    public function filtersSchema(Schema $schema): Schema
    {
        return $schema->components([
            DatePicker::make('date_start')
                ->default(now()->subWeek())
                ->closeOnDateSelection(),
            DatePicker::make('date_end')
                ->default(now())
                ->closeOnDateSelection(),
        ]);
    }
}
