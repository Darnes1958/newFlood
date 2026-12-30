<?php

namespace App\Filament\Resources\Streets\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StreetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('اسم الشارع')
                    ->required(),
                Select::make('area_id')
                    ->label('المحلة')
                    ->relationship('area', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('road_id')
                    ->label('الشارع الكبير')
                    ->relationship('road', 'name')
                    ->searchable()
                    ->preload(),
                Toggle::make('building')
                    ->label('مبنى'),
            ]);
    }
}
