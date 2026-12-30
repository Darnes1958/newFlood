<?php

namespace App\Filament\Portal\Widgets\Jobs;

use App\Models\Occupation;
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

class JobVictimListWidget extends TableWidget
{
    protected static bool $isDiscovered = false;

    protected int|string|array $columnSpan = [
        'default' => 1,
        'md' => 2,
        'lg' => 4,
    ];

    protected static ?int $sort = 3;

    public ?int $jobType = null;

    public ?int $jobId = null;

    public ?string $selectionLabel = null;

    #[On('take_job_type')]
    public function takeJobType(?int $jobType, ?string $jobTypeLabel = null): void
    {
        $this->jobType = $jobType;
        $this->jobId = null;
        $this->selectionLabel = $jobTypeLabel;
        $this->resetTable();
    }

    #[On('take_job_id')]
    public function takeJobId(?int $jobId, ?string $jobName = null): void
    {
        $this->jobId = $jobId;
        $this->selectionLabel = $jobName;
        $this->resetTable();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->victimsQuery())
            ->extraAttributes(['class' => 'jobs-amber-table'])
            ->heading(fn (): HtmlString => new HtmlString(
                '<div class="jobs-widget-title">'.e($this->headingText()).'</div>'
            ))
            ->emptyStateHeading('اختر تصنيفاً أو وظيفة')
            ->emptyStateDescription('ستظهر هنا أسماء الضحايا وصورهم')
            ->emptyStateIcon('heroicon-o-user-group')
            ->searchPlaceholder('بحث بالاسم')
            ->searchDebounce('400ms')
            ->paginated([5, 8, 20, 50])
            ->defaultPaginationPageOption(8)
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
                $this->jobId,
                fn (Builder $q) => $q->where('occupation_id', $this->jobId),
            )
            ->when(
                $this->jobType && ! $this->jobId,
                fn (Builder $q) => $q->whereIn(
                    'occupation_id',
                    Occupation::query()
                        ->where('job_type', $this->jobType)
                        ->select('id'),
                ),
            )
            ->when(
                ! $this->jobType && ! $this->jobId,
                fn (Builder $q) => $q->whereRaw('1 = 0'),
            )
            ->orderBy('full_name');
    }
}
