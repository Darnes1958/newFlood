<?php

namespace App\Filament\Portal\Pages\Concerns;

use App\Models\Victim;
use Filament\Actions\Action;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

trait ListsSpecialVictims
{
    use InteractsWithTable;

    abstract protected function victimsQuery(): Builder;

    abstract protected function tableHeading(): string;

    public function table(Table $table): Table
    {
        $count = (clone $this->victimsQuery())->count();

        return $table
            ->query($this->victimsQuery())
            ->heading($this->tableHeading().' ('.$count.')')
            ->extraAttributes(['class' => 'table_head_amber'])
            ->paginationPageOptions([10, 25, 50])
            ->defaultPaginationPageOption(10)
            ->searchPlaceholder('بحث بالاسم أو الملاحظات أو العنوان')
            ->searchDebounce('500ms')
            ->striped()
            ->defaultSort('id')
            ->columns([
                TextColumn::make('full_name')
                    ->label('الاسم')
                    ->sortable()
                    ->searchable(['full_name', 'name1', 'name2', 'name3', 'name4', 'other_name', 'notes'])
                    ->wrap()
                    ->formatStateUsing(fn (Victim $record): View => view(
                        'filament.portal.pages.assist.full-data',
                        ['record' => $record],
                    )),

                TextColumn::make('birth_year')
                    ->label('الميلاد')
                    ->sortable()
                    ->alignCenter()
                    ->placeholder('—'),

                TextColumn::make('street.name')
                    ->label('العنوان')
                    ->sortable()
                    ->searchable()
                    ->toggleable()
                    ->wrap()
                    ->placeholder('—'),

                TextColumn::make('notes')
                    ->label('ملاحظات')
                    ->state(fn (Victim $record) => $record->displayNotes())
                    ->wrap()
                    ->color('warning')
                    ->toggleable()
                    ->placeholder('—'),

                ImageColumn::make('images')
                    ->label(' ')
                    ->disk('local')
                    ->circular()
                    ->stacked()
                    ->limit(3)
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

    protected function baseVictimQuery(): Builder
    {
        return Victim::query()
            ->with([
                'familyShow.country',
                'family.tribe',
                'street.area',
                'occupation',
                'talents',
                'father.familyShow',
                'mother.familyShow',
                'husband.familyShow',
                'wife.familyShow',
                'wife2',
                'hisSons.familyShow',
                'herSons.familyShow',
            ]);
    }
}
