<?php

namespace App\Filament\Resources\Departments\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class DepartmentForm
{
    /**
     * Configure le formulaire pour le modèle Department.
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Champ pour le nom du département (ex: Chorale, Jeunesse, etc.)
                TextInput::make('name')
                    ->label('Department Name')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                // Champ pour sélectionner le responsable du département parmi les membres
                Select::make('leader_id')
                    ->relationship('leader', 'first_name') // Utilise la relation leader() définie dans ton modèle
                    ->label('Department Leader')
                    ->searchable()
                    ->preload()
                    ->helperText('Select the member in charge of this department')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->first_name} {$record->last_name}"),
            ]);
    }
}
