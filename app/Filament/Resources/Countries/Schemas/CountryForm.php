<?php

namespace App\Filament\Resources\Countries\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CountryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('الاسم')
                    ->required(),
                TextInput::make('short')
                    ->label('الرمز المختصر')
                    ->maxLength(10),
                FileUpload::make('image')
                    ->label('العلم')
                    ->image()
                    ->disk('local')
                    ->directory('countries-flag')
                    ->visibility('private'),
            ]);
    }
}
