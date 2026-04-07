<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;

class AttendanceHistory extends Page
{
    protected static ?string $navigationLabel = 'Attendance History';
    protected static ?string $title = 'Attendance History';
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?int $navigationSort = 9;

    protected string $view = 'filament.pages.attendance-history';
}
