<?php

namespace App\Filament\Resources\BigFamilies\Pages;

use App\Filament\Resources\BigFamilies\BigFamilyResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBigFamily extends EditRecord
{
    protected static string $resource = BigFamilyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
