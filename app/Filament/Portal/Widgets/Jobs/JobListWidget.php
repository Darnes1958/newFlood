<?php

namespace App\Filament\Portal\Widgets\Jobs;

use App\Models\Occupation;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\On;

class JobListWidget extends TableWidget
{
    protected static bool $isDiscovered = false;

    protected int|string|array $columnSpan = [
        'default' => 1,
        'md' => 1,
        'lg' => 2,
    ];

    protected static ?int $sort = 2;

    public ?int $jobType = null;

    public ?string $jobTypeLabel = null;

    #[On('take_job_type')]
    public function takeJobType(?int $jobType, ?string $jobTypeLabel = null): void
    {
        $this->jobType = $jobType;
        $this->jobTypeLabel = $jobTypeLabel;
        $this->resetTable();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->jobQuery())
            ->extraAttributes(['class' => 'jobs-amber-table'])
            ->heading(fn (): HtmlString => new HtmlString(
                '<div class="jobs-widget-title">'.e($this->headingText()).'</div>'
            ))
            ->emptyStateHeading('اختر تصنيفاً من اليمين')
            ->emptyStateDescription('ستظهر هنا الوظائف والمهن التابعة للتصنيف')
            ->emptyStateIcon('heroicon-o-arrow-long-right')
            ->paginated([5, 8, 15, 20, 50])
            ->defaultPaginationPageOption(8)
            ->defaultSort('victims_count', 'desc')
            ->striped()
            ->columns([
                TextColumn::make('name')
                    ->label('')
                    ->color(fn (Occupation $record): string => $record->job_type?->color() ?? 'gray')
                    ->weight('bold')
                    ->wrap()
                    ->action(function (Occupation $record): void {
                        $this->dispatch(
                            'take_job_id',
                            jobId: $record->id,
                            jobName: $record->name,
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
        if ($this->jobType && filled($this->jobTypeLabel)) {
            return $this->jobTypeLabel;
        }

        return 'الوظائف والمهن';
    }

    protected function jobQuery(): Builder
    {
        return Occupation::query()
            ->withCount('victims')
            ->when(
                $this->jobType,
                fn (Builder $q) => $q
                    ->where('job_type', $this->jobType)
                    ->whereHas('victims'),
                fn (Builder $q) => $q->whereRaw('1 = 0'),
            );
    }
}
