<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use BackedEnum;
use App\Models\Event;
use App\Models\Attendance;
use App\Models\Member;
use Filament\Notifications\Notification;

class OurPlanning extends Page
{
    protected static ?string $navigationLabel = 'Calendar';
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-calendar';
    protected static ?string $title = 'OUR PLANNING';
    protected string $view = 'filament.pages.our-planning';

    public bool $isModalOpen = false;
    public $activeEventId;
    public $activeEventTitle;
    public array $presentMembers = [];
    public $allMembers;

    public function mount()
    {
        $this->allMembers = Member::all();
    }

    /**
     * Cette méthode génère les événements avec la couleur dynamique
     */
    public function getEvents(): array
    {
        return Event::query()
            ->whereNotNull('starts_at')
            ->whereNotNull('ends_at')
            ->get()
            ->map(function (Event $event) {
                // LOGIQUE DE COULEUR : On vérifie si des présences existent
                $hasAttendance = Attendance::where('event_id', $event->id)->exists();

                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'start' => $event->starts_at?->toIso8601String(),
                    'end' => $event->ends_at?->toIso8601String(),

                    // --- CHANGEMENT DE COULEUR ---
                    // Vert (#22c55e) si l'appel est fait, Bleu (#1e70bb) sinon
                    'backgroundColor' => $hasAttendance ? '#22c55e' : '#1e70bb',
                    'borderColor' => $hasAttendance ? '#16a34a' : '#1e3a8a',

                    'allDay' => false,
                    // On peut aussi passer l'info au JS pour ajouter un petit "check" ✓
                    'extendedProps' => [
                        'is_done' => $hasAttendance,
                    ],
                ];
            })
            ->toArray();
    }

    public function openAttendanceModal($eventId)
    {
        $event = Event::find($eventId);
        if (!$event) return;

        $this->activeEventId = $eventId;
        $this->activeEventTitle = $event->title;

        $this->presentMembers = Attendance::where('event_id', $eventId)
            ->pluck('member_id')
            ->map(fn($id) => (int) $id)
            ->toArray();

        $this->isModalOpen = true;
    }

    public function saveAttendance()
    {
        Attendance::where('event_id', $this->activeEventId)->delete();

        foreach ($this->presentMembers as $memberId) {
            Attendance::create([
                'event_id' => $this->activeEventId,
                'member_id' => $memberId,
                'date' => now()->toDateString(),
            ]);
        }

        $this->isModalOpen = false;

        Notification::make()
            ->title('Attendance updated')
            ->success()
            ->send();

        // Le redirect force le rafraîchissement des données du calendrier
        return redirect(request()->header('Referer'));
    }
}
