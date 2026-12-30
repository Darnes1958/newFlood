<?php

namespace App\Filament\Portal\Resources\Victims\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VictimInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('البيانات الأساسية')
                    ->columns(2)
                    ->schema([
                        ImageEntry::make('image')
                            ->label('الصورة')
                            ->disk('local')
                            ->columnSpanFull(),
                        TextEntry::make('full_name')->label('الاسم الكامل'),
                        TextEntry::make('gender')->label('الجنس')->badge(),
                        TextEntry::make('birth_year')->label('سنة الميلاد')->placeholder('-'),
                        TextEntry::make('familyShow.name')->label('عائلة العرض'),
                        TextEntry::make('family.name')->label('العائلة'),
                        TextEntry::make('street.name')->label('الشارع')->placeholder('-'),
                        TextEntry::make('occupation.name')->label('المهنة')->placeholder('-'),
                        TextEntry::make('qualification.name')->label('المؤهل')->placeholder('-'),
                    ]),

                Section::make('العلاقات')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('father.full_name')->label('الأب')->placeholder('-'),
                        TextEntry::make('mother.full_name')->label('الأم')->placeholder('-'),
                        TextEntry::make('husband.full_name')->label('الزوج')->placeholder('-'),
                        TextEntry::make('wife.full_name')->label('الزوجة')->placeholder('-'),
                        TextEntry::make('wife2.full_name')->label('الزوجة الثانية')->placeholder('-'),
                        TextEntry::make('grandfather.full_name')->label('الجد')->placeholder('-'),
                        TextEntry::make('grandmother.full_name')->label('الجدة')->placeholder('-'),
                    ]),

                Section::make('حالات')
                    ->columns(3)
                    ->schema([
                        IconEntry::make('is_guest')->label('زائر/ضيف')->boolean(),
                        IconEntry::make('died_at_work')->label('توفي أثناء العمل')->boolean(),
                        IconEntry::make('died_rescuing')->label('توفي أثناء الإنقاذ')->boolean(),
                        TextEntry::make('notes')->label('ملاحظات')->placeholder('-')->columnSpanFull(),
                    ]),
            ]);
    }
}
