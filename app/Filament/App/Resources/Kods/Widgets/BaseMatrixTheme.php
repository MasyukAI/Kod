<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\Kods\Widgets;

use App\Filament\App\Traits\ApexMatrixTheme;
use Filament\Schemas\Schema;
use Filament\Widgets\ChartWidget\Concerns\HasFiltersSchema;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Override;

abstract class BaseMatrixTheme extends ApexChartWidget
{
    use ApexMatrixTheme;
    use HasFiltersSchema;

    //    protected static ?string $pollingInterval = '60s';

    protected static bool $deferLoading = true;

    /**
     * Abstract method to define series and specific chart data.
     */
    abstract protected function defineChartData(): array;

    /**
     * Abstract method to define the filter schema.
     */
    abstract public function filtersSchema(Schema $schema): Schema;

    /**
     * Update chart options when filters change.
     */
    final public function updatedInteractsWithSchemas(string $statePath): void
    {
        $this->updateOptions();
    }

    #[Override]
    protected function getOptions(): array
    {
        if (! $this->readyToLoad) {
            return [];
        }

        $matrixOptions = $this->getMatrixThemeOptions();
        $chartData = $this->defineChartData();

        return array_replace_recursive($matrixOptions, $chartData);
    }
}
