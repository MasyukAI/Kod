<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\Kods\Widgets;

use App\Models\Kod;
use App\Models\KodLog;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;

final class KodDailyAccessedMethod extends BaseMatrixTheme
{
    public Kod $record;

    protected static ?string $chartId = 'kod-daily-accessed-method';

    protected static ?string $heading = '<> Accessed Method';

    //    protected static ?string $pollingInterval = null;

    protected int|string|array $columnSpan = 1;

    public function defineChartData(): array
    {
        $startDate = \Illuminate\Support\Facades\Date::parse($this->filters['date_start'] ?? now()->subWeek())->startOfDay();
        $endDate = \Illuminate\Support\Facades\Date::parse($this->filters['date_end'] ?? now())->endOfDay();

        // Prepare a date range to ensure all dates are represented
        $dateRange = [];
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $dateKey = $date->format('Y-m-d');
            $dateRange[$dateKey] = $date->format('j M');
        }

        // Initialize arrays to hold counts for each method
        $searchData = array_fill_keys(array_keys($dateRange), 0);
        $linkData = array_fill_keys(array_keys($dateRange), 0);
        $qrData = array_fill_keys(array_keys($dateRange), 0);
        $imageData = array_fill_keys(array_keys($dateRange), 0);

        // Perform a single query that groups by date and method
        $logs = KodLog::where('kod_id', $this->record->id)
            ->whereNotNull('accessed_at')
            ->whereIn('method', ['search', 'link', 'image', 'qr'])
            ->where('is_hub', false)
            ->whereBetween('accessed_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(accessed_at) as date'),
                'method',
                DB::raw('COUNT(id) as aggregate')
            )
            ->groupBy('date', 'method')
            ->orderBy('date')
            ->get();

        // Populate counts from the query results
        foreach ($logs as $log) {
            $date = $log->date;
            switch ($log->method) {
                case 'search':
                    $searchData[$date] = $log->aggregate;
                    break;
                case 'link':
                    $linkData[$date] = $log->aggregate;
                    break;
                case 'qr':
                    $qrData[$date] = $log->aggregate;
                    break;
                case 'image':
                    $imageData[$date] = $log->aggregate;
                    break;
            }
        }

        return [
            'chart' => [
                'height' => 300,
            ],
            'series' => [
                [
                    'name' => 'Search',
                    'data' => array_values($searchData),
                    'type' => 'column',
                ],
                [
                    'name' => 'Link',
                    'data' => array_values($linkData),
                    'type' => 'column',
                ],
                [
                    'name' => 'Image',
                    'data' => array_values($imageData),
                    'type' => 'column',
                ],
                [
                    'name' => 'QR',
                    'data' => array_values($qrData),
                    'type' => 'column',
                ],
            ],
            'legend' => [
                'labels' => [
                    'colors' => ['#00FF00', '#1E90FF', '#FF00FF', '#000000'],
                    'fontWeight' => 600,
                ],
                'markers' => [
                    'fillColors' => ['#00FF00', '#1E90FF', '#FF00FF', '#000000'],
                ],
            ],
            'xaxis' => [
                'categories' => array_values($dateRange),
            ],
            'stroke' => [
                'width' => [0, 0, 0],
                'curve' => 'smooth',
            ],
            'colors' => ['#00FF00', '#1E90FF', '#FF00FF', '#000000'],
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
