<?php

namespace App\Filament\Portal\Widgets\Jobs;

use App\Enums\JobType;
use App\Models\Occupation;
use App\Models\Victim;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

class JobTypeListWidget extends TableWidget
{
    protected static bool $isDiscovered = false;

    protected int|string|array $columnSpan = [
        'default' => 1,
        'md' => 1,
        'lg' => 2,
    ];

    protected static ?int $sort = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query($this->typeQuery())
            ->extraAttributes(['class' => 'jobs-amber-table'])
            ->heading(new HtmlString('<div class="jobs-widget-title">التصنيفات</div>'))
            ->description('انقر على تصنيف لعرض الوظائف')
            ->paginated(false)
            ->defaultSort('job_type')
            ->striped()
            ->columns([
                TextColumn::make('job_type')
                    ->label('')
                    ->badge()
                    ->action(function (Occupation $record): void {
                        $type = $record->job_type;
                        if (! $type instanceof JobType) {
                            return;
                        }

                        $this->dispatch(
                            'take_job_type',
                            jobType: $type->value,
                            jobTypeLabel: $type->label(),
                        );
                    }),

                TextColumn::make('victims_total')
                    ->label('')
                    ->color('warning')
                    ->weight('bold')
                    ->alignCenter()
                    ->state(function (Occupation $record): int {
                        $type = $record->job_type;
                        if (! $type instanceof JobType) {
                            return 0;
                        }

                        return Victim::query()
                            ->whereHas('occupation', fn (Builder $q) => $q->where('job_type', $type))
                            ->count();
                    }),

                ImageColumn::make('type_image')
                    ->label('')
                    ->disk('local')
                    ->imageSize(36)
                    ->alignCenter()
                    ->state(function (Occupation $record): ?string {
                        $type = $record->job_type;
                        if (! $type instanceof JobType) {
                            return null;
                        }

                        return Occupation::query()
                            ->where('job_type', $type)
                            ->whereNotNull('image')
                            ->orderBy('id')
                            ->value('image');
                    }),
            ]);
    }

    protected function typeQuery(): Builder
    {
        $ids = collect(JobType::cases())
            ->map(fn (JobType $type) => Occupation::query()
                ->where('job_type', $type)
                ->orderBy('id')
                ->value('id'))
            ->filter()
            ->values()
            ->all();

        return Occupation::query()
            ->whereIn('id', $ids)
            ->orderBy('job_type');
    }
}
