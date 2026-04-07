<x-filament-panels::page>
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold tracking-tight">Configuration</h2>
            <p class="text-sm text-gray-500">
                Manage event settings, categories, types, and schedules.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            <x-filament::section>
                <x-slot name="heading">
                    Event Categories
                </x-slot>

                <p class="text-sm text-gray-600">
                    Manage categories such as Service, Teaching, Seminar, Conference, and Prayer.
                </p>
            </x-filament::section>

            <x-filament::section>
                <x-slot name="heading">
                    Event Types
                </x-slot>

                <p class="text-sm text-gray-600">
                    Manage types like Sunday Service, Teaching, Prayer and Healing, and more.
                </p>
            </x-filament::section>

            <x-filament::section>
                <x-slot name="heading">
                    Event Schedules
                </x-slot>

                <p class="text-sm text-gray-600">
                    Configure recurring schedules like first service, second service, or weekly meetings.
                </p>
            </x-filament::section>
        </div>
    </div>
</x-filament-panels::page>
