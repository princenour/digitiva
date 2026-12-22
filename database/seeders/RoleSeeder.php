<?php

namespace Database\Seeders;

use App\Enums\RoleSlug;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            RoleSlug::SuperAdmin->value => 'Super administrateur',
            RoleSlug::Admin->value => 'Administrateur',
            RoleSlug::DepartmentManager->value => 'Responsable de département',
            RoleSlug::ContentEditor->value => 'Éditeur de contenu',
            RoleSlug::CommunicationManager->value => 'Responsable communication',
            RoleSlug::Member->value => 'Membre actif',
            RoleSlug::Treasurer->value => 'Trésorier',
            RoleSlug::Trainer->value => 'Formateur Academy',
            RoleSlug::Observer->value => 'Observateur',
        ];

        foreach ($names as $slug => $name) {
            Role::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }
}
