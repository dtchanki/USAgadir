<?php

namespace App\Filament\Resources\GDMS\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class GDMForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Home Group Name')
                    ->required(),

                TextInput::make('neighborhood')
                    ->label('Neighborhood')
                    ->required(),

                Select::make('leader_id')
                    ->relationship('leader', 'first_name')
                    ->label('GDM Leader')
                    ->searchable()
                    ->preload(),
            ]);
    }
}
