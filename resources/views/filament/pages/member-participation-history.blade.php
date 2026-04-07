<x-filament-panels::page>
    <div class="space-y-6">

        {{-- FILTERS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Search member</label>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="First name or last name"
                    class="w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Month</label>
                <select wire:model.live="selectedMonth"
                    class="w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">All months</option>
                    @foreach($this->getMonths() as $monthValue => $monthLabel)
                        <option value="{{ $monthValue }}">{{ $monthLabel }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Year</label>
                <select wire:model.live="selectedYear"
                    class="w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">All years</option>
                    @foreach($this->getYears() as $yearValue => $yearLabel)
                        <option value="{{ $yearValue }}">{{ $yearLabel }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Event type</label>
                <select wire:model.live="selectedType"
                    class="w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    @foreach($this->getEventTypes() as $typeValue => $typeLabel)
                        <option value="{{ $typeValue }}">{{ $typeLabel }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- MEMBER GRID --}}

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5">
            @forelse($this->memberCards as $card)
                @php
                    $member = $card['member'];
                    $firstInitial = mb_substr($member->first_name ?? '', 0, 1);
                    $lastInitial = mb_substr($member->last_name ?? '', 0, 1);
                @endphp

                <div
                    class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
                    <div class="p-5 text-center">
                        <div class="initials-circle">
                            {{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}
                        </div>

                        <div class="text-2xl font-bold text-green-600 dark:text-green-400 mb-1">
                            {{ $card['global_rate'] }}%
                        </div>

                        <div class="text-lg font-bold text-gray-900 dark:text-white leading-tight">
                            {{ $member->first_name }}
                        </div>

                        <div class="text-sm uppercase tracking-wide text-gray-500 dark:text-gray-400 mb-3">
                            {{ $member->last_name }}
                        </div>

                        @if(!empty($member->nationality))
                            <div class="flex justify-center mb-4">
                                <img src="https://flagcdn.com/w80/{{ strtolower($member->nationality) }}.png"
                                    class="h-4 w-auto rounded-sm shadow-sm" alt="flag">
                            </div>
                        @endif

                        <div class="text-xs text-gray-500 dark:text-gray-400 mb-4">
                            {{ $card['total_attended'] }} / {{ $card['total_events'] }} activities
                        </div>
                    </div>
                    {{-- MEMBER GRID
                    <div class="border-t border-gray-100 dark:border-gray-800 px-4 py-4 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500 dark:text-gray-400">Single Event</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $card['single_rate'] }}%</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500 dark:text-gray-400">Multi-Day</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $card['multi_day_rate'] }}%</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500 dark:text-gray-400">Sunday Service</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $card['sunday_rate'] }}%</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500 dark:text-gray-400">Recurring</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $card['recurring_rate'] }}%</span>
                        </div>
                    </div>--}}
                </div>
            @empty
                <div
                    class="col-span-full rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 p-8 text-center text-gray-500 dark:text-gray-400">
                    No member found.
                </div>
            @endforelse
        </div>
    </div>
</x-filament-panels::page>