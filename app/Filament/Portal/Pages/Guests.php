<?php

namespace App\Filament\Portal\Pages;

use App\Filament\Portal\Pages\Concerns\ListsSpecialVictims;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class Guests extends Page implements HasTable
{
    use ListsSpecialVictims;

    protected string $view = 'filament.portal.pages.special-victims';

    protected static string|UnitEnum|null $navigationGroup = 'حالات خاصة';

    protected static ?string $navigationLabel = 'ضيوف';

    protected static ?string $title = 'ضيوف';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::UserPlus;

    protected static ?int $navigationSort = 10;

    protected ?string $heading = 'ضيوف';

    public static function getNavigationLabel(): string
    {
        return 'ضيوف';
    }

    public function getTitle(): string|Htmlable
    {
        return 'ضيوف';
    }

    protected function victimsQuery(): Builder
    {
        return $this->baseVictimQuery()
            ->where('is_guest', true)
            ->orderBy('street_id')
            ->orderBy('id');
    }

    protected function tableHeading(): string
    {
        return 'ضيوف';
    }
}
