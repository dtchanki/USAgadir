<?php

namespace App\Filament\Resources\Events\Pages;

use Carbon\Carbon;
use App\Models\Event;
use Filament\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\Events\EventResource;

class EditEvent extends EditRecord
{
    protected static string $resource = EventResource::class;

    protected static ?string $title = 'Edit Event';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Delete')
                ->requiresConfirmation()
                ->action(function () {
                    $record = $this->record;

                    if ($record->series_id) {
                        Event::query()->where('series_id', $record->series_id)->delete();
                    } else {
                        $record->delete();
                    }

                    $this->redirect($this->getResource()::getUrl('index'));
                }),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $record = $this->record;

        if (blank($record->series_id)) {
            $data['creation_mode'] = 'single';
            return $data;
        }

        $seriesEvents = Event::query()
            ->where('series_id', $record->series_id)
            ->orderBy('starts_at')
            ->orderBy('ends_at')
            ->get();

        if ($seriesEvents->isEmpty()) {
            $data['creation_mode'] = 'single';
            return $data;
        }

        $eventsGroupedByDate = $seriesEvents->groupBy(
            fn (Event $event) => $event->starts_at->toDateString()
        );

        $maxPerDay = $eventsGroupedByDate->map->count()->max();

        if ($maxPerDay > 1) {
            $firstDayEvents = $eventsGroupedByDate->first()->sortBy('starts_at')->values();

            $data['creation_mode'] = 'sunday_service';
            $data['selected_month'] = $seriesEvents->first()->starts_at->month;
            $data['number_of_services'] = $firstDayEvents->count();

            if (isset($firstDayEvents[0])) {
                $data['service_1_start'] = $firstDayEvents[0]->starts_at->format('H:i');
                $data['service_1_end'] = $firstDayEvents[0]->ends_at->format('H:i');
            }

            if (isset($firstDayEvents[1])) {
                $data['service_2_start'] = $firstDayEvents[1]->starts_at->format('H:i');
                $data['service_2_end'] = $firstDayEvents[1]->ends_at->format('H:i');
            }

            if (isset($firstDayEvents[2])) {
                $data['service_3_start'] = $firstDayEvents[2]->starts_at->format('H:i');
                $data['service_3_end'] = $firstDayEvents[2]->ends_at->format('H:i');
            }

            return $data;
        }

        $weekdayNames = $seriesEvents
            ->map(fn (Event $event) => strtolower($event->starts_at->format('l')))
            ->unique()
            ->values();

        if ($weekdayNames->count() === 1) {
            $first = $seriesEvents->first();

            $data['creation_mode'] = 'recurring';
            $data['selected_month_recurring'] = $first->starts_at->month;
            $data['recurring_day'] = strtolower($first->starts_at->format('l'));
            $data['recurring_start'] = $first->starts_at->format('H:i');
            $data['recurring_end'] = $first->ends_at->format('H:i');

            return $data;
        }

        $data['creation_mode'] = 'multi_day';
        $data['date_from'] = $seriesEvents->first()->series_start_date?->toDateString()
            ?? $seriesEvents->first()->starts_at->toDateString();
        $data['date_to'] = $seriesEvents->first()->series_end_date?->toDateString()
            ?? $seriesEvents->last()->starts_at->toDateString();

        $normalDayEvent = $seriesEvents->first(function (Event $event) {
            return ! $event->starts_at->isSaturday();
        });

        if ($normalDayEvent) {
            $data['time_from'] = $normalDayEvent->starts_at->format('H:i');
            $data['time_to'] = $normalDayEvent->ends_at->format('H:i');
        } else {
            $data['time_from'] = $seriesEvents->first()->starts_at->format('H:i');
            $data['time_to'] = $seriesEvents->first()->ends_at->format('H:i');
        }

        $saturdayEvent = $seriesEvents->first(function (Event $event) {
            return $event->starts_at->isSaturday();
        });

        if ($saturdayEvent) {
            $data['saturday_time_from'] = $saturdayEvent->starts_at->format('H:i');
            $data['saturday_time_to'] = $saturdayEvent->ends_at->format('H:i');
        }

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $mode = $data['creation_mode'] ?? 'single';

