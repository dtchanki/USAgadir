<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Gdm;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Faker\Factory as Faker;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // 1. On récupère les IDs des départements existants
        $deptIds = Department::pluck('id')->toArray();

        // Sécurité : si aucun département n'existe, on en crée un par défaut
        if (empty($deptIds)) {
            $deptIds[] = Department::create(['name' => 'Général'])->id;
        }

        // 2. On récupère les IDs des GDM que tu as déjà insérés
        $gdmIds = Gdm::pluck('id')->toArray();

        if (empty($gdmIds)) {
            $this->command->error("Aucun GDM trouvé en base. Lance d'abord le seeder des GDM !");
            return;
        }

        // Codes pays pour les drapeaux
        $nationalities = ['iv', 'tg', 'bj', 'cm', 'ga', 'cg', 'sn', 'ma', 'fr', 'ng', 'gh', 'cf'];

        // 3. INSERTION MASSIVE (ex: 150 membres supplémentaires)
        $totalToInsert = 150;
        $this->command->info("Début de l'insertion massive de {$totalToInsert} membres...");

        for ($i = 0; $i < $totalToInsert; $i++) {
            Member::create([
                'first_name'    => $faker->firstName(),
                'last_name'     => strtoupper($faker->lastName()),
                'phone'         => '06' . rand(10000000, 99999999),
                'nationality'   => Arr::random($nationalities),
                'department_id' => Arr::random($deptIds),
                'gdm_id'        => Arr::random($gdmIds),
                'is_active'     => true,
            ]);
        }

        $this->command->info("Terminé ! {$totalToInsert} membres ont été répartis dans tes GDM existants.");
    }
}
