<?php

namespace App\Filament\Resources\BigFamilies\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BigFamilyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('الاسم')
                    ->required(),
                Select::make('tarkeba_id')
                    ->label('التركيبة الاجتماعية')
                    ->relationship('tarkeba', 'name')
                    ->searchable()
                    ->preload(),
            ]);
    }
}
