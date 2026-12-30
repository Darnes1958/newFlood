<?php

namespace App\Filament\Portal\Widgets\Statistics;

use App\Support\VictimStatistics;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;

class FamilyRolesChart extends ChartWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'أدوار في الشجرة العائلية';

    protected ?string $maxHeight = '260px';

    protected int|string|array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];

    public function getHeading(): string|Htmlable|null
    {
        return 'أدوار في الشجرة العائلية';
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $data = VictimStatistics::byFamilyRole();

        return [
            'datasets' => [[
                'data' => $data['data'],
                'backgroundColor' => ['#b45309', '#15803d', '#7c2d12', '#0e7490'],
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
