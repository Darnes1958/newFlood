<?php

namespace App\Filament\Portal\Widgets\Statistics;

use App\Support\VictimStatistics;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;

class BirthDecadeChart extends ChartWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'المواليد حسب العقود';

    protected ?string $maxHeight = '300px';

    protected int|string|array $columnSpan = [
        'md' => 2,
        'xl' => 2,
    ];

    public function getHeading(): string|Htmlable|null
    {
        return 'المواليد حسب العقود';
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $data = VictimStatistics::byBirthDecade();

        return [
            'datasets' => [[
                'label' => 'العدد',
                'data' => $data['data'],
                'borderColor' => '#0f766e',
                'backgroundColor' => 'rgba(15, 118, 110, 0.15)',
                'fill' => true,
                'tension' => 0.35,
                'pointRadius' => 4,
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
