<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\StudentProfile;
use App\Models\TeacherProfile;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\LearningMaterial;
use App\Models\Quiz;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the appropriate dashboard based on user role.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        return match($user->role) {
            User::ROLE_SUPER_ADMIN => $this->superAdminDashboard(),
            User::ROLE_SCHOOL_ADMIN => $this->schoolAdminDashboard($user),
            User::ROLE_TEACHER => $this->teacherDashboard($user),
            User::ROLE_STUDENT => $this->studentDashboard($user),
            User::ROLE_PARENT => $this->parentDashboard($user),
            default => abort(403),
        };
    }

    /**
     * Super Admin Dashboard - System-wide overview
     */
    protected function superAdminDashboard()
    {
        $stats = [
            'total_schools' => School::count(),
            'active_schools' => School::active()->count(),
            'total_users' => User::count(),
            'total_students' => User::where('role', User::ROLE_STUDENT)->count(),
            'total_teachers' => User::where('role', User::ROLE_TEACHER)->count(),
        ];

        $recentLogs = AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $schools = School::withCount(['students', 'teachers'])
            ->active()
            ->latest()
            ->take(5)
            ->get();

        return view('dashboards.super-admin', compact('stats', 'recentLogs', 'schools'));
    }

    /**
     * School Admin Dashboard - School-level overview
     */
    protected function schoolAdminDashboard(User $user)
    {
        // Get the admin's school from their teacher profile
        $school = $user->teacherProfile?->school;
        
        if (!$school) {
            // Fallback: try to find school through any profile or abort
            abort(403, 'No school assigned to this administrator.');
        }

        $stats = [
            'total_classes' => SchoolClass::where('school_id', $school->id)->active()->count(),
            'total_students' => StudentProfile::where('school_id', $school->id)->count(),
            'total_teachers' => TeacherProfile::where('school_id', $school->id)->count(),
        ];

        $announcements = Announcement::where('school_id', $school->id)
            ->active()
            ->ordered()
            ->take(5)
            ->get();

        $recentLogs = AuditLog::with('user')
            ->whereHas('user', function ($query) use ($school) {
                // Filter logs by users in this school
                $query->whereHas('studentProfile', fn($q) => $q->where('school_id', $school->id))
                    ->orWhereHas('teacherProfile', fn($q) => $q->where('school_id', $school->id));
            })
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('dashboards.school-admin', compact('stats', 'announcements', 'recentLogs', 'school'));
    }

    /**
     * Teacher Dashboard
     */
    protected function teacherDashboard(User $user)
    {
        $teacherProfile = $user->teacherProfile;

        // Get classes taught
        $classes = $user->teachingClasses()
            ->with(['schoolClass.classStudents' => fn($q) => $q->active(), 'subject'])
            ->get();

        // Calculate stats
        $totalStudents = 0;
        foreach ($classes as $classSubject) {
            $totalStudents += $classSubject->schoolClass->classStudents->count();
        }

        // Get pending assignments to grade
        $pendingSubmissions = AssignmentSubmission::whereHas('assignment', function($q) use ($classes) {
                $q->whereIn('class_subject_id', $classes->pluck('id'));
            })
            ->whereNotNull('submitted_at')
            ->whereNull('marks_obtained')
            ->count();

        // Get materials count
        $materialsCount = LearningMaterial::where('teacher_id', $user->id)->count();

        $stats = [
            'classes' => $classes->count(),
            'students' => $totalStudents,
            'pending_submissions' => $pendingSubmissions,
            'materials' => $materialsCount,
        ];

        // Get recent submissions
        $recentSubmissions = AssignmentSubmission::whereHas('assignment', function($q) use ($classes) {
                $q->whereIn('class_subject_id', $classes->pluck('id'));
            })
            ->whereNotNull('submitted_at')
            ->with(['student.user', 'assignment'])
            ->orderBy('submitted_at', 'desc')
            ->take(5)
            ->get();

        // Get upcoming quizzes
        $upcomingQuizzes = Quiz::whereIn('class_subject_id', $classes->pluck('id'))
            ->where('start_time', '>', now())
            ->where('is_published', true)
            ->orderBy('start_time')
            ->take(5)
            ->get();

        // Get announcements
        $announcements = collect();
        if ($teacherProfile && $teacherProfile->school_id) {
            $announcements = Announcement::where(function($q) use ($teacherProfile) {
                    $q->where('school_id', $teacherProfile->school_id)
                      ->orWhereNull('school_id');
                })
                ->where('is_published', true)
                ->where(function($q) {
                    $q->whereIn('target_audience', ['all', 'teachers']);
                })
                ->orderBy('is_pinned', 'desc')
                ->orderBy('published_at', 'desc')
                ->take(5)
                ->get();
        }

        return view('dashboards.teacher', compact(
            'classes',
            'stats',
            'recentSubmissions',
            'upcomingQuizzes',
            'announcements'
        ));
    }

    /**
     * Student Dashboard
     */
    protected function studentDashboard(User $user)
    {
        $studentProfile = $user->studentProfile;
        $currentClass = $studentProfile->current_class;

        // Get class subjects
        $classSubjects = $currentClass ? $currentClass->classSubjects()
            ->with(['subject', 'teacher'])
            ->currentYear()
            ->get() : collect();

        // Get pending assignments
        $pendingAssignments = Assignment::whereIn('class_subject_id', $classSubjects->pluck('id'))
            ->published()
            ->active()
            ->whereDoesntHave('submissions', function ($query) use ($studentProfile) {
                $query->where('student_id', $studentProfile->id)
                    ->whereNotNull('submitted_at');
            })
            ->orderBy('due_date')
            ->take(5)
            ->get();

        // Get available quizzes
        $availableQuizzes = Quiz::whereIn('class_subject_id', $classSubjects->pluck('id'))
            ->available()
            ->whereDoesntHave('attempts', function ($query) use ($studentProfile) {
                $query->where('student_id', $studentProfile->id);
            })
            ->take(5)
            ->get();

        // Get recent grades
        $recentGrades = $studentProfile->grades()
            ->with(['classSubject.subject', 'term'])
            ->latest()
            ->take(5)
            ->get();

        // Get announcements
        $announcements = Announcement::where('school_id', $studentProfile->school_id)
            ->active()
            ->where(function ($query) use ($currentClass) {
                $query->forAudience('students')
                    ->orWhere('target_class_id', $currentClass?->id);
            })
            ->ordered()
            ->take(5)
            ->get();

        return view('dashboards.student', compact(
            'studentProfile',
            'currentClass',
            'classSubjects',
            'pendingAssignments',
            'availableQuizzes',
            'recentGrades',
            'announcements'
        ));
    }

    /**
     * Parent Dashboard - View children's progress
     */
    protected function parentDashboard(User $user)
    {
        $children = $user->children()->with(['user', 'school'])->get();

        $childrenData = [];

        foreach ($children as $child) {
            $currentClass = $child->current_class;

            $childrenData[] = [
                'profile' => $child,
                'class' => $currentClass,
                'recent_grades' => $child->grades()
                    ->with(['classSubject.subject', 'term'])
                    ->latest()
                    ->take(5)
                    ->get(),
                'attendance_rate' => $this->calculateAttendanceRate($child),
                'pending_assignments' => $this->countPendingAssignments($child, $currentClass),
            ];
        }

        return view('dashboards.parent', compact('childrenData'));
    }

    /**
     * Calculate attendance rate for a student.
     */
    protected function calculateAttendanceRate(StudentProfile $student): float
    {
        $attendances = $student->attendances()
            ->whereBetween('date', [now()->subDays(30), now()])
            ->get();

        if ($attendances->isEmpty()) {
            return 100;
        }

        $present = $attendances->whereIn('status', ['present', 'late'])->count();
        
        return round(($present / $attendances->count()) * 100, 1);
    }

    /**
     * Count pending assignments for a student.
     */
    protected function countPendingAssignments(StudentProfile $student, ?SchoolClass $class): int
    {
        if (!$class) {
            return 0;
        }

        $classSubjectIds = $class->classSubjects()->currentYear()->pluck('id');

        return Assignment::whereIn('class_subject_id', $classSubjectIds)
            ->published()
            ->active()
            ->whereDoesntHave('submissions', function ($query) use ($student) {
                $query->where('student_id', $student->id)
                    ->whereNotNull('submitted_at');
            })
            ->count();
    }
}
