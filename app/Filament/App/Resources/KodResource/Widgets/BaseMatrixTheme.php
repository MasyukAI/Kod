<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\Widgets;

use App\Filament\App\Traits\ApexMatrixTheme;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Override;

abstract class BaseMatrixTheme extends ApexChartWidget
{
    use ApexMatrixTheme;

//    protected static ?string $pollingInterval = '60s';

    protected static bool $deferLoading = true;

    /**
     * Abstract method to define series and specific chart data.
     */
    abstract protected function defineChartData(): array;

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
