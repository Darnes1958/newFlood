<?php

namespace App\Filament\Portal\Widgets\Talents;

use App\Models\Talent;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\On;

class TalentListWidget extends TableWidget
{
    protected static bool $isDiscovered = false;

    protected int|string|array $columnSpan = [
        'default' => 1,
        'md' => 1,
        'lg' => 2,
    ];

    protected static ?int $sort = 2;

    public ?int $talentType = null;

    public ?string $talentTypeLabel = null;

    #[On('take_talent_type')]
    public function takeTalentType(?int $talentType, ?string $talentTypeLabel = null): void
    {
        $this->talentType = $talentType;
        $this->talentTypeLabel = $talentTypeLabel;
        $this->resetTable();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->talentQuery())
            ->extraAttributes(['class' => 'talents-amber-table'])
            ->heading(fn (): HtmlString => new HtmlString(
                '<div class="talents-widget-title">'.e($this->headingText()).'</div>'
            ))
            ->emptyStateHeading('اختر تصنيفاً من اليمين')
            ->emptyStateDescription('ستظهر هنا المواهب والأنشطة التابعة للتصنيف')
            ->emptyStateIcon('heroicon-o-arrow-long-right')
            ->paginated(false)
            ->defaultSort('victims_count', 'desc')
            ->striped()
            ->columns([
                TextColumn::make('name')
                    ->label('')
                    ->color(fn (Talent $record): string => $record->talent_type?->color() ?? 'gray')
                    ->weight('bold')
                    ->wrap()
                    ->action(function (Talent $record): void {
                        $this->dispatch(
                            'take_talent_id',
                            talentId: $record->id,
                            talentName: $record->name,
                        );
                    }),

                ImageColumn::make('image')
                    ->label('')
                    ->disk('local')
                    ->imageSize(40)
                    ->alignCenter(),

                TextColumn::make('victims_count')
                    ->label('')
                    ->color('danger')
                    ->weight('bold')
                    ->alignCenter()
                    ->sortable(),
            ]);
    }

    protected function headingText(): string
    {
        if ($this->talentType && filled($this->talentTypeLabel)) {
            return $this->talentTypeLabel;
        }

        return 'المواهب والأنشطة';
    }

    protected function talentQuery(): Builder
    {
        return Talent::query()
            ->withCount('victims')
            ->when(
                $this->talentType,
                fn (Builder $q) => $q
                    ->where('talent_type', $this->talentType)
                    ->whereHas('victims'),
                fn (Builder $q) => $q->whereRaw('1 = 0'),
            );
    }
}
