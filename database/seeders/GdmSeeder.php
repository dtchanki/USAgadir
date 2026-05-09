<?php

namespace Database\Seeders;

use App\Models\Gdm;
use Illuminate\Database\Seeder;

class GdmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gdms = [
            ['name' => 'RUBEN', 'neighborhood' => 'Jet Sakan'],
            ['name' => 'NEPHTALI', 'neighborhood' => 'Salam 2'],
            ['name' => 'SIMÉON', 'neighborhood' => 'Dakhla'],
            ['name' => 'JUDA', 'neighborhood' => 'Hay Mohammedia'],
            ['name' => 'DAN', 'neighborhood' => 'Souk'],
            ['name' => 'LÉVI', 'neighborhood' => 'Tilila'],
            ['name' => 'ISSACAR', 'neighborhood' => 'Tilila'],
            ['name' => 'ÉMERAUDE', 'neighborhood' => 'Tilila'],
            ['name' => 'ZABULON', 'neighborhood' => 'Tilila'],
            ['name' => 'GAD', 'neighborhood' => 'El Houda'],
            ['name' => 'CALCÉDOINE', 'neighborhood' => 'Farah'],
            ['name' => 'ASER', 'neighborhood' => 'Al Wid'],
        ];

        foreach ($gdms as $gdm) {
            Gdm::updateOrCreate(
                ['name' => $gdm['name']], 
                ['neighborhood' => $gdm['neighborhood']]
            );
        }
    }
}