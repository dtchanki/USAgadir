<?php

namespace App\Filament\Pages;

use App\Models\Event;
use App\Models\Member;
use App\Models\Attendance;
use BackedEnum;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class MemberParticipationHistory extends Page
{
    
    protected static ?string $navigationLabel = 'Member Participation';
    protected static ?string $title = 'Member Participation';
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-user-circle';
    protected static ?int $navigationSort = 10;

    protected string $view = 'filament.pages.member-participation-history';
public static function canAccess(): bool
    {
        // Option 1: Si vous utilisez Spatie Permissions (Shield)
        return auth()->user()->hasRole('superadmin');
    }
    public string $search = '';
    public string $selectedMonth = '';
    public string $selectedYear = '';
    public string $selectedType = '';

    public function getMonths(): array
    {
        return [
            '1' => 'January',
            '2' => 'February',
            '3' => 'March',
            '4' => 'April',
            '5' => 'May',
            '6' => 'June',
            '7' => 'July',
            '8' => 'August',
            '9' => 'September',
            '10' => 'October',
            '11' => 'November',
            '12' => 'December',
        ];
    }

    public function getYears(): array
    {
        $years = Event::query()
            ->selectRaw('YEAR(starts_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->filter()
            ->mapWithKeys(fn ($year) => [(string) $year => (string) $year])
            ->toArray();

        if (empty($years)) {
            $currentYear = (string) now()->year;
            $years[$currentYear] = $currentYear;
        }

        return $years;
    }

    public function getEventTypes(): array
    {
        return [
            '' => 'All types',
            'single' => 'Single Event',
            'multi_day' => 'Multi-Day Event',
            'sunday_service' => 'Sunday Service',
            'recurring' => 'Recurring Event',
        ];
    }

    protected function getFilteredEvents(): Collection
    {
        return Event::query()
            ->when($this->selectedMonth !== '', function ($query) {
                $query->whereMonth('starts_at', (int) $this->selectedMonth);
            })
            ->when($this->selectedYear !== '', function ($query) {
                $query->whereYear('starts_at', (int) $this->selectedYear);
            })
            ->when($this->selectedType !== '', function ($query) {
                $query->where('event_mode', $this->selectedType);
            })
            ->get();
    }

    public function getMemberCardsProperty(): Collection
    {
        $events = $this->getFilteredEvents();
        $eventIds = $events->pluck('id');

        $members = Member::query()
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('first_name', 'like', '%' . $this->search . '%')
                        ->orWhere('last_name', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return $members->map(function ($member) use ($events, $eventIds) {
            $attendances = Attendance::query()
                ->where('member_id', $member->id)
                ->whereIn('event_id', $eventIds)
                ->get();

            $attendedEventIds = $attendances
                ->pluck('event_id')
                ->unique();

            $totalEvents = $events->count();
            $totalAttended = $attendedEventIds->count();

            $globalRate = $totalEvents > 0
                ? round(($totalAttended / $totalEvents) * 100, 1)
                : 0;

            $singleEvents = $events->where('event_mode', 'single');
            $multiDayEvents = $events->where('event_mode', 'multi_day');
            $sundayEvents = $events->where('event_mode', 'sunday_service');
            $recurringEvents = $events->where('event_mode', 'recurring');

            $singleRate = $this->calculateRateForType($singleEvents, $attendedEventIds);
            $multiDayRate = $this->calculateRateForType($multiDayEvents, $attendedEventIds);
            $sundayRate = $this->calculateRateForType($sundayEvents, $attendedEventIds);
            $recurringRate = $this->calculateRateForType($recurringEvents, $attendedEventIds);

            return [
                'member' => $member,
                'global_rate' => $globalRate,
                'total_attended' => $totalAttended,
                'total_events' => $totalEvents,
                'single_rate' => $singleRate,
                'multi_day_rate' => $multiDayRate,
                'sunday_rate' => $sundayRate,
                'recurring_rate' => $recurringRate,
            ];
        });
    }

    protected function calculateRateForType(Collection $events, Collection $attendedEventIds): float
    {
        $total = $events->count();

        if ($total === 0) {
            return 0;
        }

        $attended = $events
            ->pluck('id')
            ->intersect($attendedEventIds)
            ->count();

        return round(($attended / $total) * 100, 1);
    }
}
