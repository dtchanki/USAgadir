<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;

class Settings extends Page
{
    public static function canAccess(): bool
    {

        return auth()->user()->hasRole('superadmin');

    
    }
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Settings';
    protected static ?int $navigationSort = 999;

    protected string $view = 'filament.pages.settings';
}
