<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class EventForm
{
    /**
     * Configure le formulaire pour le modèle Event.
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Titre de l'événement
                TextInput::make('title')
                    ->label('Event Title')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g., Sunday Service, Youth Meeting'),

                // Lieu de l'événement
                TextInput::make('location')
                    ->label('Location')
                    ->placeholder('e.g., Main Church Hall, GDM Center')
                    ->maxLength(255),

                // Date et heure de début
                DateTimePicker::make('starts_at')
                    ->label('Starts At')
                    ->required()
                    ->native(false) // Pour une interface plus moderne
                    ->displayFormat('d/m/Y H:i'),

                // Date et heure de fin
                DateTimePicker::make('ends_at')
                    ->label('Ends At')
                    ->native(false)
                    ->displayFormat('d/m/Y H:i')
                    ->after('starts_at'), // Validation : doit être après le début

                // Description détaillée
                Textarea::make('description')
                    ->label('Description')
                    ->rows(4)
                    ->columnSpanFull()
                    ->placeholder('Enter event details or agenda...'),
            ]);
    }
}
