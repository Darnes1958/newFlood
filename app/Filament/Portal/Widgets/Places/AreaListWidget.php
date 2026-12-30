<?php

namespace App\Filament\Portal\Widgets\Places;

use App\Models\Area;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\HtmlString;

class AreaListWidget extends TableWidget
{
    protected static bool $isDiscovered = false;

    protected int|string|array $columnSpan = 1;

    protected static ?int $sort = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(Area::query()->withCount('victims'))
            ->extraAttributes(['class' => 'places-amber-table'])
            ->heading(new HtmlString('<div class="places-widget-title">عدد الضحايا حسب المحلة</div>'))
            ->description('انقر على المحلة لعرض شوارعها')
            ->paginated(false)
            ->defaultSort('victims_count', 'desc')
            ->striped()
            ->columns([
                TextColumn::make('name')
                    ->label('المحلة')
                    ->color('primary')
                    ->weight('bold')
                    ->action(function (Area $record): void {
                        $this->dispatch('take_area', areaId: $record->id, areaName: $record->name);
                    }),
                TextColumn::make('victims_count')
                    ->label('العدد')
                    ->color('danger')
                    ->weight('bold')
                    ->alignEnd()
                    ->sortable(),
            ]);
    }
}
