<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\StudentProfile;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $school = School::first();

        // Create Super Admin (no school needed)
        User::create([
            'uuid' => Str::uuid(),
            'first_name' => 'System',
            'last_name' => 'Administrator',
            'email' => 'admin@ghlms.edu.gh',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'phone' => '+233244000001',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Create School Admin
        $schoolAdmin = User::create([
            'uuid' => Str::uuid(),
            'first_name' => 'Kwame',
            'last_name' => 'Mensah',
            'email' => 'schooladmin@achimota.edu.gh',
            'password' => Hash::make('password'),
            'role' => 'school_admin',
            'phone' => '+233244000002',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Create teacher profile for school admin to link them to a school
        TeacherProfile::create([
            'user_id' => $schoolAdmin->id,
            'school_id' => $school->id,
            'staff_id_number' => 'ADM001',
            'specialization' => 'School Administration',
            'qualification' => 'M.Ed Educational Leadership',
            'date_joined' => now()->subYears(10),
            'employment_type' => 'full_time',
        ]);

        // Create Teachers
        $teachers = [
            ['first_name' => 'Abena', 'last_name' => 'Osei', 'email' => 'aosei@achimota.edu.gh', 'phone' => '+233244000003', 'staff_id' => 'TCH001', 'specialization' => 'Physics'],
            ['first_name' => 'Kofi', 'last_name' => 'Asante', 'email' => 'kasante@achimota.edu.gh', 'phone' => '+233244000004', 'staff_id' => 'TCH002', 'specialization' => 'Mathematics'],
            ['first_name' => 'Ama', 'last_name' => 'Darko', 'email' => 'adarko@achimota.edu.gh', 'phone' => '+233244000005', 'staff_id' => 'TCH003', 'specialization' => 'English Language'],
            ['first_name' => 'Kwesi', 'last_name' => 'Appiah', 'email' => 'kappiah@achimota.edu.gh', 'phone' => '+233244000006', 'staff_id' => 'TCH004', 'specialization' => 'Chemistry'],
            ['first_name' => 'Efua', 'last_name' => 'Mensah', 'email' => 'emensah@achimota.edu.gh', 'phone' => '+233244000007', 'staff_id' => 'TCH005', 'specialization' => 'Social Studies'],
        ];

        foreach ($teachers as $teacher) {
            $user = User::create([
                'uuid' => Str::uuid(),
                'first_name' => $teacher['first_name'],
                'last_name' => $teacher['last_name'],
                'email' => $teacher['email'],
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => $teacher['phone'],
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            TeacherProfile::create([
                'user_id' => $user->id,
                'school_id' => $school->id,
                'staff_id_number' => $teacher['staff_id'],
                'specialization' => $teacher['specialization'],
                'qualification' => 'B.Ed',
                'date_joined' => now()->subYears(rand(1, 10)),
                'employment_type' => 'full_time',
            ]);
        }

        // Create Students
        $students = [
            ['first_name' => 'Akua', 'last_name' => 'Boateng', 'email' => 'aboateng@student.achimota.edu.gh', 'phone' => '+233244000010', 'student_id' => 'STU001', 'gender' => 'female', 'dob' => '2007-03-15'],
            ['first_name' => 'Yaw', 'last_name' => 'Owusu', 'email' => 'yowusu@student.achimota.edu.gh', 'phone' => '+233244000011', 'student_id' => 'STU002', 'gender' => 'male', 'dob' => '2007-06-22'],
            ['first_name' => 'Adwoa', 'last_name' => 'Agyemang', 'email' => 'aagyemang@student.achimota.edu.gh', 'phone' => '+233244000012', 'student_id' => 'STU003', 'gender' => 'female', 'dob' => '2007-09-10'],
            ['first_name' => 'Kwabena', 'last_name' => 'Frimpong', 'email' => 'kfrimpong@student.achimota.edu.gh', 'phone' => '+233244000013', 'student_id' => 'STU004', 'gender' => 'male', 'dob' => '2007-01-28'],
            ['first_name' => 'Afua', 'last_name' => 'Sarpong', 'email' => 'asarpong@student.achimota.edu.gh', 'phone' => '+233244000014', 'student_id' => 'STU005', 'gender' => 'female', 'dob' => '2007-11-05'],
            ['first_name' => 'Kofi', 'last_name' => 'Adjei', 'email' => 'kadjei@student.achimota.edu.gh', 'phone' => '+233244000015', 'student_id' => 'STU006', 'gender' => 'male', 'dob' => '2007-04-18'],
            ['first_name' => 'Esi', 'last_name' => 'Amponsah', 'email' => 'eamponsah@student.achimota.edu.gh', 'phone' => '+233244000016', 'student_id' => 'STU007', 'gender' => 'female', 'dob' => '2007-08-30'],
            ['first_name' => 'Kwame', 'last_name' => 'Bonsu', 'email' => 'kbonsu@student.achimota.edu.gh', 'phone' => '+233244000017', 'student_id' => 'STU008', 'gender' => 'male', 'dob' => '2007-02-14'],
            ['first_name' => 'Abena', 'last_name' => 'Asiedu', 'email' => 'aasiedu@student.achimota.edu.gh', 'phone' => '+233244000018', 'student_id' => 'STU009', 'gender' => 'female', 'dob' => '2007-07-07'],
            ['first_name' => 'Yaw', 'last_name' => 'Tetteh', 'email' => 'ytetteh@student.achimota.edu.gh', 'phone' => '+233244000019', 'student_id' => 'STU010', 'gender' => 'male', 'dob' => '2007-12-25'],
        ];

        foreach ($students as $student) {
            $user = User::create([
                'uuid' => Str::uuid(),
                'first_name' => $student['first_name'],
                'last_name' => $student['last_name'],
                'email' => $student['email'],
                'password' => Hash::make('password'),
                'role' => 'student',
                'phone' => $student['phone'],
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            StudentProfile::create([
                'user_id' => $user->id,
                'school_id' => $school->id,
                'student_id_number' => $student['student_id'],
                'date_of_birth' => $student['dob'],
                'gender' => $student['gender'],
                'admission_date' => now()->subYears(1),
            ]);
        }

        // Create Parents
        $parents = [
            ['first_name' => 'Joseph', 'last_name' => 'Boateng', 'email' => 'jboateng@gmail.com', 'phone' => '+233244000020'],
            ['first_name' => 'Mary', 'last_name' => 'Owusu', 'email' => 'mowusu@gmail.com', 'phone' => '+233244000021'],
        ];

        foreach ($parents as $parent) {
            User::create([
                'uuid' => Str::uuid(),
                'first_name' => $parent['first_name'],
                'last_name' => $parent['last_name'],
                'email' => $parent['email'],
                'password' => Hash::make('password'),
                'role' => 'parent',
                'phone' => $parent['phone'],
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
        }

        // Link parents to students
        $parent1 = User::where('email', 'jboateng@gmail.com')->first();
        $student1 = User::where('email', 'aboateng@student.achimota.edu.gh')->first();
        if ($parent1 && $student1) {
            $parent1->children()->attach($student1->id, ['relationship' => 'father']);
        }

        $parent2 = User::where('email', 'mowusu@gmail.com')->first();
        $student2 = User::where('email', 'yowusu@student.achimota.edu.gh')->first();
        if ($parent2 && $student2) {
            $parent2->children()->attach($student2->id, ['relationship' => 'mother']);
        }
    }
}
