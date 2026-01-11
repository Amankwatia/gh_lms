<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            // Core Subjects (is_elective = false)
            ['name' => 'English Language', 'code' => 'ENG', 'is_elective' => false, 'description' => 'English Language and Literature', 'credit_hours' => 5],
            ['name' => 'Mathematics (Core)', 'code' => 'MATH-C', 'is_elective' => false, 'description' => 'Core Mathematics', 'credit_hours' => 5],
            ['name' => 'Integrated Science', 'code' => 'INT-SCI', 'is_elective' => false, 'description' => 'General Science', 'credit_hours' => 4],
            ['name' => 'Social Studies', 'code' => 'SOC-STU', 'is_elective' => false, 'description' => 'Social Studies', 'credit_hours' => 3],

            // Science Electives
            ['name' => 'Physics', 'code' => 'PHY', 'is_elective' => true, 'description' => 'Physics', 'credit_hours' => 4],
            ['name' => 'Chemistry', 'code' => 'CHEM', 'is_elective' => true, 'description' => 'Chemistry', 'credit_hours' => 4],
            ['name' => 'Biology', 'code' => 'BIO', 'is_elective' => true, 'description' => 'Biology', 'credit_hours' => 4],
            ['name' => 'Elective Mathematics', 'code' => 'MATH-E', 'is_elective' => true, 'description' => 'Advanced Mathematics', 'credit_hours' => 4],

            // Business Electives
            ['name' => 'Business Management', 'code' => 'BUS-MGT', 'is_elective' => true, 'description' => 'Business Management', 'credit_hours' => 4],
            ['name' => 'Accounting', 'code' => 'ACC', 'is_elective' => true, 'description' => 'Financial Accounting', 'credit_hours' => 4],
            ['name' => 'Economics', 'code' => 'ECON', 'is_elective' => true, 'description' => 'Economics', 'credit_hours' => 4],
            ['name' => 'Cost Accounting', 'code' => 'COST-ACC', 'is_elective' => true, 'description' => 'Cost Accounting', 'credit_hours' => 3],

            // General Arts Electives
            ['name' => 'Literature in English', 'code' => 'LIT', 'is_elective' => true, 'description' => 'English Literature', 'credit_hours' => 4],
            ['name' => 'Government', 'code' => 'GOV', 'is_elective' => true, 'description' => 'Government and Politics', 'credit_hours' => 4],
            ['name' => 'History', 'code' => 'HIST', 'is_elective' => true, 'description' => 'History', 'credit_hours' => 4],
            ['name' => 'Geography', 'code' => 'GEO', 'is_elective' => true, 'description' => 'Geography', 'credit_hours' => 4],
            ['name' => 'French', 'code' => 'FRE', 'is_elective' => true, 'description' => 'French Language', 'credit_hours' => 3],
            ['name' => 'Twi', 'code' => 'TWI', 'is_elective' => true, 'description' => 'Akan Twi Language', 'credit_hours' => 3],
            ['name' => 'Religious and Moral Education', 'code' => 'RME', 'is_elective' => true, 'description' => 'Religious and Moral Education', 'credit_hours' => 3],

            // Technical/Vocational Electives  
            ['name' => 'Information and Communication Technology', 'code' => 'ICT', 'is_elective' => true, 'description' => 'ICT', 'credit_hours' => 4],
            ['name' => 'Technical Drawing', 'code' => 'TECH-DRW', 'is_elective' => true, 'description' => 'Technical Drawing', 'credit_hours' => 3],

            // Agriculture
            ['name' => 'General Agriculture', 'code' => 'AGRIC', 'is_elective' => true, 'description' => 'General Agriculture', 'credit_hours' => 4],

            // Physical Education
            ['name' => 'Physical Education', 'code' => 'PE', 'is_elective' => true, 'description' => 'Physical Education', 'credit_hours' => 2],
        ];

        // Create subjects for each school
        $schools = School::all();
        
        foreach ($schools as $school) {
            foreach ($subjects as $subject) {
                Subject::create(array_merge($subject, [
                    'school_id' => $school->id,
                    'is_active' => true,
                ]));
            }
        }
    }
}
