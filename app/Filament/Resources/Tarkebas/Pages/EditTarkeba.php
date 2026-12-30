<?php

namespace App\Filament\Resources\Tarkebas\Pages;

use App\Filament\Resources\Tarkebas\TarkebaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTarkeba extends EditRecord
{
    protected static string $resource = TarkebaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
