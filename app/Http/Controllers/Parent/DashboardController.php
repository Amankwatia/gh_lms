<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use App\Services\AttendanceService;
use App\Services\GradeService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected GradeService $gradeService;
    protected AttendanceService $attendanceService;

    public function __construct(GradeService $gradeService, AttendanceService $attendanceService)
    {
        $this->gradeService = $gradeService;
        $this->attendanceService = $attendanceService;
    }

    /**
     * Display the parent dashboard.
     */
    public function index(Request $request)
    {
        $parent = $request->user();
        $children = $parent->children()
            ->with(['user', 'currentClasses.schoolClass'])
            ->get();

        // Get summary for each child
        $childrenSummary = $children->map(function ($child) {
            return [
                'student' => $child,
                'class' => $child->currentClasses->first()?->schoolClass,
                'attendance_rate' => $this->getMonthlyAttendanceRate($child),
                'average_grade' => $this->getCurrentTermAverage($child),
                'pending_assignments' => $this->getPendingAssignmentsCount($child),
            ];
        });

        return view('parent.dashboard', compact('children', 'childrenSummary'));
    }

    /**
     * View a specific child's details.
     */
    public function viewChild(StudentProfile $student)
    {
        $parent = request()->user();

        // Verify this is the parent's child
        if (!$parent->children()->where('student_profiles.id', $student->id)->exists()) {
            abort(403, 'You do not have access to view this student.');
        }

        $student->load([
            'user',
            'currentClasses.schoolClass',
            'grades' => fn($q) => $q->with(['subject', 'term'])->latest()->limit(10),
            'attendances' => fn($q) => $q->latest()->limit(20),
        ]);

        $currentClass = $student->currentClasses->first()?->schoolClass;

        return view('parent.child-details', compact('student', 'currentClass'));
    }

    /**
     * View child's grades.
     */
    public function viewGrades(Request $request, StudentProfile $student)
    {
        $parent = $request->user();

        if (!$parent->children()->where('student_profiles.id', $student->id)->exists()) {
            abort(403);
        }

        $grades = $student->grades()
            ->with(['subject', 'classSubject.schoolClass', 'term.academicYear'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(fn($grade) => $grade->term->academicYear->name ?? 'Unknown');

        return view('parent.grades', compact('student', 'grades'));
    }

    /**
     * View child's report card.
     */
    public function viewReportCard(StudentProfile $student, $termId)
    {
        $parent = request()->user();

        if (!$parent->children()->where('student_profiles.id', $student->id)->exists()) {
            abort(403);
        }

        $reportCard = $this->gradeService->generateReportCard($student->id, $termId);

        if (!$reportCard) {
            abort(404, 'Report card not available.');
        }

        return view('parent.report-card', compact('student', 'reportCard'));
    }

    /**
     * View child's attendance.
     */
    public function viewAttendance(Request $request, StudentProfile $student)
    {
        $parent = $request->user();

        if (!$parent->children()->where('student_profiles.id', $student->id)->exists()) {
            abort(403);
        }

        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $summary = $this->attendanceService->getStudentAttendanceSummary(
            $student->id,
            Carbon::parse($startDate),
            Carbon::parse($endDate)
        );

        $attendances = $student->attendances()
            ->with(['classSubject.subject'])
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->get();

        return view('parent.attendance', compact('student', 'summary', 'attendances', 'startDate', 'endDate'));
    }

    /**
     * View child's assignments.
     */
    public function viewAssignments(StudentProfile $student)
    {
        $parent = request()->user();

        if (!$parent->children()->where('student_profiles.id', $student->id)->exists()) {
            abort(403);
        }

        $classIds = $student->currentClasses()->pluck('class_id');

        $assignments = \App\Models\Assignment::whereHas('classSubject.schoolClass', function ($q) use ($classIds) {
            $q->whereIn('id', $classIds);
        })
            ->where('is_published', true)
            ->with([
                'classSubject.subject',
                'submissions' => fn($q) => $q->where('student_id', $student->id),
            ])
            ->orderBy('due_date', 'desc')
            ->paginate(15);

        return view('parent.assignments', compact('student', 'assignments'));
    }

    /**
     * View child's quiz results.
     */
    public function viewQuizzes(StudentProfile $student)
    {
        $parent = request()->user();

        if (!$parent->children()->where('student_profiles.id', $student->id)->exists()) {
            abort(403);
        }

        $attempts = \App\Models\QuizAttempt::where('student_id', $student->id)
            ->with(['quiz.classSubject.subject'])
            ->where('status', 'completed')
            ->orderBy('completed_at', 'desc')
            ->paginate(15);

        return view('parent.quizzes', compact('student', 'attempts'));
    }

    /**
     * Get monthly attendance rate for a student.
     */
    protected function getMonthlyAttendanceRate(StudentProfile $student): float
    {
        $summary = $this->attendanceService->getStudentAttendanceSummary(
            $student->id,
            now()->startOfMonth(),
            now()
        );

        return $summary['attendance_percentage'] ?? 0;
    }

    /**
     * Get current term average for a student.
     */
    protected function getCurrentTermAverage(StudentProfile $student): ?float
    {
        $currentTerm = \App\Models\Term::where('is_current', true)->first();

        if (!$currentTerm) {
            return null;
        }

        $average = $student->grades()
            ->where('term_id', $currentTerm->id)
            ->avg('total_score');

        return $average ? round($average, 1) : null;
    }

    /**
     * Get pending assignments count for a student.
     */
    protected function getPendingAssignmentsCount(StudentProfile $student): int
    {
        $classIds = $student->currentClasses()->pluck('class_id');

        return \App\Models\Assignment::whereHas('classSubject.schoolClass', function ($q) use ($classIds) {
            $q->whereIn('id', $classIds);
        })
            ->where('is_published', true)
            ->where('due_date', '>', now())
            ->whereDoesntHave('submissions', function ($q) use ($student) {
                $q->where('student_id', $student->id)->whereNotNull('submitted_at');
            })
            ->count();
    }
}
