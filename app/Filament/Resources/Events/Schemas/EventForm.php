<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\DateTimePicker;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Select::make('creation_mode')
                ->label('Creation Mode')
                ->options([
                    'single' => 'Single Event',
                    'multi_day' => 'Multi-Day Event',
                    'sunday_service' => 'Sunday Service',
                    'recurring' => 'Recurring Event',
                ])
                ->default('single')
                ->native(false)
                ->live()
                ->required(),

            Grid::make(2)->schema([
                TextInput::make('title')
                    ->label('Event Title')
                    ->required()
                    ->maxLength(255),

                TextInput::make('location')
                    ->label('Location')
                    ->maxLength(255),
            ]),

            // SINGLE EVENT
            Grid::make(2)->schema([
                DateTimePicker::make('starts_at')
                    ->label('Starts At')
                    ->required(fn (Get $get) => $get('creation_mode') === 'single')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'single')
                    ->native(false)
                    ->seconds(false)
                    ->displayFormat('d/m/Y H:i'),

                DateTimePicker::make('ends_at')
                    ->label('Ends At')
                    ->required(fn (Get $get) => $get('creation_mode') === 'single')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'single')
                    ->native(false)
                    ->seconds(false)
                    ->displayFormat('d/m/Y H:i'),
            ]),

            // MULTI-DAY EVENT
            Grid::make(2)->schema([
                DatePicker::make('date_from')
                    ->label('Start Date')
                    ->required(fn (Get $get) => $get('creation_mode') === 'multi_day')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'multi_day')
                    ->native(false)
                    ->displayFormat('d/m/Y'),

                DatePicker::make('date_to')
                    ->label('End Date')
                    ->required(fn (Get $get) => $get('creation_mode') === 'multi_day')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'multi_day')
                    ->native(false)
                    ->displayFormat('d/m/Y'),

                TimePicker::make('time_from')
                    ->label('Default Start Time')
                    ->required(fn (Get $get) => $get('creation_mode') === 'multi_day')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'multi_day')
                    ->seconds(false),

                TimePicker::make('time_to')
                    ->label('Default End Time')
                    ->required(fn (Get $get) => $get('creation_mode') === 'multi_day')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'multi_day')
                    ->seconds(false),

                TimePicker::make('saturday_time_from')
                    ->label('Saturday Start Time')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'multi_day')
                    ->seconds(false),

                TimePicker::make('saturday_time_to')
                    ->label('Saturday End Time')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'multi_day')
                    ->seconds(false),
            ]),

            // SUNDAY SERVICE
            Grid::make(2)->schema([
                Select::make('selected_month')
                    ->label('Month')
                    ->options([
                        1 => 'January',
                        2 => 'February',
                        3 => 'March',
                        4 => 'April',
                        5 => 'May',
                        6 => 'June',
                        7 => 'July',
                        8 => 'August',
                        9 => 'September',
                        10 => 'October',
                        11 => 'November',
                        12 => 'December',
                    ])
                    ->required(fn (Get $get) => $get('creation_mode') === 'sunday_service')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'sunday_service')
                    ->native(false),

                Select::make('number_of_services')
                    ->label('Number of Services')
                    ->options([
                        1 => '1 Service',
                        2 => '2 Services',
                        3 => '3 Services',
                    ])
                    ->default(1)
                    ->required(fn (Get $get) => $get('creation_mode') === 'sunday_service')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'sunday_service')
                    ->native(false)
                    ->live(),
            ]),

            Grid::make(2)->schema([
                TimePicker::make('service_1_start')
                    ->label('1st Service Start')
                    ->required(fn (Get $get) => $get('creation_mode') === 'sunday_service')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'sunday_service')
                    ->seconds(false),

                TimePicker::make('service_1_end')
                    ->label('1st Service End')
                    ->required(fn (Get $get) => $get('creation_mode') === 'sunday_service')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'sunday_service')
                    ->seconds(false),

                TimePicker::make('service_2_start')
                    ->label('2nd Service Start')
                    ->required(fn (Get $get) => $get('creation_mode') === 'sunday_service' && (int) $get('number_of_services') >= 2)
                    ->visible(fn (Get $get) => $get('creation_mode') === 'sunday_service' && (int) $get('number_of_services') >= 2)
                    ->seconds(false),

                TimePicker::make('service_2_end')
                    ->label('2nd Service End')
                    ->required(fn (Get $get) => $get('creation_mode') === 'sunday_service' && (int) $get('number_of_services') >= 2)
                    ->visible(fn (Get $get) => $get('creation_mode') === 'sunday_service' && (int) $get('number_of_services') >= 2)
                    ->seconds(false),

                TimePicker::make('service_3_start')
                    ->label('3rd Service Start')
                    ->required(fn (Get $get) => $get('creation_mode') === 'sunday_service' && (int) $get('number_of_services') >= 3)
                    ->visible(fn (Get $get) => $get('creation_mode') === 'sunday_service' && (int) $get('number_of_services') >= 3)
                    ->seconds(false),

                TimePicker::make('service_3_end')
                    ->label('3rd Service End')
                    ->required(fn (Get $get) => $get('creation_mode') === 'sunday_service' && (int) $get('number_of_services') >= 3)
                    ->visible(fn (Get $get) => $get('creation_mode') === 'sunday_service' && (int) $get('number_of_services') >= 3)
                    ->seconds(false),
            ]),

            // RECURRING EVENT
            Grid::make(2)->schema([
                Select::make('selected_month_recurring')
                    ->label('Month')
                    ->options([
                        1 => 'January',
                        2 => 'February',
                        3 => 'March',
                        4 => 'April',
                        5 => 'May',
                        6 => 'June',
                        7 => 'July',
                        8 => 'August',
                        9 => 'September',
                        10 => 'October',
                        11 => 'November',
                        12 => 'December',
                    ])
                    ->required(fn (Get $get) => $get('creation_mode') === 'recurring')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'recurring')
                    ->native(false),

                Select::make('recurring_day')
                    ->label('Recurring Day')
                    ->options([
                        'monday' => 'Monday',
                        'tuesday' => 'Tuesday',
                        'wednesday' => 'Wednesday',
                        'thursday' => 'Thursday',
                        'friday' => 'Friday',
                        'saturday' => 'Saturday',
                        'sunday' => 'Sunday',
                    ])
                    ->required(fn (Get $get) => $get('creation_mode') === 'recurring')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'recurring')
                    ->native(false),

                TimePicker::make('recurring_start')
                    ->label('Start Time')
                    ->required(fn (Get $get) => $get('creation_mode') === 'recurring')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'recurring')
                    ->seconds(false),

                TimePicker::make('recurring_end')
                    ->label('End Time')
                    ->required(fn (Get $get) => $get('creation_mode') === 'recurring')
                    ->visible(fn (Get $get) => $get('creation_mode') === 'recurring')
                    ->seconds(false),
            ]),
        ]);
    }
}
