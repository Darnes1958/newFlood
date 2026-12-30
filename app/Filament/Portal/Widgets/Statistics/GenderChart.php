<?php

namespace App\Filament\Portal\Widgets\Statistics;

use App\Support\VictimStatistics;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;

class GenderChart extends ChartWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'حسب الجنس';

    protected ?string $maxHeight = '260px';

    protected int|string|array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];

    public function getHeading(): string|Htmlable|null
    {
        return 'حسب الجنس';
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $data = VictimStatistics::byGender();

        return [
            'datasets' => [[
                'data' => $data['data'],
                'backgroundColor' => ['#0f766e', '#db2777'],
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
