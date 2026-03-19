<?php

namespace App\Filament\Widgets;

use App\Models\Member;
use App\Models\Attendance;
use App\Models\Event;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AttendanceOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected function getStats(): array
    {
        // 1. Calcul du total des membres
        $totalMembers = Member::count();

        // 2. Présences au dernier événement
        $lastEvent = Event::where('starts_at', '<=', now())->orderBy('starts_at', 'desc')->first();
        $lastAttendanceCount = $lastEvent
            ? Attendance::where('event_id', $lastEvent->id)->count()
            : 0;

        // 3. Taux de croissance (exemple simple : membres ajoutés ce mois-ci)
        $newMembersThisMonth = Member::whereMonth('created_at', now()->month)->count();

        return [
            Stat::make('Total Members', $totalMembers)
                ->description('Active members in database')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info')
                ->chart([7, 2, 10, 3, 15, 4, 17]), // Petit graphique décoratif

            Stat::make('Last Event Presence', $lastAttendanceCount)
                ->description($lastEvent ? $lastEvent->title : 'No recent event')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success')
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),

            Stat::make('New Members', $newMembersThisMonth)
                ->description('Joined this month')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color($newMembersThisMonth > 0 ? 'success' : 'gray'),
        ];
    }
}
