<?php

namespace App\Filament\Portal\Pages;

use App\Filament\Portal\Pages\Concerns\ListsSpecialVictims;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class AtWork extends Page implements HasTable
{
    use ListsSpecialVictims;

    protected string $view = 'filament.portal.pages.special-victims';

    protected static string|UnitEnum|null $navigationGroup = 'حالات خاصة';

    protected static ?string $navigationLabel = 'أثناء العمل';

    protected static ?string $title = 'أثناء العمل';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Briefcase;

    protected static ?int $navigationSort = 11;

    protected ?string $heading = 'أثناء العمل';

    public static function getNavigationLabel(): string
    {
        return 'أثناء العمل';
    }

    public function getTitle(): string|Htmlable
    {
        return 'أثناء العمل';
    }

    protected function victimsQuery(): Builder
    {
        return $this->baseVictimQuery()
            ->where('died_at_work', true)
            ->orderBy('street_id')
            ->orderBy('id');
    }

    protected function tableHeading(): string
    {
        return 'أثناء العمل';
    }
}
