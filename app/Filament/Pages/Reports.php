<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;

class Reports extends Page
{
    public static function canAccess(): bool
    {
    
        return auth()->user()->hasRole('superadmin');
    }
    protected static ?string $navigationLabel = 'Reports';
    protected static ?string $title = 'Reports';
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-presentation-chart-line';
    protected static ?int $navigationSort = 8;

    protected string $view = 'filament.pages.reports';
}
