<x-filament-panels::page>
    <style>
        :root { --present-color: #28a745; }

        .attendance-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px; /* Espace entre les 3 blocs principaux */
            margin-bottom: 25px;
            position: sticky;
            top: 0;
            z-index: 40;
            padding: 10px 20px;
            margin-top: -20px;
            background-color: rgb(243, 244, 246);
            border-radius: 60px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .dark .attendance-header {
            background-color: #09090b !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* --- LE BLOC CENTRAL QUI S'ÉTIRE (flex-grow: 1) --- */
        .event-info-pill {
            flex-grow: 1; /* Force le bloc à prendre tout l'espace vide */
            display: flex;
            justify-content: space-around; /* Répartit le nom, date et heure à l'intérieur */
            align-items: center;
            padding: 8px 25px;
            border-radius: 40px;
            background: #1e70bb;
            color: white;
            box-shadow: 0 4px 12px rgba(30, 112, 187, 0.2);
            min-height: 50px;
        }

        .event-detail-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .event-label-small {
            font-size: 0.65rem;
            text-transform: uppercase;
            opacity: 0.7;
            font-weight: 800;
            display: block;
            line-height: 1;
        }

        .event-value-text {
            font-size: 0.95rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .event-divider {
            width: 1px;
            height: 20px;
            background: rgba(255, 255, 255, 0.2);
        }

        /* Style bouton Save Blanc */
        .btn-save-white {
            background-color: white !important;
            color: #111827 !important;
            border: 1px solid #e5e7eb !important;
            white-space: nowrap;
        }

        .dark .btn-save-white {
            background-color: white !important;
            color: #000000 !important;
        }

        /* Badge Present */
        .present-badge {
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            padding: 8px 20px;
            border-radius: 30px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            font-weight: 700;
        }

        /* Cartes membres */
        .member-card {
            cursor: pointer; transition: all 0.25s ease;
            border: 2px solid rgb(229 231 235); border-radius: 16px;
            background-color: white;
        }
        .dark .member-card { background-color: rgb(31 41 55); border-color: rgb(55 65 81); }
        .member-card.is-present { background-color: var(--present-color) !important; border-color: var(--present-color) !important; color: white; }
        .initials-circle { width: 55px; height: 55px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: rgb(243 244 246); margin: 0 auto 12px; font-weight: bold; }
        .dark .initials-circle { background: rgb(55 65 81); color: white; }
        .flag-icon { width: 32px; height: 22px; object-fit: cover; border-radius: 4px; }
    </style>

    <div class="attendance-header">

        <div class="present-badge">
            <span style="font-size: 1.2rem; margin-right: 6px;">{{ count($presentMembers) }}</span>
            Presents
        </div>

        <div class="event-info-pill">
            @if($activeEvent)
                <div class="event-detail-item">
                    <x-heroicon-m-sparkles class="w-5 h-5 text-yellow-300"/>
                    <div>
                        <span class="event-label-small">Event</span>
                        <span class="event-value-text">{{ $activeEvent->title }}</span>
                    </div>
                </div>

                <div class="event-divider"></div>

                <div class="event-detail-item">
                    <x-heroicon-m-calendar-days class="w-5 h-5 opacity-80"/>
                    <div>
                        <span class="event-label-small">Date</span>
                        <span class="event-value-text">{{ \Carbon\Carbon::parse($activeEvent->starts_at)->format('d M Y') }}</span>
                    </div>
                </div>

                <div class="event-divider"></div>

                <div class="event-detail-item">
                    <x-heroicon-m-clock class="w-5 h-5 opacity-80"/>
                    <div>
                        <span class="event-label-small">Time</span>
                        <span class="event-value-text">{{ \Carbon\Carbon::parse($activeEvent->starts_at)->format('H:i') }}</span>
                    </div>
                </div>
            @else
                <span class="text-xs font-bold uppercase tracking-widest">No Event Selected</span>
            @endif
        </div>

        <x-filament::button
            wire:click="saveAttendance"
            icon="heroicon-m-check-badge"
            size="lg"
            class="rounded-full shadow-lg hover:scale-105 transition-transform btn-save-white"
        >
            Save Attendance
        </x-filament::button>

    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5">
        @foreach($members as $member)
            <div wire:click="togglePresence({{ $member->id }})"
                class="member-card p-5 text-center {{ in_array($member->id, $presentMembers) ? 'is-present' : '' }}">
                <div class="initials-circle">
                    {{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}
                </div>
                <div class="mb-3">
                    <span class="font-bold block text-lg">{{ $member->first_name }}</span>
                    <span class="text-xs uppercase opacity-60 block tracking-tighter text-gray-600 dark:text-gray-300">{{ $member->last_name }}</span>
                </div>
                <div class="flex justify-center">
                    <img src="https://flagcdn.com/w80/{{ strtolower($member->nationality ?? 'fr') }}.png" class="flag-icon" alt="flag">
                </div>
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
