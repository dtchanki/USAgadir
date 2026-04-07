<x-filament-panels::page>
    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="attendance-header flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

            <div class="present-badge inline-flex items-center px-4 py-2 text-white font-bold shadow">
                <span class="text-xl mr-2">{{ count($presentMembers) }}</span>
                Presents
            </div>

            <div class="event-info-pill flex flex-wrap items-center gap-4 px-5 py-4 shadow">
                @if($activeEvent)
                    <div class="event-detail-item flex items-center gap-3">
                        <div class="flex flex-col">
                            <span class="font-semibold">
                                {{ $activeEvent->title }}
                            </span>
                        </div>
                    </div>

                    <div class="hidden md:block h-10 w-px bg-white/20"></div>

                    <div class="event-detail-item flex items-center gap-3">
                        <div class="flex flex-col">
                            <span class="font-semibold">
                                {{ \Carbon\Carbon::parse($activeEvent->starts_at)->format('d M Y') }}
                            </span>
                        </div>
                    </div>

                    <div class="hidden md:block h-10 w-px bg-white/20"></div>

                    <div class="event-detail-item flex items-center gap-3">
                        <x-heroicon-m-clock class="w-5 h-5 opacity-80" />
                        <div class="flex flex-col">
                            <span class="font-semibold">
                                {{ \Carbon\Carbon::parse($activeEvent->starts_at)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($activeEvent->ends_at)->format('H:i') }}
                            </span>
                        </div>
                    </div>
                @else
                    <span class="text-xs font-bold uppercase">
                        No Event Selected
                    </span>
                @endif
            </div>

            {{-- 🔥 BOUTON AMÉLIORÉ --}}
            <x-filament::button wire:click="saveAttendance" wire:loading.attr="disabled" wire:target="saveAttendance"
                icon="heroicon-m-check-badge" size="lg"
                class="rounded-full shadow-lg hover:scale-105 transition-transform">
                <span wire:loading.remove wire:target="saveAttendance">
                    Save
                </span>

                <span wire:loading wire:target="saveAttendance">
                    Saving...
                </span>
                
            </x-filament::button>
        </div>

        {{-- SEARCH --}}
        <div class="max-w-md">
            <x-filament::input.wrapper>
                <x-filament::input type="text" wire:model.live.debounce.300ms="search" placeholder="Search Member..." />
            </x-filament::input.wrapper>
        </div>

        {{-- SERVICES SUMMARY --}}
        @if(count($serviceSummary))
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-2">
                @foreach($serviceSummary as $service)
                    <div class="rounded-2xl border bg-white dark:bg-gray-900 p-4 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-bold uppercase text-gray-500 dark:text-gray-400">
                                {{ $service['label'] }}
                            </span>

                            @if($service['is_current'])
                                <span class="text-xs px-2 py-1 rounded-full bg-primary-600 text-white">
                                    Current
                                </span>
                            @endif
                        </div>

                        <div class="text-lg font-bold text-gray-900 dark:text-white">
                            {{ $service['count'] }} Presents
                        </div>
                    </div>
                @endforeach

                <div class="rounded-2xl border bg-green-50 dark:bg-green-900 p-4 shadow-sm">
                    <div class="text-sm font-bold uppercase text-green-700 dark:text-green-300 mb-2">
                        Total
                    </div>

                    <div class="text-2xl font-extrabold text-green-700 dark:text-green-300">
                        {{ $uniqueSundayTotal }}
                    </div>
                </div>
            </div>
        @endif

        {{-- MEMBERS GRID --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5">
            @foreach($members as $member)
                @php
                    $isPresent = in_array($member->id, $presentMembers, true);
                    $isLocked = in_array($member->id, $lockedMembers ?? [], true);
                    $isRed = in_array($member->id, $redMembers ?? [], true);
                @endphp

                <div @if(!$isLocked) wire:click="togglePresence({{ $member->id }})" @endif class="member-card flex flex-col items-center justify-between h-[220px] p-5 text-center

                        {{ $isPresent ? 'is-present' : '' }}
                        {{ $isLocked ? 'is-locked' : '' }}
                        {{ (!$isPresent && !$isLocked && $isRed) ? 'is-red' : '' }}

                        {{ $isLocked ? 'cursor-not-allowed opacity-70' : 'cursor-pointer' }}
                    ">

                    {{-- INITIALS --}}
                    <div class="initials-circle">
                        {{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}
                    </div>

                    {{-- NAME --}}
                    <div>
                        <span class="block text-lg font-bold">
                            {{ $member->first_name }}
                        </span>
                        <span class="block text-xs uppercase opacity-60">
                            {{ $member->last_name }}
                        </span>
                    </div>

                    {{-- FLAG --}}
                    <div>
                        <img src="https://flagcdn.com/w80/{{ strtolower($member->nationality ?? 'fr') }}.png"
                            class="flag-icon" alt="flag">
                    </div>

                </div>
            @endforeach
        </div>

    </div>
</x-filament-panels::page>