<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            DepartmentSeeder::class,
            AdminUserSeeder::class,
            ContentSeeder::class,
            EnglishContentSeeder::class,
        ]);
    }
}
