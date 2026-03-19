<?php

namespace App\Filament\Resources\Members\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;

class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            // Affiche les plus récents en premier (Tri par date de création décroissante)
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

                TextColumn::make('role.name')
                    ->label('Role')
                    ->badge()
                    ->color('warning')
                    ->searchable(),

                TextColumn::make('phone')
                    ->label('Phone Number')
                    ->copyable(), // Permet de copier le numéro en un clic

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
                    ->label('Statut')
                    ->onColor('success')
                    ->offColor('danger'),
            ])
            ->filters([
                // Filtre par Rôle
                SelectFilter::make('role_id')
                    ->label('Filter by Role')
                    ->relationship('role', 'name'),

                // Filtre par Département
                SelectFilter::make('department_id')
                    ->label('Department')
                    ->relationship('department', 'name'),

                // Filtre par GDM
                SelectFilter::make('gdm_id')
                    ->label('GDM')
                    ->relationship('gdm', 'name'),

                // Filtre de Statut (Actif / Inactif / Tous)
                TernaryFilter::make('is_active')
                    ->label('Statut Membre')
                    ->placeholder('Tous les membres')
                    ->trueLabel('Membres actifs')
                    ->falseLabel('Membres inactifs'),
            ])
            ->actions([
                // Tu peux ajouter ici des actions de ligne si besoin (EditAction, DeleteAction)
            ])
            ->bulkActions([
                // Actions de groupe (DeleteBulkAction)
            ]);
    }
}
