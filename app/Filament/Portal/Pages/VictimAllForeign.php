<?php

namespace App\Filament\Portal\Pages;

use App\Models\FamilyShow;
use App\Models\Street;
use App\Models\Victim;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class VictimAllForeign extends Page implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected string $view = 'filament.portal.pages.victim-all';

    protected static string|UnitEnum|null $navigationGroup = 'الاطلاع';

    protected static ?string $navigationLabel = 'استفسار وبحث (أجانب)';

    protected static ?string $title = 'استفسار وبحث (أجانب)';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::GlobeAlt;

    protected static ?int $navigationSort = 1;

    protected ?string $heading = '';

    public ?int $family_show_id = null;

    public ?int $street_id = null;

    public function getTitle(): string|Htmlable
    {
        return 'استفسار وبحث (أجانب)';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('family_show_id')
                    ->hiddenLabel()
                    ->prefix('العائلة')
                    ->options(
                        FamilyShow::query()
                            ->where('country_id', '!=', 1)
                            ->orderBy('name')
                            ->pluck('name', 'id')
                    )
                    ->preload()
                    ->live()
                    ->searchable()
                    ->columnSpan(2)
                    ->afterStateUpdated(function ($state) {
                        $this->family_show_id = $state ? (int) $state : null;
                        $this->resetTable();
                    }),

                Select::make('street_id')
                    ->hiddenLabel()
                    ->prefix('العنوان')
                    ->options(Street::query()->orderBy('name')->pluck('name', 'id'))
                    ->preload()
                    ->live()
                    ->searchable()
                    ->columnSpan(2)
                    ->afterStateUpdated(function ($state) {
                        $this->street_id = $state ? (int) $state : null;
                        $this->resetTable();
                    }),
            ])
            ->columns(8);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->extraAttributes(['class' => 'table_head_amber'])
            ->paginationPageOptions([5, 10, 25, 50, 100])
            ->searchPlaceholder('بحث بالاسم أو العنوان أو العائلة')
            ->searchDebounce('750ms')
            ->striped()
            ->columns([
                TextColumn::make('full_name')
                    ->label('الاسم')
                    ->sortable()
                    ->searchable(['full_name', 'name1', 'name2', 'name3', 'name4', 'other_name'])
                    ->wrap()
                    ->extraHeaderAttributes(['class' => 'col-victim-name'])
                    ->extraCellAttributes(['class' => 'col-victim-name'])
                    ->formatStateUsing(fn (Victim $record): View => view(
                        'filament.portal.pages.assist.full-data',
                        ['record' => $record],
                    )),

                TextColumn::make('birth_year')
                    ->label('سنة الميلاد')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable()
                    ->extraHeaderAttributes(['class' => 'col-narrow'])
                    ->extraCellAttributes(['class' => 'col-narrow']),

                TextColumn::make('familyShow.name')
                    ->label('العائلة')
                    ->sortable()
                    ->searchable()
                    ->toggleable()
                    ->hidden(fn (): bool => $this->family_show_id !== null)
                    ->extraHeaderAttributes(['class' => 'col-medium'])
                    ->extraCellAttributes(['class' => 'col-medium']),

                TextColumn::make('familyShow.country.name')
                    ->label('الدولة')
                    ->sortable()
                    ->searchable()
                    ->toggleable()
                    ->extraHeaderAttributes(['class' => 'col-narrow'])
                    ->extraCellAttributes(['class' => 'col-narrow']),

                TextColumn::make('street.name')
                    ->label('العنوان')
                    ->sortable()
                    ->searchable()
                    ->toggleable()
                    ->wrap()
                    ->extraHeaderAttributes(['class' => 'col-address'])
                    ->extraCellAttributes(['class' => 'col-address']),

                TextColumn::make('occupation_cell')
                    ->label('المهنة')
                    ->alignCenter()
                    ->state(fn (Victim $record) => $record->occupation_id)
                    ->formatStateUsing(fn ($state, Victim $record): View => view(
                        'filament.portal.pages.assist.job-data',
                        ['record' => $record],
                    ))
                    ->toggleable()
                    ->extraHeaderAttributes(['class' => 'col-job'])
                    ->extraCellAttributes(['class' => 'col-job']),

                TextColumn::make('talents_cell')
                    ->label('المواهب')
                    ->alignCenter()
                    ->state(fn (Victim $record) => $record->talents->pluck('name')->filter()->implode('، '))
                    ->description(fn (Victim $record): ?View => $record->talents->isNotEmpty()
                        ? view('filament.portal.pages.assist.talent-data', ['record' => $record])
                        : null)
                    ->toggleable()
                    ->extraHeaderAttributes(['class' => 'col-talents'])
                    ->extraCellAttributes(['class' => 'col-talents']),

                ImageColumn::make('images')
                    ->label(' ')
                    ->disk('local')
                    ->circular()
                    ->stacked()
                    ->limit(3)
                    ->imageSize(80)
                    ->alignCenter()
                    ->toggleable()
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
            ])
            ->recordActions([
                Action::make('viewCard')
                    ->label('عرض')
                    ->color('warning')
                    ->modalHeading('')
                    ->modalWidth(Width::SevenExtraLarge)
                    ->icon('heroicon-s-eye')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('رجوع')
                    ->slideOver()
                    ->schema([
                        Section::make()
                            ->schema([
                                Section::make()
                                    ->schema([
                                        TextEntry::make('full_name')
                                            ->state(fn (Victim $record) => $record->displayFullName())
                                            ->color(fn (Victim $record) => $record->isMale() ? 'primary' : 'fuchsia')
                                            ->columnSpan(3)
                                            ->weight(FontWeight::ExtraBold)
                                            ->size(TextSize::Large)
                                            ->label(''),

                                        TextEntry::make('birth_year')
                                            ->visible(fn (Victim $record) => filled($record->birth_year))
                                            ->inlineLabel()
                                            ->color('rose')
                                            ->label('السنة'),

                                        TextEntry::make('father.full_name')
                                            ->visible(fn (Victim $record) => filled($record->father_id))
                                            ->state(fn (Victim $record) => $record->father?->displayFullName())
                                            ->color('info')
                                            ->label('الأب')
                                            ->size(TextSize::Large)
                                            ->columnSpanFull(),

                                        TextEntry::make('mother.full_name')
                                            ->visible(fn (Victim $record) => filled($record->mother_id))
                                            ->state(fn (Victim $record) => $record->mother?->displayFullName())
                                            ->color('fuchsia')
                                            ->label('الأم')
                                            ->size(TextSize::Large)
                                            ->columnSpanFull(),

                                        TextEntry::make('wife.full_name')
                                            ->visible(fn (Victim $record) => filled($record->wife_id))
                                            ->state(fn (Victim $record) => $record->wife?->displayFullName())
                                            ->color('fuchsia')
                                            ->label('الزوجة')
                                            ->size(TextSize::Large)
                                            ->columnSpanFull(),

                                        TextEntry::make('wife2.full_name')
                                            ->visible(fn (Victim $record) => filled($record->wife2_id))
                                            ->state(fn (Victim $record) => $record->wife2?->displayFullName())
                                            ->color('fuchsia')
                                            ->label('الزوجة الثانية')
                                            ->size(TextSize::Large)
                                            ->columnSpanFull(),

                                        TextEntry::make('husband.full_name')
                                            ->visible(fn (Victim $record) => filled($record->husband_id))
                                            ->state(fn (Victim $record) => $record->husband?->displayFullName())
                                            ->label('الزوج')
                                            ->badge()
                                            ->columnSpanFull(),

                                        TextEntry::make('his_sons')
                                            ->state(fn (Victim $record) => $record->hisSons
                                                ->map(fn (Victim $son) => $son->displayName1())
                                                ->filter()
                                                ->implode(' ، '))
                                            ->visible(fn (Victim $record) => $record->is_father && $record->hisSons->isNotEmpty())
                                            ->badge()
                                            ->label('أبناؤه')
                                            ->color('success')
                                            ->columnSpanFull(),

                                        TextEntry::make('her_sons')
                                            ->state(fn (Victim $record) => $record->herSons
                                                ->map(fn (Victim $son) => $son->displayName1())
                                                ->filter()
                                                ->implode(' ، '))
                                            ->visible(fn (Victim $record) => $record->is_mother && $record->herSons->isNotEmpty())
                                            ->badge()
                                            ->label('أبناؤها')
                                            ->color('info')
                                            ->columnSpanFull(),

                                        TextEntry::make('familyShow.name')
                                            ->color('info')
                                            ->label('العائلة'),

                                        TextEntry::make('familyShow.country.name')
                                            ->color('info')
                                            ->label('الدولة')
                                            ->placeholder('-'),

                                        TextEntry::make('family.tribe.name')
                                            ->color('info')
                                            ->label('القبيلة')
                                            ->placeholder('-'),

                                        TextEntry::make('street.name')
                                            ->color('info')
                                            ->label('العنوان')
                                            ->placeholder('-'),

                                        TextEntry::make('street.area.name')
                                            ->color('info')
                                            ->label('المحلة')
                                            ->placeholder('-'),

                                        TextEntry::make('occupation.name')
                                            ->visible(fn (Victim $record) => filled($record->occupation_id))
                                            ->color('info')
                                            ->label('الوظيفة'),

                                        TextEntry::make('talents_list')
                                            ->state(fn (Victim $record) => $record->talents
                                                ->pluck('name')
                                                ->filter()
                                                ->implode(' ، '))
                                            ->visible(fn (Victim $record) => $record->talents->isNotEmpty())
                                            ->badge()
                                            ->color('info')
                                            ->label('المواهب')
                                            ->columnSpanFull(),

                                        TextEntry::make('notes')
                                            ->state(fn (Victim $record) => $record->displayNotes())
                                            ->visible(fn (Victim $record) => filled($record->displayNotes()))
                                            ->columnSpanFull()
                                            ->label('ملاحظات'),
                                    ])
                                    ->columns(4)
                                    ->columnSpan(2),

                                ImageEntry::make('images')
                                    ->disk('local')
                                    ->stacked()
                                    ->hiddenLabel()
                                    ->height(500)
                                    ->columnSpan(2),
                            ])
                            ->columns(4),
                    ]),
            ]);
    }

    protected function getTableQuery(): Builder
    {
        return Victim::query()
            ->whereHas('familyShow', fn (Builder $q) => $q->where('country_id', '!=', 1))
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
            ])
            ->when($this->family_show_id, fn (Builder $q) => $q->where('family_show_id', $this->family_show_id))
            ->when($this->street_id, fn (Builder $q) => $q->where('street_id', $this->street_id))
            ->orderBy('family_show_id')
            ->orderBy('family_id')
            ->orderBy('id');
    }
}
