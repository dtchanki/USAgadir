<?php

namespace App\Filament\Resources\Users;

use App\Models\User;
use BackedEnum;

use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;

use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Users';

    public static function canAccess(): bool
    {
        return auth()->check()
            && auth()->user()->hasAnyRole([
                'superadmin',
                'admin',
            ]);
    }
    public static function canViewAny(): bool
    {
        return auth()->user()->hasAnyRole([
            'superadmin',
            'admin',
        ]);
    }
    public static function canCreate(): bool
    {
        return auth()->user()->hasAnyRole([
            'superadmin',
            'admin',
        ]);
    }
    public static function canEdit($record): bool
    {
        return auth()->user()->hasAnyRole([
            'superadmin',
            'admin',
        ]);
    }
    public static function canDelete($record): bool
    {
        return auth()->user()->hasRole('superadmin');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                ...UserForm::configure($schema)->getComponents(),

                Select::make('roles')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table)
            ->modifyQueryUsing(function ($query) {

                // Superadmin voit tout
                if (auth()->user()->hasRole('superadmin')) {
                    return $query;
                }

                // Admin ne voit pas les superadmins
                return $query->whereDoesntHave('roles', function ($q) {
                    $q->where('name', 'superadmin');
                });
            });
    }
    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}