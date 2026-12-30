<?php

namespace App\Filament\Resources\Victims\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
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
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('family.name')
                    ->label('العائلة')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('street.name')
                    ->label('الشارع')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('occupation.name')
                    ->label('المهنة')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('talents.name')
                    ->label('المواهب')
                    ->badge()
                    ->separator(',')
                    ->toggleable(),
                IconColumn::make('is_guest')
                    ->label('ضيف')
                    ->boolean()
                    ->toggleable(),
                IconColumn::make('died_at_work')
                    ->label('بالعمل')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('died_rescuing')
                    ->label('إنقاذ')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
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
                SelectFilter::make('talents')
                    ->label('المواهب')
                    ->relationship('talents', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload(),
                TernaryFilter::make('is_guest')->label('زائر/ضيف'),
                TernaryFilter::make('died_at_work')->label('توفي أثناء العمل'),
                TernaryFilter::make('died_rescuing')->label('توفي أثناء الإنقاذ'),
            ])
            ->recordActions([
                EditAction::make()->label('تعديل'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('حذف المحدد'),
                ]),
            ]);
    }
}
