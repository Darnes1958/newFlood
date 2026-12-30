<?php

namespace App\Filament\Portal\Widgets\Statistics;

use App\Support\VictimStatistics;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;

class CountryChart extends ChartWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'حسب الجنسية';

    protected ?string $maxHeight = '320px';

    protected int|string|array $columnSpan = [
        'md' => 2,
        'xl' => 2,
    ];

    public function getHeading(): string|Htmlable|null
    {
        return 'حسب الجنسية';
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $data = VictimStatistics::byCountry();

        return [
            'datasets' => [[
                'label' => 'العدد',
                'data' => $data['data'],
                'backgroundColor' => '#0f766e',
                'borderRadius' => 6,
            ]],
            'labels' => $data['labels'],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'x' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}
