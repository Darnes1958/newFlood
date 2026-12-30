<?php

namespace App\Filament\Portal\Widgets\Places;

use App\Models\Street;
use Filament\Actions\Action;
use Filament\Infolists\Components\ImageEntry;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\On;

class StreetListWidget extends TableWidget
{
    protected static bool $isDiscovered = false;

    protected int|string|array $columnSpan = 2;

    protected static ?int $sort = 2;

    public ?int $areaId = null;

    public ?int $roadId = null;

    public ?string $selectionName = null;

    #[On('take_area')]
    public function takeArea(?int $areaId, ?string $areaName = null): void
    {
        $this->areaId = $areaId;
        $this->roadId = null;
        $this->selectionName = $areaName;
        $this->resetTable();
    }

    #[On('take_road')]
    public function takeRoad(?int $roadId, ?string $areaName = null): void
    {
        $this->roadId = $roadId;
        $this->areaId = null;
        $this->selectionName = $areaName;
        $this->resetTable();
    }

    #[On('clear_place_selection')]
    public function clearSelection(): void
    {
        $this->areaId = null;
        $this->roadId = null;
        $this->selectionName = null;
        $this->resetTable();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getStreetQuery())
            ->extraAttributes(['class' => 'places-amber-table'])
            ->heading(fn (): HtmlString => new HtmlString(
                '<div class="places-widget-title">'.$this->headingText().'</div>'
            ))
            ->description(fn (): ?string => ($this->areaId || $this->roadId)
                ? 'انقر على الصورة لعرضها بحجم أكبر'
                : null)
            ->emptyStateHeading('اختر محلة أو شارعاً رئيسياً من القائمة')
            ->emptyStateDescription('ستظهر هنا الشوارع الفرعية وعدد الضحايا والصور')
            ->emptyStateIcon('heroicon-o-map-pin')
            ->paginated([10, 16, 25, 50])
            ->defaultPaginationPageOption(16)
            ->defaultSort('victims_count', 'desc')
            ->striped()
            ->columns([
                TextColumn::make('name')
                    ->label('الشارع')
                    ->color('primary')
                    ->searchable()
                    ->wrap(),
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
                    ->limit(4)
                    ->imageSize(40)
                    ->extraImgAttributes(['class' => 'cursor-pointer'])
                    ->action(
                        Action::make('viewStreetImages')
                            ->modalHeading(fn (Street $record): string => $record->name)
                            ->modalWidth(Width::FourExtraLarge)
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel('إغلاق')
                            ->visible(fn (Street $record): bool => filled($record->image))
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

    protected function headingText(): string
    {
        if ($this->areaId && filled($this->selectionName)) {
            return 'الشوارع الفرعية بمحلة: '.$this->selectionName;
        }

        if ($this->roadId && filled($this->selectionName)) {
            return 'الشوارع الفرعية لـ: '.$this->selectionName;
        }

        return 'الشوارع الفرعية';
    }

    protected function getStreetQuery(): Builder
    {
        return Street::query()
            ->withCount('victims')
            ->when($this->areaId, fn (Builder $q) => $q->where('area_id', $this->areaId))
            ->when($this->roadId, fn (Builder $q) => $q->where('road_id', $this->roadId))
            ->when(! $this->areaId && ! $this->roadId, fn (Builder $q) => $q->whereRaw('1 = 0'));
    }
}
