<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\School;
use App\Models\Term;
use Illuminate\Database\Seeder;

class AcademicYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $schools = School::all();

        foreach ($schools as $school) {
            // Create current academic year
            $academicYear = AcademicYear::create([
                'school_id' => $school->id,
                'name' => '2024/2025',
                'start_date' => '2024-09-01',
                'end_date' => '2025-07-31',
                'is_current' => true,
            ]);

            // Create terms
            Term::create([
                'academic_year_id' => $academicYear->id,
                'name' => 'First Term',
                'start_date' => '2024-09-01',
                'end_date' => '2024-12-20',
                'is_current' => false,
            ]);

            Term::create([
                'academic_year_id' => $academicYear->id,
                'name' => 'Second Term',
                'start_date' => '2025-01-06',
                'end_date' => '2025-04-11',
                'is_current' => true,
            ]);

            Term::create([
                'academic_year_id' => $academicYear->id,
                'name' => 'Third Term',
                'start_date' => '2025-05-05',
                'end_date' => '2025-07-31',
                'is_current' => false,
            ]);

            // Create previous academic year
            $prevYear = AcademicYear::create([
                'school_id' => $school->id,
                'name' => '2023/2024',
                'start_date' => '2023-09-01',
                'end_date' => '2024-07-31',
                'is_current' => false,
            ]);

            Term::create([
                'academic_year_id' => $prevYear->id,
                'name' => 'First Term',
                'start_date' => '2023-09-01',
                'end_date' => '2023-12-20',
                'is_current' => false,
            ]);

            Term::create([
                'academic_year_id' => $prevYear->id,
                'name' => 'Second Term',
                'start_date' => '2024-01-08',
                'end_date' => '2024-04-12',
                'is_current' => false,
            ]);

            Term::create([
                'academic_year_id' => $prevYear->id,
                'name' => 'Third Term',
                'start_date' => '2024-05-06',
                'end_date' => '2024-07-31',
                'is_current' => false,
            ]);
        }
    }
}
