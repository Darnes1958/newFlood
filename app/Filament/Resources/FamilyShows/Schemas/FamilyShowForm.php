<?php

namespace App\Filament\Resources\FamilyShows\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FamilyShowForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('الاسم')
                    ->required(),
                Select::make('big_family_id')
                    ->label('العائلة الكبرى')
                    ->relationship('bigFamily', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('country_id')
                    ->label('الجنسية')
                    ->relationship('country', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('nation')
                    ->label('الجنسية نصًا'),
                TextInput::make('who')
                    ->label('جهة التواصل'),
            ]);
    }
}
