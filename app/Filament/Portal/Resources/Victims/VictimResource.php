<?php

namespace App\Filament\Portal\Resources\Victims;

use App\Filament\Portal\Resources\Victims\Pages\ListVictims;
use App\Filament\Portal\Resources\Victims\Pages\ViewVictim;
use App\Filament\Portal\Resources\Victims\Schemas\VictimInfolist;
use App\Filament\Portal\Resources\Victims\Tables\VictimsTable;
use App\Models\Victim;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VictimResource extends Resource
{
    protected static ?string $model = Victim::class;

    protected static ?string $recordTitleAttribute = 'full_name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEye;

    protected static string|UnitEnum|null $navigationGroup = 'الاطلاع';

    protected static ?string $navigationLabel = 'الضحايا';

    protected static ?string $modelLabel = 'ضحية';

    protected static ?string $pluralModelLabel = 'الضحايا';

    protected static ?int $navigationSort = 1;

    protected static bool $shouldRegisterNavigation = false;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return VictimInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VictimsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVictims::route('/'),
            'view' => ViewVictim::route('/{record}'),
        ];
    }
}
