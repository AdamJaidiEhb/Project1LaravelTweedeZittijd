<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class, // <-- default admin
            // Hier kunnen later ook Seeds bij voor bv. FAQ-categorieën, demo news, tags...
        ]);
    }
}
