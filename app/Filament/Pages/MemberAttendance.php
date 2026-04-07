<?php

namespace App\Filament\Pages;

use App\Models\Member;
use App\Models\Attendance;
use App\Models\Event;
use Filament\Pages\Page;
use Filament\Notifications\Notification;

class MemberAttendance extends Page
{
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';
    protected string $view = 'filament.pages.member-attendance';
    protected static bool $shouldRegisterNavigation = false;

    public $activeEventId;
    public $activeEvent;
    public array $presentMembers = [];
    public $members;

    public array $lockedMembers = [];
    public array $serviceSummary = [];
    public int $uniqueSundayTotal = 0;

    public string $search = '';

    // ✅ membres à afficher en rouge dans le dernier culte
    public array $redMembers = [];

    public function mount(): void
    {
        $this->activeEventId = request()->query('event');

        if ($this->activeEventId) {
            $this->activeEvent = Event::find($this->activeEventId);

            $this->presentMembers = Attendance::where('event_id', $this->activeEventId)
                ->pluck('member_id')
                ->map(fn($id) => (int) $id)
                ->toArray();

            if ($this->isSundayServiceSeries()) {
                $this->loadLockedMembers();
                $this->loadSundaySummary();
                $this->loadRedMembers();
            }
        }

        $this->loadMembers();
    }

    public function updatedSearch(): void
    {
        $this->loadMembers();
    }

    protected function loadMembers(): void
    {
        $query = Member::query()
            ->orderBy('gdm_id', 'asc')
            ->orderBy('department_id', 'asc');

        if (filled($this->search)) {
            $search = trim($this->search);

            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('nationality', 'like', "%{$search}%");
            });
        }

        $this->members = $query->get();
    }

    protected function isSundayServiceSeries(): bool
    {
        if (! $this->activeEvent || blank($this->activeEvent->series_id)) {
            return false;
        }

        $sameDayCount = Event::query()
            ->where('series_id', $this->activeEvent->series_id)
            ->whereDate('starts_at', $this->activeEvent->starts_at->toDateString())
            ->count();

        return $sameDayCount > 1;
    }

    protected function isLastSundayService(): bool
    {
        if (! $this->isSundayServiceSeries()) {
            return false;
        }

        $sameSundayEvents = Event::query()
            ->where('series_id', $this->activeEvent->series_id)
            ->whereDate('starts_at', $this->activeEvent->starts_at->toDateString())
            ->orderBy('starts_at')
            ->orderBy('ends_at')
            ->get();

        $lastEvent = $sameSundayEvents->last();

        return $lastEvent && ((int) $lastEvent->id === (int) $this->activeEvent->id);
    }

    protected function loadLockedMembers(): void
    {
        $this->lockedMembers = [];

        if (! $this->isSundayServiceSeries()) {
            return;
        }

        $sameSundayEvents = Event::query()
            ->where('series_id', $this->activeEvent->series_id)
            ->whereDate('starts_at', $this->activeEvent->starts_at->toDateString())
            ->orderBy('starts_at')
            ->orderBy('ends_at')
            ->get();

        $currentEvent = $sameSundayEvents->firstWhere('id', $this->activeEvent->id);

        if (! $currentEvent) {
            return;
        }

        $previousServiceIds = $sameSundayEvents
            ->filter(fn($event) => $event->starts_at->lt($currentEvent->starts_at))
            ->pluck('id');

        $this->lockedMembers = Attendance::query()
            ->whereIn('event_id', $previousServiceIds)
            ->pluck('member_id')
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values()
            ->toArray();
    }

    protected function loadSundaySummary(): void
    {
        if (! $this->isSundayServiceSeries()) {
            $this->serviceSummary = [];
            $this->uniqueSundayTotal = 0;
            return;
        }

        $sameSundayEvents = Event::query()
            ->where('series_id', $this->activeEvent->series_id)
            ->whereDate('starts_at', $this->activeEvent->starts_at->toDateString())
            ->orderBy('starts_at')
            ->orderBy('ends_at')
            ->get();

        $this->serviceSummary = $sameSundayEvents->values()->map(function ($event, $index) {
            return [
                'label' => 'Service ' . ($index + 1),
                'event_id' => $event->id,
                'time' => $event->starts_at->format('H:i') . ' - ' . $event->ends_at->format('H:i'),
                'count' => Attendance::query()
                    ->where('event_id', $event->id)
                    ->distinct('member_id')
                    ->count('member_id'),
                'is_current' => (int) $event->id === (int) $this->activeEventId,
            ];
        })->toArray();

        $this->uniqueSundayTotal = Attendance::query()
            ->whereIn('event_id', $sameSundayEvents->pluck('id'))
            ->distinct('member_id')
            ->count('member_id');
    }

    protected function loadRedMembers(): void
    {
        $this->redMembers = [];

        if (! $this->isLastSundayService()) {
            return;
        }

        $sameSundayEvents = Event::query()
            ->where('series_id', $this->activeEvent->series_id)
            ->whereDate('starts_at', $this->activeEvent->starts_at->toDateString())
            ->pluck('id');

        // déjà comptés dans n'importe quel culte de ce dimanche
        $alreadyCountedAnywhere = Attendance::query()
            ->whereIn('event_id', $sameSundayEvents)
            ->pluck('member_id')
            ->map(fn($id) => (int) $id)
            ->unique()
            ->toArray();

        $alreadyCountedAnywhere = array_unique(array_merge(
            $alreadyCountedAnywhere,
            $this->presentMembers
        ));

        $this->redMembers = Member::query()
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->reject(fn($id) => in_array($id, $alreadyCountedAnywhere, true))
            ->values()
            ->toArray();
    }

    public function togglePresence($memberId): void
    {
        $memberId = (int) $memberId;

        if (in_array($memberId, $this->lockedMembers, true)) {
            return;
        }

        if (in_array($memberId, $this->presentMembers, true)) {
            $this->presentMembers = array_values(array_diff($this->presentMembers, [$memberId]));
        } else {
            $this->presentMembers[] = $memberId;
        }

        if ($this->isSundayServiceSeries()) {
            $this->loadRedMembers();
        }
    }

    public function saveAttendance(): void
    {
        Event::where('id', $this->activeEventId)
            ->update(['attendance_done' => true]);

        $this->dispatch('refreshCalendar');
        if (! $this->activeEventId) {
            Notification::make()
                ->title('Error: No event selected from the calendar')
                ->danger()
                ->send();
            return;
        }

        // ✅ logique spéciale seulement pour Sunday Service
        if ($this->isSundayServiceSeries()) {
            $filteredPresentMembers = array_values(array_diff($this->presentMembers, $this->lockedMembers));

            Attendance::where('event_id', $this->activeEventId)->delete();

            foreach ($filteredPresentMembers as $memberId) {
                Attendance::create([
                    'event_id' => $this->activeEventId,
                    'member_id' => $memberId,
                    'date' => now()->toDateString(),
                ]);
            }

            $this->presentMembers = $filteredPresentMembers;
            $this->loadLockedMembers();
            $this->loadSundaySummary();
            $this->loadRedMembers();

            Notification::make()
                ->title('Attendance saved!')
                ->success()
                ->send();

            return;
        }

        // ✅ logique simple pour les autres events
        Attendance::where('event_id', $this->activeEventId)->delete();

        foreach ($this->presentMembers as $memberId) {
            Attendance::create([
                'event_id' => $this->activeEventId,
                'member_id' => $memberId,
                'date' => now()->toDateString(),
            ]);
        }

        Notification::make()
            ->title('Attendance saved!')
            ->success()
            ->send();
    }
}
