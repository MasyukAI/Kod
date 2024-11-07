<?php

namespace App\Filament\App\Resources\KodResource\Widgets;

use App\Models\KodLog;
use Filament\Forms\Components\DatePicker;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class KodDailyAccessedMethod extends BaseMatrixTheme
{
    protected static ?string $chartId = 'kod-daily-accessed-method';

    protected static ?string $heading = '<> Accessed Method';

    protected static ?string $pollingInterval = null;

    public Model $record;

    public ?string $filter;

    protected int|string|array $columnSpan = 1;

    public function defineChartData(): array
    {
        $this->filter = Carbon::now()->month;

        $search = Trend::query(
            KodLog::where('kod_id', $this->record->id)
                ->whereNotNull('accessed_at')
                ->where('method', 'search')
                ->where('is_hub', false)
        )
            ->between(
                start: Carbon::parse($this->filterFormData['date_start'])->startOfDay(),
                end: Carbon::parse($this->filterFormData['date_end'])->endOfDay(),
            )
            ->perDay()
            ->count('id');

        $link = Trend::query(
            KodLog::where('kod_id', $this->record->id)
                ->whereNotNull('accessed_at')
                ->where('method', 'link')
                ->where('is_hub', false)
        )
            ->between(
                start: Carbon::parse($this->filterFormData['date_start'])->startOfDay(),
                end: Carbon::parse($this->filterFormData['date_end'])->endOfDay(),
            )
            ->perDay()
            ->count('id');

        $qr = Trend::query(
            KodLog::where('kod_id', $this->record->id)
                ->whereNotNull('accessed_at')
                ->where('method', 'qr')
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
                    'name' => 'Search ',
                    'data' => $search->map(fn (TrendValue $value) => $value->aggregate),
                    'type' => 'column',
                ],
                [
                    'name' => 'Link ',
                    'data' => $link->map(fn (TrendValue $value) => $value->aggregate),
                    'type' => 'column',
                ],
                [
                    'name' => 'QR ',
                    'data' => $qr->map(fn (TrendValue $value) => $value->aggregate),
                    'type' => 'column',
                ],
            ],
            'legend' => [
                'labels' => [
                    'colors' => ['#00FF00', '#1E90FF', '#FF00FF'], // Match each series color
                    'fontWeight' => 600,
                ],
                'markers' => [
                    'fillColors' => ['#00FF00', '#1E90FF', '#FF00FF'], // Match legend markers to series colors
                ],
            ],
            'xaxis' => [
                'categories' => $search->map(fn (TrendValue $value) => Carbon::parse($value->date)->format('j M')),
            ],
            'stroke' => [
                'colors' => ['#00FF00', '#00FF00'],
                'width' => [0, 0],
                'curve' => 'smooth',
            ],
            'colors' => ['#00FF00', '#1E90FF', '#FF00FF'],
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
