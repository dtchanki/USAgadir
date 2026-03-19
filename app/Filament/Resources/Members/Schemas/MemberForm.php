<?php

namespace App\Filament\Resources\Members\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select; // Ajouté pour les relations
use Filament\Schemas\Schema;
use Symfony\Component\Intl\Countries;


class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->label('First Name')
                    ->required(),

                TextInput::make('last_name')
                    ->label('Last Name')
                    ->required(),

                TextInput::make('phone')
                    ->label('Phone Number'),



                Select::make('nationality')
                    ->label('Nationality') // On change le label en anglais
                    ->searchable()
                    ->preload()
                    ->options(function () {
                        // On change 'fr' par 'en' pour obtenir les noms en anglais
                        $countries = Countries::getNames('en');
                        $options = [];

                        foreach ($countries as $code => $name) {
                            // Formule pour le drapeau emoji
                            $flag = mb_chr(ord($code[0]) + 127397) . mb_chr(ord($code[1]) + 127397);
                            $options[$code] = "{$name} {$flag}"; // Affiche le nom suivi du drapeau
                        }

                        return $options;
                    })
                    ->searchable() // Pour trouver "Sénégal" en tapant juste "S"
                    ->preload()
                    ->required(),

                // Ajout de gdm_id pour corriger l'erreur SQL 1364
                Select::make('gdm_id')
                    ->relationship('gdm', 'name')
                    ->label('Home Group')
                    ->required(), // Indispensable car la DB n'a pas de valeur par défaut

                // Ajout de department_id car il est probablement requis aussi
                Select::make('department_id')
                    ->relationship('department', 'name')
                    ->label('Department')
                    ->required(),
                Select::make('role_id')
                    ->relationship('role', 'name')
                    ->label('Member Role')
                    ->required() // Rend la sélection obligatoire
                    ->preload()  // Charge la liste pour une recherche plus fluide
                    ->searchable(),
            ]);
    }
}
