<?php

namespace App\Filament\Portal\Resources\Victims\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class VictimsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id')
            ->columns([
                ImageColumn::make('image')
                    ->label('صورة')
                    ->disk('local')
                    ->circular()
                    ->toggleable(),
                TextColumn::make('id')
                    ->label('#')
                    ->sortable(),
                TextColumn::make('full_name')
                    ->label('الاسم الكامل')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('gender')
                    ->label('الجنس')
                    ->badge(),
                TextColumn::make('birth_year')
                    ->label('الميلاد')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('familyShow.name')
                    ->label('عائلة العرض')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('family.name')
                    ->label('العائلة')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('street.name')
                    ->label('الشارع')
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_guest')
                    ->label('ضيف')
                    ->boolean()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('gender')
                    ->label('الجنس')
                    ->options([
                        'ذكر' => 'ذكر',
                        'أنثى' => 'أنثى',
                    ]),
                SelectFilter::make('family_show_id')
                    ->label('عائلة العرض')
                    ->relationship('familyShow', 'name')
                    ->searchable()
                    ->preload(),
                TernaryFilter::make('is_guest')->label('زائر/ضيف'),
            ])
            ->recordActions([
                ViewAction::make()->label('عرض'),
            ])
            ->toolbarActions([]);
    }
}
