<?php

namespace App\Filament\Resources\Finances\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FinanceForm
{
    /**
     * Configure le formulaire pour le modèle Finance.
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Type de transaction et Catégorie
                Select::make('type')
                    ->label('Transaction Type')
                    ->options([
                        'income' => 'Income (Revenu)',
                        'expense' => 'Expense (Dépense)',
                    ])
                    ->required()
                    ->native(false),

                Select::make('category')
                    ->label('Category')
                    ->options([
                        'tithe' => 'Tithe (Dîme)',
                        'offering' => 'Offering (Offrande)',
                        'donation' => 'Donation',
                        'salary' => 'Salary (Salaire)',
                        'maintenance' => 'Maintenance',
                        'other' => 'Other',
                    ])
                    ->required()
                    ->searchable(),

                // Montant et Date
                TextInput::make('amount')
                    ->label('Amount')
                    ->numeric()
                    ->prefix('MAD') // Ou ta devise locale
                    ->required(),

                DatePicker::make('transaction_date')
                    ->label('Transaction Date')
                    ->default(now())
                    ->required()
                    ->native(false),

                // Relations Optionnelles
                Select::make('member_id')
                    ->relationship('member', 'last_name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->first_name} {$record->last_name}")
                    ->label('Related Member')
                    ->placeholder('Search a member for tithes/donations...')
                    ->searchable()
                    ->preload(),

                Select::make('event_id')
                    ->relationship('event', 'title')
                    ->label('Related Event')
                    ->placeholder('Link to an event (Sunday service, etc.)')
                    ->searchable()
                    ->preload(),

                // Description
                Textarea::make('description')
                    ->label('Description/Notes')
                    ->placeholder('Details of the transaction...')
                    ->columnSpanFull()
                    ->rows(3),
            ]);
    }
}
