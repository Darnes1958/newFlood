<?php

namespace App\Filament\Resources\Roads\Schemas;

use App\Enums\EastWest;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RoadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('الاسم')
                    ->required(),
                Select::make('east_west')
                    ->label('الموقع الجغرافي')
                    ->options(collect(EastWest::cases())->mapWithKeys(
                        fn (EastWest $item) => [$item->value => $item->label()]
                    )),
            ]);
    }
}
