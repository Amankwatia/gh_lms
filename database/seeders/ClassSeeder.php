<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\School;
use App\Models\Subject;
use App\Models\TeacherProfile;
use App\Models\StudentProfile;
use App\Models\AcademicYear;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $schools = School::all();

        $classNames = [
            ['name' => 'Form 1A', 'level' => 'Form 1', 'stream' => 'General Science'],
            ['name' => 'Form 1B', 'level' => 'Form 1', 'stream' => 'General Arts'],
            ['name' => 'Form 2A', 'level' => 'Form 2', 'stream' => 'General Science'],
            ['name' => 'Form 2B', 'level' => 'Form 2', 'stream' => 'Business'],
            ['name' => 'Form 3A', 'level' => 'Form 3', 'stream' => 'General Science'],
            ['name' => 'Form 3B', 'level' => 'Form 3', 'stream' => 'General Arts'],
        ];

        foreach ($schools as $school) {
            // Get current academic year for this school
            $academicYear = AcademicYear::where('school_id', $school->id)
                ->where('is_current', true)
                ->first();

            if (!$academicYear) continue;

            $classes = [];

            foreach ($classNames as $classData) {
                $class = SchoolClass::create([
                    'school_id' => $school->id,
                    'name' => $classData['name'],
                    'level' => $classData['level'],
                    'stream' => $classData['stream'],
                    'capacity' => 45,
                    'is_active' => true,
                ]);

                $classes[] = $class;

                // Assign subjects to each class
                $subjects = Subject::where('school_id', $school->id)->pluck('id')->toArray();
                if (!empty($subjects)) {
                    $class->subjects()->attach($subjects, [
                        'academic_year_id' => $academicYear->id,
                    ]);
                }
            }

            // Assign students to classes
            $students = StudentProfile::where('school_id', $school->id)->get();
            foreach ($students as $index => $student) {
                // Distribute students across classes
                $classIndex = $index % count($classes);
                // Enroll students with academic year and enrollment date
                $classes[$classIndex]->students()->attach($student->id, [
                    'academic_year_id' => $academicYear->id,
                    'enrolled_at' => now()->subMonths(rand(1, 6)),
                    'status' => 'active',
                ]);
            }

            // Assign teachers to classes (via class_subject pivot)
            $teachers = TeacherProfile::where('school_id', $school->id)->get();
            foreach ($classes as $class) {
                $classSubjects = $class->subjects;
                
                foreach ($classSubjects as $subjectIndex => $subject) {
                    if ($teachers->isNotEmpty()) {
                        $teacher = $teachers[$subjectIndex % $teachers->count()];
                        
                        // Update the class_subject pivot with teacher_id
                        $class->subjects()->updateExistingPivot($subject->id, [
                            'teacher_id' => $teacher->user_id,
                        ]);
                    }
                }
            }
        }
    }
}
