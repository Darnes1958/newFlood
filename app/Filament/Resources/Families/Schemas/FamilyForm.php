<?php

namespace App\Filament\Resources\Families\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FamilyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('الاسم')
                    ->required(),
                Select::make('family_show_id')
                    ->label('عائلة العرض')
                    ->relationship('familyShow', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('big_family_id')
                    ->label('العائلة الكبرى')
                    ->relationship('bigFamily', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('tribe_id')
                    ->label('القبيلة')
                    ->relationship('tribe', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('country_id')
                    ->label('الجنسية')
                    ->relationship('country', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('nation')
                    ->label('الجنسية نصًا'),
                Toggle::make('ok')
                    ->label('مراجعة مكتملة'),
            ]);
    }
}
