<?php

namespace App\Filament\Resources\Tribes;

use App\Filament\Resources\Tribes\Pages\CreateTribe;
use App\Filament\Resources\Tribes\Pages\EditTribe;
use App\Filament\Resources\Tribes\Pages\ListTribes;
use App\Filament\Resources\Tribes\Schemas\TribeForm;
use App\Filament\Resources\Tribes\Tables\TribesTable;
use App\Models\Tribe;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TribeResource extends Resource
{
    protected static ?string $model = Tribe::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    protected static string|UnitEnum|null $navigationGroup = 'التصنيف العائلي';

    protected static ?string $navigationLabel = 'القبائل';

    protected static ?string $modelLabel = 'قبيلة';

    protected static ?string $pluralModelLabel = 'القبائل';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return TribeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TribesTable::configure($table);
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
            'index' => ListTribes::route('/'),
            'create' => CreateTribe::route('/create'),
            'edit' => EditTribe::route('/{record}/edit'),
        ];
    }
}
