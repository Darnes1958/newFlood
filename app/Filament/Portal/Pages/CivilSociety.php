<?php

namespace App\Filament\Portal\Pages;

use App\Filament\Portal\Widgets\Talents\TalentListWidget;
use App\Filament\Portal\Widgets\Talents\TalentTypeListWidget;
use App\Filament\Portal\Widgets\Talents\TalentVictimListWidget;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use UnitEnum;

class CivilSociety extends Page
{
    protected string $view = 'filament.portal.pages.civil-society';

    protected static string|UnitEnum|null $navigationGroup = 'وظائف ومواهب';

    protected static ?string $navigationLabel = 'مجتمع مدني ومواهب';

    protected static ?string $title = 'مجتمع مدني ومواهب';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::PaintBrush;

    protected static ?int $navigationSort = 1;

    protected ?string $heading = 'مجتمع مدني ومواهب';

    public static function getNavigationLabel(): string
    {
        return 'مجتمع مدني ومواهب';
    }

    public function getTitle(): string|Htmlable
    {
        return 'مجتمع مدني ومواهب';
    }

    public function getFooterWidgetsColumns(): int|array
    {
        return [
            'default' => 1,
            'md' => 2,
            'lg' => 8,
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            TalentTypeListWidget::class,
            TalentListWidget::class,
            TalentVictimListWidget::class,
        ];
    }
}
