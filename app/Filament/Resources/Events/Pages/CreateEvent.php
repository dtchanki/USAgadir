<?php

namespace App\Filament\Resources\Events\Pages;

use Carbon\Carbon;
use App\Models\Event;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Events\EventResource;

class CreateEvent extends CreateRecord
{
    protected static string $resource = EventResource::class;

    protected static bool $canCreateAnother = false;

    public function mount(): void
    {
        parent::mount();

        if (request()->has('date')) {
            $date = Carbon::parse(request('date'));

            $this->form->fill([
                'creation_mode' => 'single',
                'starts_at' => $date->copy()->setTime(9, 0),
                'ends_at' => $date->copy()->setTime(11, 0),
            ]);
        }
    }

    protected function handleRecordCreation(array $data): Model
    {
        $mode = $data['creation_mode'] ?? 'single';

        return match ($mode) {
            'single' => $this->createSingleEvent($data),
            'multi_day' => $this->createMultiDayEvent($data),
            'sunday_service' => $this->createSundayService($data),
            'recurring' => $this->createRecurringEvent($data),
            default => throw ValidationException::withMessages([
                'creation_mode' => 'Invalid creation mode selected.',
            ]),
        };
    }

    protected function createSingleEvent(array $data): Model
    {
        if (empty($data['starts_at']) || empty($data['ends_at'])) {
            throw ValidationException::withMessages([
                'starts_at' => 'Start date and time are required.',
                'ends_at' => 'End date and time are required.',
            ]);
        }

        $startsAt = Carbon::parse($data['starts_at']);
        $endsAt = Carbon::parse($data['ends_at']);

        if ($endsAt->lte($startsAt)) {
            throw ValidationException::withMessages([
                'ends_at' => 'End date and time must be after start date and time.',
            ]);
        }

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

        return Event::create([
            ...$data,
            'event_mode' => 'single',
            'service_order' => null,
            'series_id' => null,
            'series_start_date' => null,
            'series_end_date' => null,
        ]);
    }

    protected function createMultiDayEvent(array $data): Model
    {
        if (
            empty($data['date_from']) ||
            empty($data['date_to']) ||
            empty($data['time_from']) ||
            empty($data['time_to'])
        ) {
            throw ValidationException::withMessages([
                'date_from' => 'Start date is required.',
                'date_to' => 'End date is required.',
                'time_from' => 'Start time is required.',
                'time_to' => 'End time is required.',
            ]);
        }

        $dateFrom = Carbon::parse($data['date_from']);
        $dateTo = Carbon::parse($data['date_to']);

        if ($dateTo->lt($dateFrom)) {
            throw ValidationException::withMessages([
                'date_to' => 'End date must be after or equal to start date.',
            ]);
        }

        $defaultStart = $data['time_from'];
        $defaultEnd = $data['time_to'];
        $saturdayStart = $data['saturday_time_from'] ?? null;
        $saturdayEnd = $data['saturday_time_to'] ?? null;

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
            $data['recurring_end'],
            $data['starts_at'],
            $data['ends_at']
        );

        $seriesId = Str::uuid()->toString();
        $firstCreatedEvent = null;

        DB::transaction(function () use (
            $data,
            $dateFrom,
            $dateTo,
            $defaultStart,
            $defaultEnd,
            $saturdayStart,
            $saturdayEnd,
            $seriesId,
            &$firstCreatedEvent
        ) {
            $currentDate = $dateFrom->copy();

            while ($currentDate->lte($dateTo)) {
                if ($currentDate->isSunday()) {
                    $currentDate->addDay();
                    continue;
                }

                if (
                    $currentDate->isSaturday() &&
                    ! empty($saturdayStart) &&
                    ! empty($saturdayEnd)
                ) {
                    $startTime = $saturdayStart;
                    $endTime = $saturdayEnd;
                } else {
                    $startTime = $defaultStart;
                    $endTime = $defaultEnd;
                }

                $startDateTime = Carbon::parse($currentDate->format('Y-m-d') . ' ' . $startTime);
                $endDateTime = Carbon::parse($currentDate->format('Y-m-d') . ' ' . $endTime);

                if ($endDateTime->lte($startDateTime)) {
                    throw ValidationException::withMessages([
                        'time_to' => 'End time must be after start time.',
                    ]);
                }

                $event = Event::create([
                    ...$data,
                    'series_id' => $seriesId,
                    'series_start_date' => $dateFrom->toDateString(),
                    'series_end_date' => $dateTo->toDateString(),
                    'event_mode' => 'multi_day',
                    'service_order' => null,
                    'starts_at' => $startDateTime,
                    'ends_at' => $endDateTime,
                ]);

                if (! $firstCreatedEvent) {
                    $firstCreatedEvent = $event;
                }

                $currentDate->addDay();
            }
        });

