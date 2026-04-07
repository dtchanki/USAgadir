<x-filament-panels::page>
    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                    <th class="text-left px-4 py-3">Event</th>
                    <th class="text-left px-4 py-3">Type</th>
                    <th class="text-left px-4 py-3">Date</th>
                    <th class="text-left px-4 py-3">Attendance</th>
                    <th class="text-left px-4 py-3">Rate</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\App\Models\Event::orderBy('starts_at', 'desc')->get() as $event)
                    <tr class="border-t border-gray-100 dark:border-gray-800">
                        <td class="px-4 py-3">{{ $event->title }}</td>
                        <td class="px-4 py-3">{{ $event->mode_label }}</td>
                        <td class="px-4 py-3">{{ $event->starts_at?->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3">{{ $event->attendance_count }}</td>
                        <td class="px-4 py-3">{{ $event->participation_rate }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
