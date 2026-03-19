<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;
use App\Models\Event;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;

class DemoAttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create();
        $members = Member::all();

        if ($members->isEmpty()) {
            $members = Member::factory(50)->create();
        }

        $this->command->info("Génération des événements (Dimanches, Jeudis, Vendredis + Semaines de prière)...");

        // On boucle sur les 12 dernières semaines
        for ($i = 0; $i < 12; $i++) {
            $currentWeek = Carbon::now()->subWeeks($i)->startOfWeek();

            // 1. Déterminer les jours d'événements pour cette semaine
            $daysToSeed = [0, 4, 5]; // 0=Dimanche, 4=Jeudi, 5=Vendredi (Carbon index)

            // Une semaine sur quatre, c'est une "Semaine de Prière" (Lundi au Vendredi)
            $isPrayerWeek = ($i % 4 === 0);
            if ($isPrayerWeek) {
                $daysToSeed = [0, 1, 2, 3, 4, 5]; // Dimanche + Lun-Ven
            }

            foreach ($daysToSeed as $dayIndex) {
                $eventDate = $currentWeek->copy()->addDays($dayIndex)->setTime(18, 30);

                // Titre dynamique selon le jour
                $title = match($dayIndex) {
                    0 => 'Sunday Service',
                    1, 2, 3 => 'Prayer Week - Day ' . $dayIndex,
                    4 => 'Thursday Bible Study',
                    5 => 'Friday Night Prayer',
                    default => 'Meeting',
                };

                $event = Event::create([
                    'user_id' => $user->id,
                    'title' => $title,
                    'starts_at' => $eventDate,
                    'ends_at' => $eventDate->copy()->addHours(2),
                    'created_at' => $eventDate,
                ]);

                // Simulation d'affluence : Le dimanche il y a plus de monde
                $minPercent = ($dayIndex === 0) ? 0.7 : 0.3;
                $maxPercent = ($dayIndex === 0) ? 0.95 : 0.6;

                $presenceCount = rand(
                    floor($members->count() * $minPercent),
                    floor($members->count() * $maxPercent)
                );

                $presentMembers = $members->random($presenceCount);

                foreach ($presentMembers as $member) {
                    Attendance::create([
                        'member_id' => $member->id,
                        'event_id'  => $event->id,
                        'date'      => $eventDate->format('Y-m-d'),
                        'created_at' => $eventDate,
                    ]);
                }
            }
        }

        $this->command->info("Terminé ! Les données reflètent maintenant vos semaines normales et de prière.");
    }
}
