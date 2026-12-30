<?php

namespace App\Filament\Resources\Tarkebas\Pages;

use App\Filament\Resources\Tarkebas\TarkebaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTarkebas extends ListRecords
{
    protected static string $resource = TarkebaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
