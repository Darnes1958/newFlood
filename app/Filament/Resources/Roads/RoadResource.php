<?php

namespace App\Filament\Resources\Roads;

use App\Filament\Resources\Roads\Pages\CreateRoad;
use App\Filament\Resources\Roads\Pages\EditRoad;
use App\Filament\Resources\Roads\Pages\ListRoads;
use App\Filament\Resources\Roads\Schemas\RoadForm;
use App\Filament\Resources\Roads\Tables\RoadsTable;
use App\Models\Road;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RoadResource extends Resource
{
    protected static ?string $model = Road::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowPath;

    protected static string|UnitEnum|null $navigationGroup = 'الموقع';

    protected static ?string $navigationLabel = 'الشوارع الكبيرة';

    protected static ?string $modelLabel = 'شارع كبير';

    protected static ?string $pluralModelLabel = 'الشوارع الكبيرة';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return RoadForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RoadsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRoads::route('/'),
            'create' => CreateRoad::route('/create'),
            'edit' => EditRoad::route('/{record}/edit'),
        ];
    }
}
