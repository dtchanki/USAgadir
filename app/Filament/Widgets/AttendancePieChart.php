<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Member;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class AttendancePieChart extends ChartWidget
{
    protected static ?int $sort = 2;
    protected ?string $heading = 'Attendance Ratio';
    public ?string $filter = '0';

    protected function getFilters(): ?array
    {
        return Event::where('starts_at', '<=', now())
            ->orderBy('starts_at', 'desc')
            ->limit(5)
            ->get()
            ->mapWithKeys(fn ($event, $index) => [
                (string) $index => $event->title . ' (' . Carbon::parse($event->starts_at)->format('d/m') . ')'
            ])
            ->toArray();
    }

    protected function getData(): array
    {
        $eventIndex = (int) $this->filter;
        $event = Event::where('starts_at', '<=', now())->orderBy('starts_at', 'desc')->skip($eventIndex)->first();

        if (!$event) {
            return ['datasets' => [['data' => [0, 1], 'backgroundColor' => ['#22c55e', '#ef4444']]], 'labels' => ['Present', 'Absent']];
        }

        $present = Attendance::where('event_id', $event->id)->count();
        $total = Member::count();
        $absent = max(0, $total - $present);

        return [
            'datasets' => [
                [
                    'label' => 'Attendance',
                    'data' => [$present, $absent],
                    'backgroundColor' => ['#22c55e', '#ef4444'],
                    'cutout' => '80%', // Centre bien vide pour le texte
                    'borderRadius' => 5,
                ],
            ],
            'labels' => ['Present', 'Absent'],
            // On passe les variables au JS via les métadonnées du dataset si besoin,
            // mais ici on va les récupérer directement des données.
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
            // Configuration pour centrer le texte via l'API Chart.js
            'elements' => [
                'center' => [
                    'text' => 'Calculé en JS...',
                ],
            ],
        ];
    }

    // Pour afficher le texte "12/30", le plus simple dans Filament sans JS complexe
    // est d'utiliser la description du widget ou un sous-titre.

    public function getDescription(): ?string
    {
        $eventIndex = (int) $this->filter;
        $event = Event::where('starts_at', '<=', now())->orderBy('starts_at', 'desc')->skip($eventIndex)->first();

        if (!$event) return null;

        $present = Attendance::where('event_id', $event->id)->count();
        $total = Member::count();

        return "Status: {$present} present / {$total} total members";
    }
}
