<?php

namespace App\Filament\Resources\GDMS\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;


class GDMSTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordUrl(function ($record) {
                return \App\Filament\Resources\Members\MemberResource::getUrl('index', [
                    'gdm' => $record->id,
                ]);
            })

            // 2. Grille de 3 colonnes sur grand écran
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])

            ->columns([
                Split::make([

                    Stack::make([
                        // Nom du GDM
                        TextColumn::make('name')
                            ->weight('bold')
                            ->size('lg')
                            ->searchable()
                            ->sortable(),

                        // Quartier
                        TextColumn::make('neighborhood')
                            ->icon('heroicon-o-map-pin')
                            ->color('info')
                            ->size('ls'),

                        // Nombre de membres
                        TextColumn::make('members_count')
                            ->counts('members')
                            ->formatStateUsing(fn($state) => "{$state} Members")
                            ->icon('heroicon-o-user-group')
                            ->color('primary')
                            ->size('xs'),

                        // 3. NOM DU LEADER (Affiché en bas du nombre de membres)
                        TextColumn::make('leader_name')
                            ->state(function ($record) {
                                return $record->leader
                                    ? "Leader: {$record->leader->first_name} {$record->leader->last_name}"
                                    : 'Aucun leader';
                            })
                            ->icon('heroicon-o-user-circle')
                            ->color('gray')
                            ->size('xs'),

                    ])->space(2), // Espace entre les lignes de la pile
                ])
            ])

            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
