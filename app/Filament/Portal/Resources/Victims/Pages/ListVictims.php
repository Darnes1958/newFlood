<?php

namespace App\Filament\Portal\Resources\Victims\Pages;

use App\Filament\Portal\Resources\Victims\VictimResource;
use Filament\Resources\Pages\ListRecords;

class ListVictims extends ListRecords
{
    protected static string $resource = VictimResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
