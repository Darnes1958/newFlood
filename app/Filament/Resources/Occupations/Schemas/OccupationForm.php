<?php

namespace App\Filament\Resources\Occupations\Schemas;

use App\Enums\JobType;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OccupationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('الاسم')
                    ->required(),
                Select::make('job_type')
                    ->label('نوع المهنة')
                    ->options(collect(JobType::cases())->mapWithKeys(
                        fn (JobType $type) => [$type->value => $type->label()]
                    )),
                FileUpload::make('image')
                    ->label('الصورة')
                    ->image()
                    ->disk('local')
                    ->directory('job-image')
                    ->visibility('private'),
            ]);
    }
}