        return $firstCreatedEvent ?? Event::latest('id')->firstOrFail();
    }

    protected function createSundayService(array $data): Model
    {
        if (empty($data['selected_month'])) {
            throw ValidationException::withMessages([
                'selected_month' => 'Month is required.',
            ]);
        }

        $month = (int) $data['selected_month'];
        $year = now()->year;
        $seriesId = Str::uuid()->toString();

        $title = $data['title'];
        $location = $data['location'] ?? null;
        $numberOfServices = (int) ($data['number_of_services'] ?? 1);

        if (empty($data['service_1_start']) || empty($data['service_1_end'])) {
            throw ValidationException::withMessages([
                'service_1_start' => '1st service start time is required.',
                'service_1_end' => '1st service end time is required.',
            ]);
        }

        if ($numberOfServices >= 2 && (empty($data['service_2_start']) || empty($data['service_2_end']))) {
            throw ValidationException::withMessages([
                'service_2_start' => '2nd service start time is required.',
                'service_2_end' => '2nd service end time is required.',
            ]);
        }

        if ($numberOfServices >= 3 && (empty($data['service_3_start']) || empty($data['service_3_end']))) {
            throw ValidationException::withMessages([
                'service_3_start' => '3rd service start time is required.',
                'service_3_end' => '3rd service end time is required.',
            ]);
        }

        $services = [
            1 => ['start' => $data['service_1_start'], 'end' => $data['service_1_end']],
            2 => ['start' => $data['service_2_start'] ?? null, 'end' => $data['service_2_end'] ?? null],
            3 => ['start' => $data['service_3_start'] ?? null, 'end' => $data['service_3_end'] ?? null],
        ];

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $firstCreatedEvent = null;

        DB::transaction(function () use (
            $startOfMonth,
            $endOfMonth,
            $numberOfServices,
            $services,
            $seriesId,
            $title,
            $location,
            &$firstCreatedEvent
        ) {
            $currentDate = $startOfMonth->copy();

            while ($currentDate->lte($endOfMonth)) {
                if ($currentDate->dayOfWeek === Carbon::SUNDAY) {
                    for ($i = 1; $i <= $numberOfServices; $i++) {
                        if (empty($services[$i]['start']) || empty($services[$i]['end'])) {
                            continue;
                        }

                        $startDateTime = Carbon::parse($currentDate->format('Y-m-d') . ' ' . $services[$i]['start']);
                        $endDateTime = Carbon::parse($currentDate->format('Y-m-d') . ' ' . $services[$i]['end']);

                        if ($endDateTime->lte($startDateTime)) {
                            throw ValidationException::withMessages([
                                'service_' . $i . '_end' => 'End time must be after start time for service ' . $i . '.',
                            ]);
                        }

                        $event = Event::create([
                            'title' => $title . ' - Service ' . $i,
                            'starts_at' => $startDateTime,
                            'ends_at' => $endDateTime,
                            'location' => $location,
                            'series_id' => $seriesId,
                            'series_start_date' => $startOfMonth->toDateString(),
                            'series_end_date' => $endOfMonth->toDateString(),
                            'event_mode' => 'sunday_service',
                            'service_order' => $i,
                        ]);

                        if (! $firstCreatedEvent) {
                            $firstCreatedEvent = $event;
                        }
                    }
                }

                $currentDate->addDay();
            }
        });

        return $firstCreatedEvent ?? Event::latest('id')->firstOrFail();
    }

    protected function createRecurringEvent(array $data): Model
    {
        if (
            empty($data['selected_month_recurring']) ||
            empty($data['recurring_day']) ||
            empty($data['recurring_start']) ||
            empty($data['recurring_end'])
        ) {
            throw ValidationException::withMessages([
                'selected_month_recurring' => 'Month is required.',
                'recurring_day' => 'Recurring day is required.',
                'recurring_start' => 'Start time is required.',
                'recurring_end' => 'End time is required.',
            ]);
        }

        $month = (int) $data['selected_month_recurring'];
        $year = now()->year;
        $seriesId = Str::uuid()->toString();

        $title = $data['title'];
        $location = $data['location'] ?? null;
        $targetDay = strtolower($data['recurring_day']);

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $firstCreatedEvent = null;

        DB::transaction(function () use (
            $startOfMonth,
            $endOfMonth,
            $targetDay,
            $data,
            $seriesId,
            $title,
            $location,
            &$firstCreatedEvent
        ) {
            $currentDate = $startOfMonth->copy();

            while ($currentDate->lte($endOfMonth)) {
                if (strtolower($currentDate->format('l')) === $targetDay) {
                    $startDateTime = Carbon::parse($currentDate->format('Y-m-d') . ' ' . $data['recurring_start']);
                    $endDateTime = Carbon::parse($currentDate->format('Y-m-d') . ' ' . $data['recurring_end']);

                    if ($endDateTime->lte($startDateTime)) {
                        throw ValidationException::withMessages([
                            'recurring_end' => 'End time must be after start time.',
                        ]);
                    }

                    $event = Event::create([
                        'title' => $title,
                        'starts_at' => $startDateTime,
                        'ends_at' => $endDateTime,
                        'location' => $location,
                        'series_id' => $seriesId,
                        'series_start_date' => $startOfMonth->toDateString(),
                        'series_end_date' => $endOfMonth->toDateString(),
                        'event_mode' => 'recurring',
                        'service_order' => null,
                    ]);

                    if (! $firstCreatedEvent) {
                        $firstCreatedEvent = $event;
                    }
                }

                $currentDate->addDay();
            }
        });

        return $firstCreatedEvent ?? Event::latest('id')->firstOrFail();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
