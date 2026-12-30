<?php

namespace App\Filament\Resources\Tarkebas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TarkebaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('اسم التركيبة')
                    ->required(),
            ]);
    }
}