        return match ($mode) {
            'single' => $this->updateSingleEvent($record, $data),
            'multi_day' => $this->updateMultiDayEvent($record, $data),
            'sunday_service' => $this->updateSundayService($record, $data),
            'recurring' => $this->updateRecurringEvent($record, $data),
            default => throw ValidationException::withMessages([
                'creation_mode' => 'Invalid creation mode selected.',
            ]),
        };
    }

    protected function updateSingleEvent(Model $record, array $data): Model
    {
        unset(
            $data['creation_mode'],
            $data['date_from'],
            $data['date_to'],
            $data['time_from'],
            $data['time_to'],
            $data['saturday_time_from'],
            $data['saturday_time_to'],
            $data['selected_month'],
            $data['number_of_services'],
            $data['service_1_start'],
            $data['service_1_end'],
            $data['service_2_start'],
            $data['service_2_end'],
            $data['service_3_start'],
            $data['service_3_end'],
            $data['selected_month_recurring'],
            $data['recurring_day'],
            $data['recurring_start'],
            $data['recurring_end']
        );

        $record->update([
            ...$data,
            'event_mode' => 'single',
            'service_order' => null,
            'series_id' => null,
            'series_start_date' => null,
            'series_end_date' => null,
        ]);

        return $record;
    }

    protected function updateMultiDayEvent(Model $record, array $data): Model
    {
        $dateFrom = Carbon::parse($data['date_from']);
        $dateTo = Carbon::parse($data['date_to']);

        $defaultStart = $data['time_from'];
        $defaultEnd = $data['time_to'];
        $satStart = $data['saturday_time_from'] ?? null;
        $satEnd = $data['saturday_time_to'] ?? null;

        $payload = [
            'title' => $data['title'],
            'location' => $data['location'] ?? null,
        ];

        $seriesId = $record->series_id ?: Str::uuid()->toString();
        $firstUpdated = null;

        DB::transaction(function () use (
            $seriesId,
            $payload,
            $dateFrom,
            $dateTo,
            $defaultStart,
            $defaultEnd,
            $satStart,
            $satEnd,
            &$firstUpdated
        ) {
            Event::query()->where('series_id', $seriesId)->delete();

            $current = $dateFrom->copy();

            while ($current->lte($dateTo)) {
                if ($current->isSunday()) {
                    $current->addDay();
                    continue;
                }

                if ($current->isSaturday() && ! is_null($satStart) && ! is_null($satEnd)) {
                    $startTime = $satStart;
                    $endTime = $satEnd;
                } else {
                    $startTime = $defaultStart;
                    $endTime = $defaultEnd;
                }

                $startDateTime = Carbon::parse($current->format('Y-m-d') . ' ' . $startTime);
                $endDateTime = Carbon::parse($current->format('Y-m-d') . ' ' . $endTime);

                $event = Event::create([
                    ...$payload,
                    'series_id' => $seriesId,
                    'series_start_date' => $dateFrom->toDateString(),
                    'series_end_date' => $dateTo->toDateString(),
                    'event_mode' => 'multi_day',
                    'service_order' => null,
                    'starts_at' => $startDateTime,
                    'ends_at' => $endDateTime,
                ]);

                if (! $firstUpdated) {
                    $firstUpdated = $event;
                }

                $current->addDay();
            }
        });

        return $firstUpdated ?? Event::latest('id')->firstOrFail();
    }

    protected function updateSundayService(Model $record, array $data): Model
    {
        $month = (int) $data['selected_month'];
        $year = now()->year;
        $numberOfServices = (int) ($data['number_of_services'] ?? 1);

        $payload = [
            'title' => $data['title'],
            'location' => $data['location'] ?? null,
        ];

        $services = [
            1 => ['start' => $data['service_1_start'], 'end' => $data['service_1_end']],
            2 => ['start' => $data['service_2_start'] ?? null, 'end' => $data['service_2_end'] ?? null],
            3 => ['start' => $data['service_3_start'] ?? null, 'end' => $data['service_3_end'] ?? null],
        ];

        $seriesId = $record->series_id ?: Str::uuid()->toString();
        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $firstUpdated = null;

        DB::transaction(function () use (
            $seriesId,
            $payload,
            $startOfMonth,
            $endOfMonth,
            $numberOfServices,
            $services,
            &$firstUpdated
        ) {
            Event::query()->where('series_id', $seriesId)->delete();

            $current = $startOfMonth->copy();

            while ($current->lte($endOfMonth)) {
                if ($current->isSunday()) {
                    for ($i = 1; $i <= $numberOfServices; $i++) {
                        if (empty($services[$i]['start']) || empty($services[$i]['end'])) {
                            continue;
                        }

                        $startDateTime = Carbon::parse($current->format('Y-m-d') . ' ' . $services[$i]['start']);
                        $endDateTime = Carbon::parse($current->format('Y-m-d') . ' ' . $services[$i]['end']);

                        $event = Event::create([
                            'title' => $payload['title'] . ' - Service ' . $i,
                            'location' => $payload['location'],
                            'series_id' => $seriesId,
                            'series_start_date' => $startOfMonth->toDateString(),
                            'series_end_date' => $endOfMonth->toDateString(),
                            'event_mode' => 'sunday_service',
                            'service_order' => $i,
                            'starts_at' => $startDateTime,
                            'ends_at' => $endDateTime,
                        ]);

                        if (! $firstUpdated) {
                            $firstUpdated = $event;
                        }
                    }
                }

                $current->addDay();
            }
        });

        return $firstUpdated ?? Event::latest('id')->firstOrFail();
    }

    protected function updateRecurringEvent(Model $record, array $data): Model
    {
        $month = (int) $data['selected_month_recurring'];
        $year = now()->year;
        $targetDay = strtolower($data['recurring_day']);

        $payload = [
            'title' => $data['title'],
            'location' => $data['location'] ?? null,
        ];

        $seriesId = $record->series_id ?: Str::uuid()->toString();
        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $firstUpdated = null;

        DB::transaction(function () use (
            $seriesId,
            $payload,
            $startOfMonth,
            $endOfMonth,
            $targetDay,
            $data,
            &$firstUpdated
        ) {
            Event::query()->where('series_id', $seriesId)->delete();

            $current = $startOfMonth->copy();

            while ($current->lte($endOfMonth)) {
                if (strtolower($current->format('l')) === $targetDay) {
                    $startDateTime = Carbon::parse($current->format('Y-m-d') . ' ' . $data['recurring_start']);
                    $endDateTime = Carbon::parse($current->format('Y-m-d') . ' ' . $data['recurring_end']);

                    $event = Event::create([
                        'title' => $payload['title'],
                        'location' => $payload['location'],
                        'series_id' => $seriesId,
                        'series_start_date' => $startOfMonth->toDateString(),
                        'series_end_date' => $endOfMonth->toDateString(),
                        'event_mode' => 'recurring',
                        'service_order' => null,
                        'starts_at' => $startDateTime,
                        'ends_at' => $endDateTime,
                    ]);

                    if (! $firstUpdated) {
                        $firstUpdated = $event;
                    }
                }

                $current->addDay();
            }
        });

        return $firstUpdated ?? Event::latest('id')->firstOrFail();
    }
}
