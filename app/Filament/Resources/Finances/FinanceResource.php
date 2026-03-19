<?php

namespace App\Filament\Resources\Finances;

use App\Filament\Resources\Finances\Pages\CreateFinance;
use App\Filament\Resources\Finances\Pages\EditFinance;
use App\Filament\Resources\Finances\Pages\ListFinances;
use App\Filament\Resources\Finances\Schemas\FinanceForm;
use App\Filament\Resources\Finances\Tables\FinancesTable;
use App\Models\Finance;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FinanceResource extends Resource
{
    protected static ?string $model = Finance::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return FinanceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FinancesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFinances::route('/'),
            'create' => CreateFinance::route('/create'),
            'edit' => EditFinance::route('/{record}/edit'),
        ];
    }
}
