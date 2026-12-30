<?php

namespace App\Filament\Resources\Victims\Schemas;

use App\Enums\Gender;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VictimForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('الاسم')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name1')->label('الاسم الأول')->required(),
                        TextInput::make('name2')->label('اسم الأب')->required(),
                        TextInput::make('name3')->label('اسم الجد'),
                        TextInput::make('name4')->label('اللقب'),
                        TextInput::make('other_name')->label('اسم آخر'),
                        TextInput::make('full_name')->label('الاسم الكامل')->required()->columnSpanFull(),
                    ]),

                Section::make('التصنيف والموقع')
                    ->columns(2)
                    ->schema([
                        Select::make('family_show_id')
                            ->label('عائلة العرض')
                            ->relationship('familyShow', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('family_id')
                            ->label('العائلة')
                            ->relationship('family', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('street_id')
                            ->label('الشارع')
                            ->relationship('street', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('gender')
                            ->label('الجنس')
                            ->options(collect(Gender::cases())->mapWithKeys(
                                fn (Gender $gender) => [$gender->value => $gender->label()]
                            )),
                        TextInput::make('birth_year')
                            ->label('سنة الميلاد')
                            ->numeric()
                            ->minValue(1800)
                            ->maxValue((int) date('Y')),
                    ]),

                Section::make('العلاقات العائلية')
                    ->columns(2)
                    ->schema([
                        Select::make('father_id')
                            ->label('الأب')
                            ->relationship('father', 'full_name')
                            ->searchable()
                            ->preload(),
                        Select::make('mother_id')
                            ->label('الأم')
                            ->relationship('mother', 'full_name')
                            ->searchable()
                            ->preload(),
                        Select::make('husband_id')
                            ->label('الزوج')
                            ->relationship('husband', 'full_name')
                            ->searchable()
                            ->preload(),
                        Select::make('wife_id')
                            ->label('الزوجة')
                            ->relationship('wife', 'full_name')
                            ->searchable()
                            ->preload(),
                        Select::make('wife2_id')
                            ->label('الزوجة الثانية')
                            ->relationship('wife2', 'full_name')
                            ->searchable()
                            ->preload(),
                        Select::make('grandfather_id')
                            ->label('الجد')
                            ->relationship('grandfather', 'full_name')
                            ->searchable()
                            ->preload(),
                        Select::make('grandmother_id')
                            ->label('الجدة')
                            ->relationship('grandmother', 'full_name')
                            ->searchable()
                            ->preload(),
                    ]),

                Section::make('أدوار في الشجرة')
                    ->columns(3)
                    ->schema([
                        Toggle::make('is_father')->label('أب'),
                        Toggle::make('is_mother')->label('أم'),
                        Toggle::make('is_grandfather')->label('جد'),
                        Toggle::make('is_grandmother')->label('جدة'),
                        Toggle::make('is_great_grandfather')->label('جد الأب'),
                    ]),

                Section::make('المهنة والمؤهل والمواهب')
                    ->columns(2)
                    ->schema([
                        Select::make('occupation_id')
                            ->label('المهنة')
                            ->relationship('occupation', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('qualification_id')
                            ->label('المؤهل')
                            ->relationship('qualification', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('talents')
                            ->label('المواهب')
                            ->relationship(
                                name: 'talents',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query->orderBy('talent_type')->orderBy('name'),
                            )
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(function ($record): string {
                                $type = $record->talent_type?->label();
                                $name = trim(($record->pre_name ? $record->pre_name.' ' : '').$record->name);

                                return $type ? "{$name} — {$type}" : $name;
                            })
                            ->columnSpanFull(),
                    ]),

                Section::make('حالات خاصة')
                    ->columns(3)
                    ->schema([
                        Toggle::make('is_guest')->label('زائر / ضيف'),
                        Toggle::make('died_at_work')->label('توفي أثناء العمل'),
                        Toggle::make('died_rescuing')->label('توفي أثناء الإنقاذ'),
                        Textarea::make('notes')->label('ملاحظات')->columnSpanFull(),
                        TextInput::make('details')->label('تفاصيل إضافية')->columnSpanFull(),
                    ]),

                Section::make('الصورة')
                    ->schema([
                        FileUpload::make('image')
                            ->label('صورة الضحية')
                            ->image()
                            ->disk('local')
                            ->directory('victims')
                            ->visibility('private'),
                    ]),
            ]);
    }
}
