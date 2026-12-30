<?php

namespace App\Filament\Resources\Tarkebas;

use App\Filament\Resources\Tarkebas\Pages\CreateTarkeba;
use App\Filament\Resources\Tarkebas\Pages\EditTarkeba;
use App\Filament\Resources\Tarkebas\Pages\ListTarkebas;
use App\Filament\Resources\Tarkebas\Schemas\TarkebaForm;
use App\Filament\Resources\Tarkebas\Tables\TarkebasTable;
use App\Models\Tarkeba;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TarkebaResource extends Resource
{
    protected static ?string $model = Tarkeba::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = 'التصنيف العائلي';

    protected static ?string $navigationLabel = 'التركيبات الاجتماعية';

    protected static ?string $modelLabel = 'تركيبة';

    protected static ?string $pluralModelLabel = 'التركيبات';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return TarkebaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TarkebasTable::configure($table);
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
            'index' => ListTarkebas::route('/'),
            'create' => CreateTarkeba::route('/create'),
            'edit' => EditTarkeba::route('/{record}/edit'),
        ];
    }
}
