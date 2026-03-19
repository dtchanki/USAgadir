<?php

namespace App\Filament\Resources\Departments\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\Members\MemberResource;



class DepartmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordUrl(function ($record) {
                return MemberResource::getUrl('index', [
                    'department' => $record->id,
                ]);
            })
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])
            // Cette ligne supprime la case de sélection en désactivant les actions groupées
            ->bulkActions([])
            ->columns([
                Stack::make([
                    // 1. Nom du département (en haut)
                    TextColumn::make('name')
                        ->weight('bold')
                        ->size('lg')
                        ->alignCenter()
                        ->searchable()
                        ->sortable(),

                    // 2. Nombre total de membres
                    TextColumn::make('members_count')
                        ->counts('members')
                        ->formatStateUsing(fn($state) => "{$state} membres")
                        ->icon('heroicon-o-users')
                        ->color('gray')
                        ->size('xs')
                        ->alignCenter(),

                    // 3. Nom du leader (en bas du nombre de membres)
                    TextColumn::make('leader_name')
                        ->state(function ($record) {
                            return $record->leader
                                ? "Leader: {$record->leader->first_name} {$record->leader->last_name}"
                                : 'Aucun leader assigné';
                        })
                        //->icon('heroicon-o-user-circle') // Ajout d'une petite icône pour le style
                        ->color(fn($state) => str_contains($state, 'Aucun') ? 'gray' : 'primary')
                        ->size('xs')
                        ->alignCenter(),
                ])->space(3),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
