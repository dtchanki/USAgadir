<?php

namespace App\Filament\Resources\Members\Pages;

use App\Models\Member;
use App\Models\Attendance;
use App\Filament\Resources\Members\MemberResource;
use Filament\Resources\Pages\Page;

class AttendEvent extends Page
{
    protected static string $resource = MemberResource::class;
    protected  string $view = 'filament.resources.members.pages.attend-event';

    public $eventId;
    public array $presentMemberIds = [];

    // Cette méthode récupère l'ID dans l'URL automatiquement
    public function mount($record): void
    {
        $this->eventId = $record;
        $this->loadPresence();
    }

    public function loadPresence(): void
    {
        $this->presentMemberIds = Attendance::where('event_id', $this->eventId)
            ->pluck('member_id')
            ->toArray();
    }

    public function togglePresence($memberId): void
    {
        if (in_array($memberId, $this->presentMemberIds)) {
            Attendance::where('event_id', $this->eventId)
                ->where('member_id', $memberId)
                ->delete();
        } else {
            Attendance::create([
                'event_id' => $this->eventId,
                'member_id' => $memberId,
                'attended_at' => now(),
            ]);
        }
        $this->loadPresence(); // Refresh immédiat
    }

    public function getMembers()
    {
        return Member::orderBy('last_name')->get();
    }
}
