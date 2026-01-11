<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Announcements table schema:
     * - school_id (nullable, foreign key)
     * - author_id (required, foreign key to users)
     * - title, content
     * - target_audience: 'all', 'admins', 'teachers', 'students', 'parents'
     * - target_class_id (nullable)
     * - priority: 'low', 'normal', 'high', 'urgent'
     * - is_published, is_pinned, published_at, expires_at
     * - attachment_path (nullable)
     */
    public function run(): void
    {
        $schools = School::all();

        $schoolAnnouncements = [
            [
                'title' => 'Welcome to Ghana SHS LMS',
                'content' => 'Welcome to the Ghana Senior High School Learning Management System. This platform is designed to enhance teaching and learning across all SHS institutions in Ghana. Please explore the features and reach out to your school administrator for any assistance.',
                'target_audience' => 'all',
                'priority' => 'high',
                'is_pinned' => true,
            ],
            [
                'title' => 'WAEC Registration Deadline',
                'content' => 'All Form 3 students are reminded that the deadline for WAEC registration is approaching. Please ensure all required documents are submitted to your school administration by the end of this month.',
                'target_audience' => 'students',
                'priority' => 'urgent',
                'is_pinned' => false,
            ],
            [
                'title' => 'Professional Development Workshop',
                'content' => 'GES is organizing a professional development workshop for all SHS teachers on modern teaching methodologies. The workshop will cover digital learning tools, student engagement strategies, and curriculum alignment. Date: 15th March 2025. Venue: Conference Hall, GES Headquarters.',
                'target_audience' => 'teachers',
                'priority' => 'normal',
                'is_pinned' => false,
            ],
            [
                'title' => 'Mid-Term Break Notice',
                'content' => 'School will be on mid-term break from 21st to 25th February. Classes will resume on Monday, 26th February. Students are advised to use this time to revise their notes and complete any pending assignments.',
                'target_audience' => 'all',
                'priority' => 'high',
                'is_pinned' => false,
            ],
            [
                'title' => 'Inter-House Sports Competition',
                'content' => 'The annual inter-house sports competition will be held on 10th March 2025. All students are encouraged to register for their preferred events through their house captains. Categories include track events, field events, and team sports.',
                'target_audience' => 'students',
                'priority' => 'normal',
                'is_pinned' => false,
            ],
            [
                'title' => 'PTA Meeting',
                'content' => 'There will be a Parent-Teacher Association (PTA) meeting on Saturday, 8th March 2025 at 10:00 AM in the school assembly hall. All parents are encouraged to attend to discuss student progress and school development.',
                'target_audience' => 'parents',
                'priority' => 'high',
                'is_pinned' => false,
            ],
            [
                'title' => 'Library Book Return Notice',
                'content' => 'All borrowed library books must be returned by the end of this week. Students with overdue books will not be allowed to borrow new materials until outstanding items are returned. Please check with the librarian if you have any questions.',
                'target_audience' => 'students',
                'priority' => 'normal',
                'is_pinned' => false,
            ],
            [
                'title' => 'End of Term Examination Timetable',
                'content' => 'The end of term examination timetable has been released. Students can view the timetable on the notice board and through the LMS. Examinations will begin on 24th March 2025. Ensure you prepare adequately.',
                'target_audience' => 'students',
                'priority' => 'urgent',
                'is_pinned' => true,
            ],
            [
                'title' => 'Grade Submission Deadline',
                'content' => 'Teachers are reminded that all continuous assessment grades must be submitted through the LMS by 20th March 2025. Please ensure all grades are accurate and complete before the deadline.',
                'target_audience' => 'teachers',
                'priority' => 'urgent',
                'is_pinned' => false,
            ],
            [
                'title' => 'Report Card Distribution',
                'content' => 'End of term report cards will be distributed on 12th April 2025. Parents are expected to collect their wards\' report cards in person or authorize someone in writing. Report cards not collected will be available at the school office.',
                'target_audience' => 'parents',
                'priority' => 'normal',
                'is_pinned' => false,
            ],
        ];

        foreach ($schools as $school) {
            // Find school admin by checking teacher_profiles
            $schoolAdmin = User::where('role', 'school_admin')
                ->whereHas('teacherProfile', function($query) use ($school) {
                    $query->where('school_id', $school->id);
                })
                ->first();

            // If no school admin, find any teacher at this school
            if (!$schoolAdmin) {
                $teacherProfile = TeacherProfile::where('school_id', $school->id)->first();
                if ($teacherProfile) {
                    $schoolAdmin = $teacherProfile->user;
                }
            }

            // If still no author found, skip this school
            if (!$schoolAdmin) continue;

            foreach ($schoolAnnouncements as $index => $announcement) {
                Announcement::create([
                    'school_id' => $school->id,
                    'author_id' => $schoolAdmin->id,
                    'title' => $announcement['title'],
                    'content' => $announcement['content'],
                    'target_audience' => $announcement['target_audience'],
                    'priority' => $announcement['priority'],
                    'is_published' => true,
                    'is_pinned' => $announcement['is_pinned'] ?? false,
                    'published_at' => now()->subDays(rand(1, 20)),
                    'expires_at' => now()->addDays(rand(30, 90)),
                ]);
            }
        }
    }
}
