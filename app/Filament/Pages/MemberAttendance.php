<?php

namespace App\Filament\Pages;

use App\Models\Member;
use App\Models\Attendance;
use App\Models\Event; // Import du modèle Event
use Filament\Pages\Page;
use Filament\Notifications\Notification;

class MemberAttendance extends Page
{
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';
    protected string $view = 'filament.pages.member-attendance';
    protected static bool $shouldRegisterNavigation = false;

    public $activeEventId;
    public $activeEvent; // Variable pour stocker l'objet Event complet
    public array $presentMembers = [];
    public $members;

    public function mount()
    {
        // Récupération de l'ID depuis l'URL
        $this->activeEventId = request()->query('event');

        // LOGIQUE DE TRI AJOUTÉE ICI
        $this->members = Member::query()
            ->orderBy('gdm_id', 'asc')        // Regroupe par GDM
            ->orderBy('department_id', 'asc') // Regroupe par département
            ->get();

        if ($this->activeEventId) {
            // RÉCUPÉRATION DU NOM DE L'ÉVÉNEMENT
            $this->activeEvent = Event::find($this->activeEventId);

            // Chargement des présences
            $this->presentMembers = Attendance::where('event_id', $this->activeEventId)
                ->pluck('member_id')
                ->map(fn($id) => (int) $id)
                ->toArray();
        }
    }

    public function togglePresence($memberId)
    {
        $memberId = (int) $memberId;
        if (in_array($memberId, $this->presentMembers)) {
            $this->presentMembers = array_values(array_diff($this->presentMembers, [$memberId]));
        } else {
            $this->presentMembers[] = $memberId;
        }
    }

    public function saveAttendance()
    {
        if (!$this->activeEventId) {
            Notification::make()
                ->title('Error: No event selected from the calendar')
                ->danger()
                ->send();
            return;
        }

        Attendance::where('event_id', $this->activeEventId)->delete();

        foreach ($this->presentMembers as $memberId) {
            Attendance::create([
                'event_id' => $this->activeEventId,
                'member_id' => $memberId,
                'date' => now()->toDateString(),
            ]);
        }

        Notification::make()
            ->title('Attendance saved !')
            ->success()
            ->send();
    }
}
