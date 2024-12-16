<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\Widgets;

use App\Models\KodLog;
use Filament\Forms\Components\DatePicker;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

final class KodDailyAccessed extends BaseMatrixTheme
{
    public Model $record;

    protected static ?string $chartId = 'kod-daily-accessed';

    protected static ?string $heading = '<> Accessed';

    protected static ?string $pollingInterval = null;

    protected int|string|array $columnSpan = 1;

    public function defineChartData(): array
    {
        $data = Trend::query(
            KodLog::where('kod_id', $this->record->id)
                ->whereNotNull('accessed_at')
                ->where('is_hub', false)
        )
            ->between(
                start: Carbon::parse($this->filterFormData['date_start'])->startOfDay(),
                end: Carbon::parse($this->filterFormData['date_end'])->endOfDay(),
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
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                    'type' => 'column',
                ],
            ],
            'xaxis' => [
                'categories' => $data->map(fn (TrendValue $value) => Carbon::parse($value->date)->format('j M')),
            ],
            'colors' => ['#FFFFFF'],
        ];
    }

    protected function getFormSchema(): array
    {
        return [
            DatePicker::make('date_start')
                ->default(now()->subWeek())
                ->closeOnDateSelection(),
            DatePicker::make('date_end')
                ->default(now())
                ->closeOnDateSelection(),
        ];
    }
}
