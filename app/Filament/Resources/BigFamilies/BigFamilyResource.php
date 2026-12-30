<?php

namespace App\Filament\Resources\BigFamilies;

use App\Filament\Resources\BigFamilies\Pages\CreateBigFamily;
use App\Filament\Resources\BigFamilies\Pages\EditBigFamily;
use App\Filament\Resources\BigFamilies\Pages\ListBigFamilies;
use App\Filament\Resources\BigFamilies\Schemas\BigFamilyForm;
use App\Filament\Resources\BigFamilies\Tables\BigFamiliesTable;
use App\Models\BigFamily;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BigFamilyResource extends Resource
{
    protected static ?string $model = BigFamily::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static string|UnitEnum|null $navigationGroup = 'التصنيف العائلي';

    protected static ?string $navigationLabel = 'العائلات الكبرى';

    protected static ?string $modelLabel = 'عائلة كبرى';

    protected static ?string $pluralModelLabel = 'العائلات الكبرى';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return BigFamilyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BigFamiliesTable::configure($table);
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
            'index' => ListBigFamilies::route('/'),
            'create' => CreateBigFamily::route('/create'),
            'edit' => EditBigFamily::route('/{record}/edit'),
        ];
    }
}
