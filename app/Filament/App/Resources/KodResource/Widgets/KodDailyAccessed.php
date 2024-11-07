<?php

namespace App\Filament\App\Resources\KodResource\Widgets;

use App\Models\KodLog;
use Filament\Forms\Components\DatePicker;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class KodDailyAccessed extends BaseMatrixTheme
{
    protected static ?string $chartId = 'kod-daily-accessed';

    protected static ?string $heading = 'Kod Daily Accessed';

    protected static ?string $pollingInterval = null;

    public Model $record;

    public ?string $filter;

    protected int|string|array $columnSpan = 1;

    public function defineChartData(): array
    {
        $this->filter = Carbon::now()->month;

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
                    'name' => '',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                    'type' => 'column',
                ],
            ],
            'xaxis' => [
                'categories' => $data->map(fn (TrendValue $value) => Carbon::parse($value->date)->format('j M')),
            ],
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
