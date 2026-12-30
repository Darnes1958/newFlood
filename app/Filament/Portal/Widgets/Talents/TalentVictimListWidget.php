<?php

namespace App\Filament\Portal\Widgets\Talents;

use App\Models\Victim;
use Filament\Actions\Action;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\On;

class TalentVictimListWidget extends TableWidget
{
    protected static bool $isDiscovered = false;

    protected int|string|array $columnSpan = [
        'default' => 1,
        'md' => 2,
        'lg' => 4,
    ];

    protected static ?int $sort = 3;

    public ?int $talentType = null;

    public ?int $talentId = null;

    public ?string $selectionLabel = null;

    #[On('take_talent_type')]
    public function takeTalentType(?int $talentType, ?string $talentTypeLabel = null): void
    {
        $this->talentType = $talentType;
        $this->talentId = null;
        $this->selectionLabel = $talentTypeLabel;
        $this->resetTable();
    }

    #[On('take_talent_id')]
    public function takeTalentId(?int $talentId, ?string $talentName = null): void
    {
        $this->talentId = $talentId;
        $this->selectionLabel = $talentName;
        $this->resetTable();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->victimsQuery())
            ->extraAttributes(['class' => 'talents-amber-table'])
            ->heading(fn (): HtmlString => new HtmlString(
                '<div class="talents-widget-title">'.e($this->headingText()).'</div>'
            ))
            ->emptyStateHeading('اختر تصنيفاً أو موهبة')
            ->emptyStateDescription('ستظهر هنا أسماء الضحايا وصورهم')
            ->emptyStateIcon('heroicon-o-user-group')
            ->searchPlaceholder('بحث بالاسم')
            ->searchDebounce('400ms')
            ->paginated([5, 10, 20, 50])
            ->defaultPaginationPageOption(5)
            ->striped()
            ->columns([
                TextColumn::make('full_name')
                    ->label('')
                    ->searchable(['full_name', 'name1', 'name2', 'name3', 'name4', 'other_name'])
                    ->wrap()
                    ->weight('medium')
                    ->formatStateUsing(fn (Victim $record): string => $record->displayFullName()),

                ImageColumn::make('images')
                    ->label('')
                    ->disk('local')
                    ->circular()
                    ->stacked()
                    ->limit(1)
                    ->imageSize(72)
                    ->alignCenter()
                    ->extraImgAttributes(['class' => 'cursor-pointer'])
                    ->state(function (Victim $record): array {
                        return collect($record->images ?? [])
                            ->when(filled($record->image), fn ($c) => $c->prepend($record->image))
                            ->filter()
                            ->unique()
                            ->values()
                            ->all();
                    })
                    ->action(
                        Action::make('viewImages')
                            ->modalHeading(fn (Victim $record): string => $record->displayFullName())
                            ->modalWidth(Width::FourExtraLarge)
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel('إغلاق')
                            ->modalContent(fn (Victim $record): View => view(
                                'filament.portal.pages.assist.image-gallery',
                                ['record' => $record],
                            ))
                    ),
            ]);
    }

    protected function headingText(): string
    {
        if (filled($this->selectionLabel)) {
            return $this->selectionLabel;
        }

        return 'الضحايا';
    }

    protected function victimsQuery(): Builder
    {
        return Victim::query()
            ->when(
                $this->talentId,
                fn (Builder $q) => $q->whereHas(
                    'talents',
                    fn (Builder $talentQuery) => $talentQuery->where('talents.id', $this->talentId),
                ),
            )
            ->when(
                $this->talentType && ! $this->talentId,
                fn (Builder $q) => $q->whereHas(
                    'talents',
                    fn (Builder $talentQuery) => $talentQuery->where('talent_type', $this->talentType),
                ),
            )
            ->when(
                ! $this->talentType && ! $this->talentId,
                fn (Builder $q) => $q->whereRaw('1 = 0'),
            )
            ->orderBy('full_name');
    }
}
