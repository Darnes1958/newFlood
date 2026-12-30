<?php

namespace App\Filament\Portal\Widgets\Statistics;

use App\Support\VictimStatistics;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;

class AgeGroupChart extends ChartWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'الفئات العمرية وقت الفيضان';

    protected ?string $description = 'محسوبة نسبةً لسنة 2023';

    protected ?string $maxHeight = '300px';

    protected int|string|array $columnSpan = [
        'md' => 2,
        'xl' => 2,
    ];

    public function getHeading(): string|Htmlable|null
    {
        return 'الفئات العمرية وقت الفيضان';
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $data = VictimStatistics::byAgeGroup();

        return [
            'datasets' => [[
                'label' => 'العدد',
                'data' => $data['data'],
                'backgroundColor' => [
                    '#67e8f9',
                    '#34d399',
                    '#fbbf24',
                    '#fb923c',
                    '#f87171',
                    '#a78bfa',
                    '#94a3b8',
                ],
                'borderRadius' => 6,
            ]],
            'labels' => $data['labels'],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}
