<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Votre liste spécifique de départements
        $departments = [
            ['name' => 'Prayer'],
            ['name' => 'Welcome'],
            ['name' => 'Media'],
            ['name' => 'Evangelism'],
            ['name' => 'Ecodim'],
        ];

        foreach ($departments as $dept) {
            Department::updateOrCreate(
                ['name' => $dept['name']], // On cherche par nom pour éviter les doublons
                [] // On peut ajouter d'autres colonnes ici si nécessaire
            );
        }
    }
}