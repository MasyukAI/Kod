<?php

namespace App\Filament\App\Traits;

trait ApexMatrixTheme
{
    protected function getMatrixThemeOptions(): array
    {
        return [
            'chart' => [
                'background' => '#000000',
                'foreColor' => '#00FF00',
                'toolbar' => [
                    'show' => false,
                ],
                'animations' => [
                    'enabled' => true,
                    'speed' => 800,
                    'animateGradually' => [
                        'enabled' => true,
                        'delay' => 150,
                    ],
                    'dynamicAnimation' => [
                        'enabled' => true,
                        'speed' => 350,
                    ],
                ],
            ],
            'stroke' => [
                'colors' => ['#00FF00', '#00FF00'],
                'width' => [0, 1],
                'curve' => 'smooth',
            ],
            'xaxis' => [
                'labels' => [
                    'style' => [
                        'colors' => '#00FF00',
                        'fontWeight' => 600,
                    ],
                ],
                'axisBorder' => [
                    'show' => true,
                    'color' => '#00FF00',
                ],
                'axisTicks' => [
                    'show' => true,
                    'color' => '#00FF00',
                ],
            ],
            'yaxis' => [
                'labels' => [
                    'style' => [
                        'colors' => '#00FF00',
                        'fontWeight' => 600,
                    ],
                ],
                'axisBorder' => [
                    'show' => true,
                    'color' => '#00FF00',
                ],
                'axisTicks' => [
                    'show' => true,
                    'color' => '#00FF00',
                ],
            ],
            'legend' => [
                'labels' => [
                    'colors' => '#00FF00',
                    'fontWeight' => 600,
                ],
                'markers' => [
                    'fillColors' => ['#00FF00', '#00FF00'],
                ],
            ],
            'colors' => ['#00FF00', '#00FA9A'],
            //            'colors' => ['#6366f1', '#38bdf8'],
            'fill' => [
                'type' => 'gradient',
                'gradient' => [
                    'shade' => 'dark',
                    'type' => 'vertical',
                    'shadeIntensity' => 0.5,
                    'gradientToColors' => ['#32CD32'],
                    'inverseColors' => true,
                    'opacityFrom' => 1,
                    'opacityTo' => 1,
                    'stops' => [0, 100],
                ],
            ],
            //            'grid' => [
            //                'borderColor' => '#00FF00',
            //                'strokeDashArray' => 2,
            //                'yaxis' => [
            //                    'lines' => [
            //                        'show' => true,
            //                        'colors' => ['#00FF00'],
            //                    ],
            //                ],
            //                'xaxis' => [
            //                    'lines' => [
            //                        'show' => true,
            //                        'colors' => ['#00FF00'],
            //                    ],
            //                ],
            //            ],
            'plotOptions' => [
                'bar' => [
                    'borderRadius' => 10,
                    'colors' => [
                        //                        'backgroundBarColors' => ['#00FF00'],
                        'backgroundBarOpacity' => 1,
                        'backgroundBarRadius' => 0,
                    ],
                ],
                'stroke' => [
                    'show' => true,
                    'curve' => 'smooth',
                    'colors' => ['#00FF00', '#00FF00'],
                    'lineCap' => 'round',
                    'width' => 2,
                ],
            ],
            'states' => [
                'active' => [
                    'filter' => [
                        'type' => 'none',
                    ],
                ],
            ],
            'dataLabels' => [
                'enabled' => false,
            ],
            'tooltip' => [
                'theme' => 'dark',
                'style' => [
                    'fontSize' => '12px',
                    'fontFamily' => 'Helvetica, Arial, sans-serif',
                ],
                'y' => [
                    'formatter' => function ($value) {
                        return 'RM '.number_format($value, 2);
                    },
                ],
            ],
        ];
    }
}
