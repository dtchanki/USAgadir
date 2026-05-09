<?php

namespace App\Filament\Resources\GDMS;

use App\Filament\Resources\GDMS\Pages\CreateGDM;
use App\Filament\Resources\GDMS\Pages\EditGDM;
use App\Filament\Resources\GDMS\Pages\ListGDMS;
use App\Filament\Resources\GDMS\Schemas\GDMForm;
use App\Filament\Resources\GDMS\Tables\GDMSTable;
use App\Models\GDM;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GDMResource extends Resource
{
    protected static ?string $model = GDM::class;
public static function canAccess(): bool
{
    return auth()->check() && auth()->user()->hasAnyRole([
        'superadmin',
        'admin',
        'gdm_responsible',
    ]);
}
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return GDMForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GDMSTable::configure($table);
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
            'index' => ListGDMS::route('/'),
            'create' => CreateGDM::route('/create'),
            'edit' => EditGDM::route('/{record}/edit'),
        ];
    }
}
