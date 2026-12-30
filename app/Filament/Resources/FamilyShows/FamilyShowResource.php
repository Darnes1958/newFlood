<?php

namespace App\Filament\Resources\FamilyShows;

use App\Filament\Resources\FamilyShows\Pages\CreateFamilyShow;
use App\Filament\Resources\FamilyShows\Pages\EditFamilyShow;
use App\Filament\Resources\FamilyShows\Pages\ListFamilyShows;
use App\Filament\Resources\FamilyShows\Schemas\FamilyShowForm;
use App\Filament\Resources\FamilyShows\Tables\FamilyShowsTable;
use App\Models\FamilyShow;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FamilyShowResource extends Resource
{
    protected static ?string $model = FamilyShow::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHomeModern;

    protected static string|UnitEnum|null $navigationGroup = 'البيانات الأساسية';

    protected static ?string $navigationLabel = 'عائلات العرض';

    protected static ?string $modelLabel = 'عائلة عرض';

    protected static ?string $pluralModelLabel = 'عائلات العرض';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return FamilyShowForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FamilyShowsTable::configure($table);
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
            'index' => ListFamilyShows::route('/'),
            'create' => CreateFamilyShow::route('/create'),
            'edit' => EditFamilyShow::route('/{record}/edit'),
        ];
    }
}
