<?php

namespace App\Filament\Pages;

use BackedEnum;
use App\Models\Event;
use App\Models\Member;
use App\Models\Attendance;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;
use Carbon\Carbon;
class OurPlanning extends Page
{

public static function canAccess(): bool
{
    return auth()->check() && auth()->user()->hasAnyRole([
        'superadmin',
        'admin',
        'checkin_staff',
        'gdm_responsible',
        'department_responsible',

    ]);
}
    protected static ?string $navigationLabel = 'Calendar';
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-calendar';
    protected static ?string $title = 'OUR PLANNING';
    protected string $view = 'filament.pages.our-planning';

    public bool $isModalOpen = false;
    public ?int $activeEventId = null;
    public ?string $activeEventTitle = null;
    public array $presentMembers = [];
    public $allMembers;

    public function mount(): void
    {
        $this->allMembers = Member::orderBy('first_name')->get();
    }


    public function getEvents(): array
    {
        $events = Event::query()
            ->whereNotNull('starts_at')
            ->whereNotNull('ends_at')
            ->orderBy('starts_at')
            ->orderBy('ends_at')
            ->get();

        $seriesMeta = $this->buildSeriesMeta($events);

        return $events
            ->map(function (Event $event) use ($seriesMeta) {
                $isDone = $event->attendance_done;
                $title = $event->title;

                if ($event->series_id && isset($seriesMeta[$event->series_id])) {
                    $meta = $seriesMeta[$event->series_id];

                    if ($meta['is_multi_day'] === true) {
                        $dateKey = $event->starts_at?->toDateString();

                        if ($dateKey && isset($meta['day_numbers'][$dateKey])) {
                            $title .= ' - J' . $meta['day_numbers'][$dateKey];
                        }
                    }
                }

                return [
                    'id' => $event->id,
                    'title' => $title,
                    'start' => $event->starts_at?->format('Y-m-d H:i:s'),
                    'end' => $event->ends_at?->format('Y-m-d H:i:s'),
                    'display_start' => $event->starts_at?->format('H:i'),
                    'display_end' => $event->ends_at?->format('H:i'),

                    // 🎨 COULEUR
                    'backgroundColor' => $isDone ? '#22c55e' : '#1e70bb',
                    'borderColor' => $isDone ? '#22c55e' : '#1e3a8a',

                    'allDay' => false,
                    'extendedProps' => [
                        'attendance_done' => $event->attendance_done,
                        'series_id' => $event->series_id,
                    ],
                ];
            })
            ->toArray();
    }

    public function openAttendanceModal(int $eventId): void
    {
        $event = Event::find($eventId);

        if (! $event) {
            Notification::make()
                ->title('Event not found')
                ->danger()
                ->send();

            return;
        }

        $title = $event->title;

        if ($event->series_id) {
            $seriesEvents = Event::query()
                ->where('series_id', $event->series_id)
                ->orderBy('starts_at')
                ->orderBy('ends_at')
                ->get();

            $seriesMeta = $this->buildSeriesMeta($seriesEvents);

            if (
                isset($seriesMeta[$event->series_id]) &&
                $seriesMeta[$event->series_id]['is_multi_day'] === true
            ) {
                $dateKey = $event->starts_at?->toDateString();

                if ($dateKey && isset($seriesMeta[$event->series_id]['day_numbers'][$dateKey])) {
                    $title .= ' -J' . $seriesMeta[$event->series_id]['day_numbers'][$dateKey];
                }
            }
        }

        $this->activeEventId = $event->id;
        $this->activeEventTitle = $title . ' (' .
            $event->starts_at->format('H:i') . ' - ' .
            $event->ends_at->format('H:i') . ')';

        $this->presentMembers = Attendance::query()
            ->where('event_id', $eventId)
            ->pluck('member_id')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        $this->isModalOpen = true;
    }

    public function saveAttendance(): void
    {
        if (! $this->activeEventId) {
            Notification::make()
                ->title('No event selected')
                ->danger()
                ->send();

            return;
        }

        // 🧹 reset anciennes présences
        Attendance::where('event_id', $this->activeEventId)->delete();

        // ✅ nouvelles présences
        foreach ($this->presentMembers as $memberId) {
            Attendance::create([
                'event_id' => $this->activeEventId,
                'member_id' => $memberId,
                'date' => now()->toDateString(),
            ]);
        }

        // ✅ MARQUER COMME FAIT
        Event::where('id', $this->activeEventId)
            ->update(['attendance_done' => true]);

        $this->isModalOpen = false;

        Notification::make()
            ->title('Attendance updated')
            ->success()
            ->send();

        // 🔄 refresh
        $this->redirect(request()->header('Referer'));
    }

    protected function buildSeriesMeta(Collection $events): array
    {
        return $events
            ->filter(fn (Event $event) => filled($event->series_id))
            ->groupBy('series_id')
            ->map(function (Collection $seriesEvents) {
                $sorted = $seriesEvents->sortBy('starts_at')->values();

                $dates = $sorted
                    ->map(fn (Event $event) => $event->starts_at?->toDateString())
                    ->filter()
                    ->values();

                $countsPerDate = $dates->countBy();

                if ($countsPerDate->max() > 1) {
                    return [
                        'is_multi_day' => false,
                        'day_numbers' => [],
                    ];
                }

                $uniqueDates = $dates->unique()->values();

                if ($uniqueDates->count() <= 1) {
                    return [
                        'is_multi_day' => false,
                        'day_numbers' => [],
                    ];
                }

                $isMultiDay = true;

                for ($i = 1; $i < $uniqueDates->count(); $i++) {
                    $previous = Carbon::parse($uniqueDates[$i - 1]);
                    $current = Carbon::parse($uniqueDates[$i]);

                    $expectedNext = $previous->copy()->addDay();

                    if ($expectedNext->isSunday()) {
                        $expectedNext->addDay();
                    }

                    if (! $current->isSameDay($expectedNext)) {
                        $isMultiDay = false;
                        break;
                    }
                }

                if (! $isMultiDay) {
                    return [
                        'is_multi_day' => false,
                        'day_numbers' => [],
                    ];
                }

                $firstVisibleDate = Carbon::parse($uniqueDates->first());
                $seriesReferenceStart = $firstVisibleDate->copy()->startOfWeek(Carbon::SUNDAY);

                $dayNumbers = [];

                foreach ($uniqueDates as $date) {
                    $current = Carbon::parse($date);

                    $dayNumbers[$date] = $seriesReferenceStart
                        ->copy()
                        ->startOfDay()
                        ->diffInDays($current->copy()->startOfDay()) + 1;
                }

                return [
                    'is_multi_day' => true,
                    'day_numbers' => $dayNumbers,
                ];
            })
            ->toArray();
    }
}
