<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['IT & Solutions', 'it-solutions', 'Développement web et logiciel, solutions informatiques.'],
            ['Design & UI/UX', 'design-ui-ux', 'Design graphique, identité visuelle et interfaces.'],
            ['Communication & Marketing', 'communication-marketing', 'Communication digitale et marketing numérique.'],
            ['Académie', 'academie', 'Formations et accompagnement des apprenants.'],
            ['Direction & Administration', 'direction', 'Pilotage, finances et relations partenaires.'],
        ];

        foreach ($departments as $i => [$name, $slug, $description]) {
            Department::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'description' => $description, 'sort_order' => $i + 1,
            ]);
        }
    }
}
