<?php

namespace App\Filament\Resources\Qualifications\Schemas;

use App\Enums\QualyType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class QualificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('الاسم')
                    ->required(),
                Select::make('qualy_type')
                    ->label('نوع المؤهل')
                    ->options(collect(QualyType::cases())->mapWithKeys(
                        fn (QualyType $type) => [$type->value => $type->label()]
                    )),
            ]);
    }
}
