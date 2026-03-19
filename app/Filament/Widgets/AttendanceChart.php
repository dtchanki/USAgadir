<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceChart extends ChartWidget
{
    protected static ?int $sort = 2;
    protected ?string $heading = 'Weekly Attendance';
    protected string $color = 'success';

    // Le filtre par défaut est la semaine actuelle ('0' = cette semaine)
    public ?string $filter = '0';

    protected function getFilters(): ?array
    {
        return [
            '0' => 'Current Week',
            '-1' => 'Last Week',
            '-2' => '2 Weeks Ago',
            '-3' => '3 Weeks Ago',
            '-4' => 'Last Month',
        ];
    }

    protected function getData(): array
    {
        $weeksOffset = (int) $this->filter;

        // 1. Définir le début (Dimanche) et la fin (Samedi) de la semaine sélectionnée
        $startOfWeek = now()->addWeeks($weeksOffset)->startOfWeek(Carbon::SUNDAY);
        $endOfWeek = $startOfWeek->copy()->endOfWeek(Carbon::SATURDAY);

        // 2. Récupérer les présences réelles groupées par jour pour cette période
        $results = Attendance::query()
            ->select(
                DB::raw('DATE(created_at) as date_label'),
                DB::raw('count(*) as aggregate')
            )
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->groupBy('date_label')
            ->pluck('aggregate', 'date_label');

        // 3. Construire les 7 jours de la semaine (Dimanche -> Samedi)
        $data = [];
        $labels = [];
        $current = $startOfWeek->copy();

        for ($i = 0; $i < 7; $i++) {
            $dateString = $current->format('Y-m-d');

            $data[] = $results->get($dateString, 0); // Si pas de données, on met 0

            // Label : Nom du jour + Date (ex: "Sun 01")
            $labels[] = $current->format('D d');

            $current->addDay();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Attendees',
                    'data' => $data,
                    'fill' => 'start',
                    'tension' => 0.4,
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'borderColor' => '#10b981',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
