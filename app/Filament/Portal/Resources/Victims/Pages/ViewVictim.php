<?php

namespace App\Filament\Portal\Resources\Victims\Pages;

use App\Filament\Portal\Resources\Victims\VictimResource;
use Filament\Resources\Pages\ViewRecord;

class ViewVictim extends ViewRecord
{
    protected static string $resource = VictimResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
