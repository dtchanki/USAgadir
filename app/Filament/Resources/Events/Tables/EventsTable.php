<?php

namespace App\Filament\Resources\Events\Tables;

use App\Models\Event;
use Carbon\Carbon;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Illuminate\Database\Eloquent\Builder;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(
                Event::query()
                    ->where(function (Builder $query) {
                        $query
                            ->whereNull('series_id')
                            ->orWhereIn('id', function ($subQuery) {
                                $subQuery->from('events as grouped_events')
                                    ->selectRaw('MIN(id)')
                                    ->whereNotNull('series_id')
                                    ->groupBy('series_id');
                            });
                    })
                    ->orderBy('starts_at', 'asc')
            )
            ->columns([
                Split::make([
                    Stack::make([
                        TextColumn::make('title')
                            ->weight('bold')
                            ->size('lg')
                            ->searchable(),

                        TextColumn::make('location')
                            ->icon('heroicon-o-map-pin')
                            ->color('success')
                            ->size('sm')
                            ->placeholder('No location'),

                        TextColumn::make('date_range')
                            ->label('Date')
                            ->state(function (Event $record): string {
                                if ($record->series_id) {
                                    $seriesEvents = Event::query()
                                        ->where('series_id', $record->series_id)
                                        ->orderBy('starts_at')
                                        ->orderBy('ends_at')
                                        ->get();

                                    if ($seriesEvents->isEmpty()) {
                                        return '--';
                                    }

                                    $start = $seriesEvents->first()->starts_at->copy();
                                    $end = $seriesEvents->last()->starts_at->copy();

                                    // Si la série commence un lundi, on affiche le dimanche précédent
                                    if ($start->isMonday()) {
                                        $start->subDay();
                                    }

                                    // Si la série finit un samedi, on affiche le dimanche suivant
                                    if ($end->isSaturday()) {
                                        $end->addDay();
                                    }

                                    $startFormatted = $start->format('d F Y');
                                    $endFormatted = $end->format('d F Y');

                                    return $startFormatted === $endFormatted
                                        ? $startFormatted
                                        : "{$startFormatted} - {$endFormatted}";
                                }

                                return $record->starts_at?->format('d F Y') ?? '--';
                            })
                            ->icon('heroicon-o-calendar')
                            ->color('gray')
                            ->size('xs'),

                        TextColumn::make('time_range')
                            ->label('Time')
                            ->state(function (Event $record): string {
                                if ($record->series_id) {
                                    $seriesEvents = Event::query()
                                        ->where('series_id', $record->series_id)
                                        ->orderBy('starts_at')
                                        ->orderBy('ends_at')
                                        ->get();

                                    if ($seriesEvents->isEmpty()) {
                                        return '--:-- - --:--';
                                    }

                                    $firstStart = $seriesEvents->first()->starts_at;
                                    $lastEnd = $seriesEvents->last()->ends_at;

                                    $start = $firstStart ? Carbon::parse($firstStart)->format('H:i') : '--:--';
                                    $end = $lastEnd ? Carbon::parse($lastEnd)->format('H:i') : '--:--';

                                    return "{$start} - {$end}";
                                }

                                $start = $record->starts_at?->format('H:i') ?? '--:--';
                                $end = $record->ends_at?->format('H:i') ?? '--:--';

                                return "{$start} - {$end}";
                            })
                            ->icon('heroicon-o-clock')
                            ->color('gray')
                            ->size('xs'),

                        TextColumn::make('event_mode')
                            ->label('Mode')
                            ->badge()
                            ->color(fn (Event $record): string => $record->series_id ? 'warning' : 'success')
                            ->state(fn (Event $record): string => $record->series_id ? 'Multi-Day' : 'Single Event'),
                    ])->space(3),
                ]),
            ])
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
