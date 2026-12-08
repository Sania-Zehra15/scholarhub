<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            CountrySeeder::class,
            DegreeLevelSeeder::class,
            FieldOfStudySeeder::class,
            LibrarySeeder::class,
            FlagshipDraftsSeeder::class,
        ]);
    }
}
