<?php

namespace App\Filament\Portal\Pages;

use App\Models\Country;
use Filament\Pages\Page;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use UnitEnum;

class CountryPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.portal.pages.countries';

    protected static string|UnitEnum|null $navigationGroup = 'الاطلاع';

    protected static ?string $navigationLabel = 'الدول';

    protected static ?string $title = 'الدول';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    protected static ?int $navigationSort = 3;

    protected static bool $shouldRegisterNavigation = true;

    protected ?string $heading = 'الدول والجنسيات';

    public static function getNavigationLabel(): string
    {
        return 'الدول';
    }

    public function getTitle(): string|Htmlable
    {
        return 'الدول';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Country::query()
                    ->whereNotNull('name')
                    ->where('name', '!=', '')
                    ->withCount('victims')
            )
            ->extraAttributes(['class' => 'countries-grid'])
            ->paginated(false)
            ->defaultSort('victims_count', 'desc')
            ->contentGrid([
                'default' => 2,
                'sm' => 3,
                'md' => 4,
                'lg' => 5,
                'xl' => 6,
                '2xl' => 7,
            ])
            ->columns([
                Stack::make([
                    TextColumn::make('card')
                        ->label('')
                        ->alignment(Alignment::Center)
                        ->state(fn (Country $record): int => (int) $record->victims_count)
                        ->formatStateUsing(fn ($state, Country $record): View => view(
                            'filament.portal.pages.assist.country-card',
                            ['record' => $record],
                        )),
                ]),
            ]);
    }
}
