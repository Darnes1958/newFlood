<?php

namespace App\Filament\Portal\Resources\Victims\Schemas;

use App\Enums\Gender;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class VictimForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('legacy_id')
                    ->numeric(),
                TextInput::make('name1')
                    ->required(),
                TextInput::make('name2')
                    ->required(),
                TextInput::make('name3'),
                TextInput::make('name4'),
                TextInput::make('other_name'),
                TextInput::make('full_name')
                    ->required(),
                Textarea::make('name1_js')
                    ->columnSpanFull(),
                Textarea::make('name2_js')
                    ->columnSpanFull(),
                Textarea::make('name3_js')
                    ->columnSpanFull(),
                Textarea::make('name4_js')
                    ->columnSpanFull(),
                Textarea::make('other_name_js')
                    ->columnSpanFull(),
                Textarea::make('full_name_js')
                    ->columnSpanFull(),
                Select::make('family_id')
                    ->relationship('family', 'name')
                    ->required(),
                Select::make('family_show_id')
                    ->relationship('familyShow', 'name')
                    ->required(),
                Select::make('street_id')
                    ->relationship('street', 'name'),
                Select::make('gender')
                    ->options(Gender::class),
                TextInput::make('birth_year')
                    ->numeric(),
                Select::make('husband_id')
                    ->relationship('husband', 'id'),
                Select::make('wife_id')
                    ->relationship('wife', 'id'),
                Select::make('wife2_id')
                    ->relationship('wife2', 'id'),
                Select::make('father_id')
                    ->relationship('father', 'id'),
                Select::make('mother_id')
                    ->relationship('mother', 'id'),
                Select::make('grandfather_id')
                    ->relationship('grandfather', 'id'),
                Select::make('grandmother_id')
                    ->relationship('grandmother', 'id'),
                Toggle::make('is_father'),
                Toggle::make('is_mother'),
                Toggle::make('is_grandfather'),
                Toggle::make('is_grandmother'),
                Toggle::make('is_great_grandfather'),
                Select::make('occupation_id')
                    ->relationship('occupation', 'name'),
                Select::make('qualification_id')
                    ->relationship('qualification', 'name'),
                Textarea::make('notes')
                    ->columnSpanFull(),
                Textarea::make('notes_js')
                    ->columnSpanFull(),
                Toggle::make('is_guest')
                    ->required(),
                Toggle::make('died_at_work')
                    ->required(),
                Toggle::make('died_rescuing')
                    ->required(),
                FileUpload::make('image')
                    ->image(),
                Textarea::make('images')
                    ->columnSpanFull(),
                Select::make('user_id')
                    ->relationship('user', 'name'),
                TextInput::make('details'),
            ]);
    }
}
