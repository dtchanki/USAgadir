<?php

namespace App\Filament\Resources\Members\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;

class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')

            ->columns([
                TextColumn::make('first_name')
                    ->label('First Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('last_name')
                    ->label('Last Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('phone')
                    ->label('Phone Number')
                    ->copyable(),

                TextColumn::make('nationality_name')
                    ->label('Nationality')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('gdm.name')
                    ->label('Home Group')
                    ->sortable(),

                TextColumn::make('department.name')
                    ->label('Department')
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Status')
                    ->onColor('success')
                    ->offColor('danger'),
            ])

            // 🔥 FILTERS MUST BE CHAINED HERE
            ->filters([
                SelectFilter::make('gdm_id')
                    ->label('Home Group')
                    ->relationship('gdm', 'name'),

                TernaryFilter::make('is_active')
                    ->label('Member Status')
                    ->placeholder('All members')
                    ->trueLabel('Active members')
                    ->falseLabel('Inactive members'),
            ])

            ->actions([
                // Row actions
            ])

            ->bulkActions([
                // Bulk actions
            ]);
    }
}
