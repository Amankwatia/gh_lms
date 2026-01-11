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
            SchoolSeeder::class,
            SubjectSeeder::class,
            UserSeeder::class,
            AcademicYearSeeder::class,
            ClassSeeder::class,
            AnnouncementSeeder::class,
        ]);
    }
}
