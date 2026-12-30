<?php

namespace App\Filament\Portal\Widgets\Places;

use App\Models\Road;
use Filament\Actions\Action;
use Filament\Infolists\Components\ImageEntry;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\HtmlString;

class RoadListWidget extends TableWidget
{
    protected static bool $isDiscovered = false;

    protected int|string|array $columnSpan = 1;

    protected static ?int $sort = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(Road::query()->withCount('victims'))
            ->extraAttributes(['class' => 'places-amber-table'])
            ->heading(new HtmlString('<div class="places-widget-title">عدد الضحايا حسب الشارع الرئيسي</div>'))
            ->description('انقر على الشارع لعرض الشوارع الفرعية')
            ->paginated([8, 16, 25])
            ->defaultPaginationPageOption(8)
            ->defaultSort('victims_count', 'desc')
            ->striped()
            ->columns([
                TextColumn::make('name')
                    ->label('الشارع')
                    ->color('primary')
                    ->weight('bold')
                    ->searchable()
                    ->wrap()
                    ->description(fn (Road $record): ?string => $record->east_west?->label())
                    ->action(function (Road $record): void {
                        $this->dispatch('take_road', roadId: $record->id, areaName: $record->name);
                    }),
                TextColumn::make('victims_count')
                    ->label('العدد')
                    ->color('danger')
                    ->weight('bold')
                    ->alignEnd()
                    ->sortable(),
                ImageColumn::make('image')
                    ->label('')
                    ->disk('local')
                    ->circular()
                    ->stacked()
                    ->limit(2)
                    ->imageSize(36)
                    ->extraImgAttributes(['class' => 'cursor-pointer'])
                    ->action(
                        Action::make('viewRoadImages')
                            ->modalHeading(fn (Road $record): string => $record->name)
                            ->modalWidth(Width::FourExtraLarge)
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel('إغلاق')
                            ->visible(fn (Road $record): bool => filled($record->image))
                            ->schema([
                                ImageEntry::make('image')
                                    ->disk('local')
                                    ->hiddenLabel()
                                    ->stacked()
                                    ->height(420),
                            ])
                    ),
            ]);
    }
}
