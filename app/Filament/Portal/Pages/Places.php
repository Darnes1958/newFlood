<?php

namespace App\Filament\Portal\Pages;

use App\Filament\Portal\Widgets\Places\AreaListWidget;
use App\Filament\Portal\Widgets\Places\RoadListWidget;
use App\Filament\Portal\Widgets\Places\StreetListWidget;
use Filament\Forms\Components\Radio;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use UnitEnum;

class Places extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.portal.pages.places';

    protected static string|UnitEnum|null $navigationGroup = 'الاطلاع';

    protected static ?string $navigationLabel = 'العناوين';

    protected static ?string $title = 'العناوين';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::BuildingOffice2;

    protected static ?int $navigationSort = 4;

    protected static bool $shouldRegisterNavigation = true;

    protected ?string $heading = 'العناوين';

    public string $show = 'area';

    public function mount(): void
    {
        $this->form->fill([
            'show' => $this->show,
        ]);
    }

    public static function getNavigationLabel(): string
    {
        return 'العناوين';
    }

    public function getTitle(): string|Htmlable
    {
        return 'العناوين';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Radio::make('show')
                    ->hiddenLabel()
                    ->inline()
                    ->live()
                    ->options([
                        'area' => 'بالمحلات',
                        'road' => 'بالشوارع الرئيسية',
                    ])
                    ->afterStateUpdated(function (?string $state): void {
                        $this->show = $state ?: 'area';
                        $this->dispatch('clear_place_selection');
                    }),
            ]);
    }

    public function getFooterWidgetsColumns(): int|array
    {
        return [
            'default' => 1,
            'lg' => 3,
        ];
    }

    protected function getFooterWidgets(): array
    {
        if ($this->show === 'road') {
            return [
                RoadListWidget::class,
                StreetListWidget::class,
            ];
        }

        return [
            AreaListWidget::class,
            StreetListWidget::class,
        ];
    }
}
