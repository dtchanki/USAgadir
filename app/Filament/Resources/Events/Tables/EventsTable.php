<?php

namespace App\Filament\Resources\Events\Tables;


use Filament\Actions\EditAction;
use Filament\Tables\Table;


class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(\App\Models\Event::query()->orderBy('starts_at', 'asc'))

            ->columns([
                \Filament\Tables\Columns\Layout\Split::make([
                    // Empilement vertical des informations
                    \Filament\Tables\Columns\Layout\Stack::make([
                        // 1. Nom de l'événement
                        \Filament\Tables\Columns\TextColumn::make('title')
                            ->weight('bold')
                            ->size('lg')
                            ->searchable(),

                        // 2. Lieu
                        \Filament\Tables\Columns\TextColumn::make('location')
                            ->icon('heroicon-o-map-pin')
                            ->color('success')
                            ->size('sm'),

                        // 3. Date
                        \Filament\Tables\Columns\TextColumn::make('starts_at')
                            ->date('d F Y')
                            ->icon('heroicon-o-calendar')
                            ->color('gray')
                            ->size('xs'),

                        // 4. Heure (Corrigé)
                        \Filament\Tables\Columns\TextColumn::make('heure')
                            ->state(function ($record) {
                                $start = $record->starts_at->format('H:i');
                                // On utilise bien $end ici pour correspondre au retour
                                $end = $record->ends_at ? $record->ends_at->format('H:i') : '--:--';
                                return "{$start} - {$end}";
                            })
                            ->icon('heroicon-o-clock')
                            ->color('gray')
                            ->size('xs'),

                    ])->space(3), // Espacement entre chaque ligne à l'intérieur de la carte
                ])
            ])
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
