<?php

namespace App\Filament\Portal\Pages;

use App\Filament\Portal\Widgets\Jobs\JobListWidget;
use App\Filament\Portal\Widgets\Jobs\JobTypeListWidget;
use App\Filament\Portal\Widgets\Jobs\JobVictimListWidget;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use UnitEnum;

class Jobs extends Page
{
    protected string $view = 'filament.portal.pages.jobs';

    protected static string|UnitEnum|null $navigationGroup = 'وظائف ومواهب';

    protected static ?string $navigationLabel = 'وظائف ومهن';

    protected static ?string $title = 'وظائف ومهن';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::AcademicCap;

    protected static ?int $navigationSort = 2;

    protected ?string $heading = 'وظائف ومهن';

    public static function getNavigationLabel(): string
    {
        return 'وظائف ومهن';
    }

    public function getTitle(): string|Htmlable
    {
        return 'وظائف ومهن';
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
            JobTypeListWidget::class,
            JobListWidget::class,
            JobVictimListWidget::class,
        ];
    }
}
