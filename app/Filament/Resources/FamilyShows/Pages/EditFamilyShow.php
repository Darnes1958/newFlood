<?php

namespace App\Filament\Resources\FamilyShows\Pages;

use App\Filament\Resources\FamilyShows\FamilyShowResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFamilyShow extends EditRecord
{
    protected static string $resource = FamilyShowResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
