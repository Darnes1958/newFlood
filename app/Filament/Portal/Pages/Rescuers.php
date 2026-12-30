<?php

namespace App\Filament\Portal\Pages;

use App\Filament\Portal\Pages\Concerns\ListsSpecialVictims;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class Rescuers extends Page implements HasTable
{
    use ListsSpecialVictims;

    protected string $view = 'filament.portal.pages.special-victims';

    protected static string|UnitEnum|null $navigationGroup = 'حالات خاصة';

    protected static ?string $navigationLabel = 'منقذون';

    protected static ?string $title = 'منقذون';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Heart;

    protected static ?int $navigationSort = 12;

    protected ?string $heading = 'منقذون';

    public static function getNavigationLabel(): string
    {
        return 'منقذون';
    }

    public function getTitle(): string|Htmlable
    {
        return 'منقذون';
    }

    protected function victimsQuery(): Builder
    {
        return $this->baseVictimQuery()
            ->where('died_rescuing', true)
            ->orderBy('street_id')
            ->orderBy('id');
    }

    protected function tableHeading(): string
    {
        return 'منقذون';
    }
}
