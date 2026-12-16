<?php

namespace Database\Seeders;

use App\Enums\RoleSlug;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Crée le super administrateur depuis .env (ADMIN_EMAIL / ADMIN_PASSWORD).
 * Aucun mot de passe par défaut : en production, il doit être fourni.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@digitiva.test');
        $password = env('ADMIN_PASSWORD');

        if (blank($password)) {
            if (app()->isProduction()) {
                $this->command?->warn('ADMIN_PASSWORD absent : super administrateur non créé.');

                return;
            }
            $password = Str::random(16);
            $this->command?->warn("Mot de passe généré pour {$email} : {$password}");
        }

        User::updateOrCreate(['email' => $email], [
            'name' => env('ADMIN_NAME', 'Super Admin'),
            'password' => $password,
            'role_id' => Role::where('slug', RoleSlug::SuperAdmin->value)->value('id'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }
}
