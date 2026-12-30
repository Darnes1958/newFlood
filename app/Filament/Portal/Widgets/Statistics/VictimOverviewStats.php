<?php

namespace App\Filament\Portal\Widgets\Statistics;

use App\Support\VictimStatistics;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VictimOverviewStats extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'لمحة عامة';

    protected ?string $description = 'أعداد الضحايا المسجّلين في قاعدة فيضان درنة';

    protected int|array|null $columns = [
        'default' => 2,
        'md' => 3,
        'xl' => 4,
    ];

    protected function getStats(): array
    {
        $s = VictimStatistics::overview();
        $total = max(1, $s['total']);

        return [
            Stat::make('إجمالي الضحايا', number_format($s['total']))
                ->description('كل الجنسيات')
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->color('danger'),

            Stat::make('ليبيون', number_format($s['libyans']))
                ->description(round($s['libyans'] / $total * 100, 1).'% من الإجمالي')
                ->color('primary'),

            Stat::make('أجانب', number_format($s['foreigners']))
                ->description(round($s['foreigners'] / $total * 100, 1).'% من الإجمالي')
                ->color('warning'),

            Stat::make('ذكور / إناث', number_format($s['males']).' / '.number_format($s['females']))
                ->description('توزيع الجنس')
                ->color('info'),

            Stat::make('زوار / ضيوف', number_format($s['guests']))
                ->description('لم يكونوا مقيمين دائمين')
                ->color('gray'),

            Stat::make('أثناء العمل', number_format($s['died_at_work']))
                ->description('توفي أثناء أداء العمل')
                ->color('rose'),

            Stat::make('أثناء الإنقاذ', number_format($s['died_rescuing']))
                ->description('توفي أثناء عمليات الإنقاذ')
                ->color('orange'),

            Stat::make('صور متوفرة', number_format($s['with_image']))
                ->description(round($s['with_image'] / $total * 100, 1).'% لديهم صورة')
                ->color('success'),
        ];
    }
}
