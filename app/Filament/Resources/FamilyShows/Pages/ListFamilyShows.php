<?php

namespace App\Filament\Resources\FamilyShows\Pages;

use App\Filament\Resources\FamilyShows\FamilyShowResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFamilyShows extends ListRecords
{
    protected static string $resource = FamilyShowResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
