<?php

namespace App\Filament\Portal\Widgets\Talents;

use App\Enums\TalentType;
use App\Models\Talent;
use App\Models\Victim;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

class TalentTypeListWidget extends TableWidget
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
            ->extraAttributes(['class' => 'talents-amber-table'])
            ->heading(new HtmlString('<div class="talents-widget-title">التصنيفات</div>'))
            ->description('انقر على تصنيف لعرض تفاصيله')
            ->paginated(false)
            ->defaultSort('talent_type')
            ->striped()
            ->columns([
                TextColumn::make('talent_type')
                    ->label('')
                    ->badge()
                    ->action(function (Talent $record): void {
                        $type = $record->talent_type;
                        if (! $type instanceof TalentType) {
                            return;
                        }

                        $this->dispatch(
                            'take_talent_type',
                            talentType: $type->value,
                            talentTypeLabel: $type->label(),
                        );
                    }),

                TextColumn::make('victims_total')
                    ->label('')
                    ->color('warning')
                    ->weight('bold')
                    ->alignCenter()
                    ->state(function (Talent $record): int {
                        $type = $record->talent_type;
                        if (! $type instanceof TalentType) {
                            return 0;
                        }

                        return Victim::query()
                            ->whereHas('talents', fn (Builder $q) => $q->where('talent_type', $type))
                            ->count();
                    }),

                ImageColumn::make('type_image')
                    ->label('')
                    ->disk('local')
                    ->imageSize(36)
                    ->alignCenter()
                    ->state(function (Talent $record): ?string {
                        $type = $record->talent_type;
                        if (! $type instanceof TalentType) {
                            return null;
                        }

                        return Talent::query()
                            ->where('talent_type', $type)
                            ->whereNotNull('image')
                            ->orderBy('id')
                            ->value('image');
                    }),
            ]);
    }

    protected function typeQuery(): Builder
    {
        $ids = collect(TalentType::cases())
            ->map(fn (TalentType $type) => Talent::query()
                ->where('talent_type', $type)
                ->orderBy('id')
                ->value('id'))
            ->filter()
            ->values()
            ->all();

        return Talent::query()
            ->whereIn('id', $ids)
            ->orderBy('talent_type');
    }
}
