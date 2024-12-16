<?php

declare(strict_types=1);

namespace App\Livewire\Charts;

use App\Filament\App\Resources\KodResource\Widgets\BaseMatrixTheme;
use App\Models\KodLog;
use Filament\Forms\Components\DatePicker;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

final class KodDailyAccessed extends BaseMatrixTheme
{
    public Model $record;

    public ?string $filter;

    protected static ?string $chartId = 'user-kod-accesses-chart';

    protected static ?string $heading = 'Kod Daily Accessed';

    protected static ?string $pollingInterval = null;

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

    //    public function rendering(): void
    //    {
    //        $this->updateOptions();
    //    }
    //
    //    public function updateOptions(): void
    //    {
    //        if ($this->options !== $this->getOptions()) {
    //
    //            $this->options = $this->getOptions();
    //
    //            if (! $this->dropdownOpen) {
    //                $this
    //                    ->dispatch('updateOptions', options: $this->options)
    //                    ->self();
    //            }
    //        }
    //    }

    //    protected function getFilters(): ?array
    //    {
    //        $months = range(now()->month, 11);
    //        $newMonths = [];
    //
    //        foreach ($months as $month) {
    //            $date = now()->startOfYear()->addMonths($month - 1);
    //            $monthName = $date->format('M Y'); // Format as "Nov 2024"
    //            $newMonths[$month] = $monthName;
    //        }
    //
    //        return $newMonths;
    //    }
}
