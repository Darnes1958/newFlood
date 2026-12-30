<?php

namespace App\Filament\Portal\Pages;

use App\Filament\Portal\Widgets\Statistics\AgeGroupChart;
use App\Filament\Portal\Widgets\Statistics\BirthDecadeChart;
use App\Filament\Portal\Widgets\Statistics\CountryChart;
use App\Filament\Portal\Widgets\Statistics\FamilyRolesChart;
use App\Filament\Portal\Widgets\Statistics\GenderChart;
use App\Filament\Portal\Widgets\Statistics\LocationChart;
use App\Filament\Portal\Widgets\Statistics\VictimOverviewStats;
use App\Support\VictimStatistics;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Collection;
use UnitEnum;

class Statistics extends Page
{
    protected string $view = 'filament.portal.pages.statistics';

    protected static string|UnitEnum|null $navigationGroup = 'الاطلاع';

    protected static ?string $navigationLabel = 'إحصائيات';

    protected static ?string $title = 'إحصائيات';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::ChartBar;

    protected static ?int $navigationSort = 2;

    protected ?string $heading = 'إحصائيات ضحايا فيضان درنة';

    public Collection $topFamilies;

    public Collection $topStreets;

    public function mount(): void
    {
        $this->topFamilies = VictimStatistics::topFamilyShows(12);
        $this->topStreets = VictimStatistics::topStreets(12);
    }

    public function getTitle(): string|Htmlable
    {
        return 'إحصائيات';
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }

    public function getFooterWidgetsColumns(): int|array
    {
        return [
            'default' => 1,
            'md' => 2,
            'xl' => 2,
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            VictimOverviewStats::class,
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            GenderChart::class,
            FamilyRolesChart::class,
            LocationChart::class,
            CountryChart::class,
            AgeGroupChart::class,
            BirthDecadeChart::class,
        ];
    }
}
