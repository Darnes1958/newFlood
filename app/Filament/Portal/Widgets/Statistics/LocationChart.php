<?php

namespace App\Filament\Portal\Widgets\Statistics;

use App\Support\VictimStatistics;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;

class LocationChart extends ChartWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'حسب موقع السكن';

    protected ?string $description = 'شرق / غرب الوادي وما حوله';

    protected ?string $maxHeight = '280px';

    protected int|string|array $columnSpan = [
        'md' => 2,
        'xl' => 2,
    ];

    public function getHeading(): string|Htmlable|null
    {
        return 'حسب موقع السكن';
    }

    protected function getType(): string
    {
        return 'pie';
    }

    protected function getData(): array
    {
        $data = VictimStatistics::byLocation();

        return [
            'datasets' => [[
                'data' => $data['data'],
                'backgroundColor' => [
                    '#0369a1',
                    '#c2410c',
                    '#4d7c0f',
                    '#7e22ce',
                    '#64748b',
                    '#a8a29e',
                ],
                'borderWidth' => 0,
            ]],
            'labels' => $data['labels'],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
