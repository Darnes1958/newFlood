<?php

namespace App\Filament\Resources\BigFamilies\Pages;

use App\Filament\Resources\BigFamilies\BigFamilyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBigFamilies extends ListRecords
{
    protected static string $resource = BigFamilyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
