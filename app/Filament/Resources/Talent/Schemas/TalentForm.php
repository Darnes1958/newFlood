<?php

namespace App\Filament\Resources\Talent\Schemas;

use App\Enums\TalentType;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TalentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('الاسم')
                    ->required(),
                Select::make('talent_type')
                    ->label('النوع')
                    ->options(collect(TalentType::cases())->mapWithKeys(
                        fn (TalentType $type) => [$type->value => $type->label()]
                    )),
                TextInput::make('pre_name')
                    ->label('اللقب التعريفي'),
                FileUpload::make('image')
                    ->label('الصورة')
                    ->image()
                    ->disk('local')
                    ->directory('talent-image')
                    ->visibility('private'),
            ]);
    }
}
