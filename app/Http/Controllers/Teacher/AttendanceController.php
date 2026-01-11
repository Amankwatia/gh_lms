<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassSubject;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    protected AttendanceService $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    /**
     * Display the attendance management page.
     */
    public function index(Request $request)
    {
        $teacher = $request->user();
        $classSubjectIds = $teacher->teachingClasses()->currentYear()->pluck('id');

        $classSubjects = ClassSubject::whereIn('id', $classSubjectIds)
            ->with(['schoolClass', 'subject'])
            ->get();

        $selectedClassSubject = null;
        $students = collect();
        $date = $request->input('date', now()->format('Y-m-d'));
        $existingAttendance = collect();

        if ($request->filled('class_subject')) {
            $selectedClassSubject = ClassSubject::with(['schoolClass.classStudents.student.user'])
                ->findOrFail($request->class_subject);

            // Verify teacher owns this class subject
            if ($selectedClassSubject->teacher_id !== $teacher->id) {
                abort(403);
            }

            $students = $selectedClassSubject->schoolClass
                ->classStudents()
                ->active()
                ->currentYear()
                ->with('student.user')
                ->get()
                ->pluck('student');

            // Get existing attendance for this date
            $existingAttendance = Attendance::where('class_subject_id', $selectedClassSubject->id)
                ->whereDate('date', $date)
                ->get()
                ->keyBy('student_id');
        }

        return view('teacher.attendance.index', compact(
            'classSubjects',
            'selectedClassSubject',
            'students',
            'date',
            'existingAttendance'
        ));
    }

    /**
     * Record attendance for a class.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_subject_id' => ['required', 'exists:class_subject,id'],
            'date' => ['required', 'date', 'before_or_equal:today'],
            'attendance' => ['required', 'array'],
            'attendance.*.student_id' => ['required', 'exists:student_profiles,id'],
            'attendance.*.status' => ['required', 'in:present,absent,late,excused'],
            'attendance.*.remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $classSubject = ClassSubject::findOrFail($validated['class_subject_id']);

        // Verify teacher owns this class subject
        if ($classSubject->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $this->attendanceService->recordBulkAttendance(
            $classSubject->id,
            Carbon::parse($validated['date']),
            $validated['attendance'],
            $request->user()->id
        );

        return redirect()->route('teacher.attendance.index', [
            'class_subject' => $classSubject->id,
            'date' => $validated['date'],
        ])->with('success', 'Attendance recorded successfully.');
    }

    /**
     * View attendance report for a class.
     */
    public function report(Request $request)
    {
        $teacher = $request->user();
        $classSubjectIds = $teacher->teachingClasses()->currentYear()->pluck('id');

        $classSubjects = ClassSubject::whereIn('id', $classSubjectIds)
            ->with(['schoolClass', 'subject'])
            ->get();

        $summary = null;
        $selectedClassSubject = null;
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        if ($request->filled('class_subject')) {
            $selectedClassSubject = ClassSubject::findOrFail($request->class_subject);

            // Verify teacher owns this class subject
            if ($selectedClassSubject->teacher_id !== $teacher->id) {
                abort(403);
            }

            $summary = $this->attendanceService->getClassAttendanceSummary(
                $selectedClassSubject->id,
                Carbon::parse($startDate),
                Carbon::parse($endDate)
            );
        }

        return view('teacher.attendance.report', compact(
            'classSubjects',
            'selectedClassSubject',
            'summary',
            'startDate',
            'endDate'
        ));
    }

    /**
     * View individual student attendance.
     */
    public function studentReport(Request $request, $studentId)
    {
        $teacher = $request->user();
        $classSubjectIds = $teacher->teachingClasses()->currentYear()->pluck('id');

        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $summary = $this->attendanceService->getStudentAttendanceSummary(
            $studentId,
            Carbon::parse($startDate),
            Carbon::parse($endDate)
        );

        // Filter to only show classes taught by this teacher
        $summary['by_subject'] = collect($summary['by_subject'] ?? [])
            ->filter(fn($item) => in_array($item['class_subject_id'], $classSubjectIds->toArray()));

        return view('teacher.attendance.student-report', compact('summary', 'startDate', 'endDate', 'studentId'));
    }

    /**
     * Quick mark all present.
     */
    public function markAllPresent(Request $request)
    {
        $validated = $request->validate([
            'class_subject_id' => ['required', 'exists:class_subject,id'],
            'date' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $classSubject = ClassSubject::findOrFail($validated['class_subject_id']);

        // Verify teacher owns this class subject
        if ($classSubject->teacher_id !== $request->user()->id) {
            abort(403);
        }

        // Get all active students in the class
        $students = $classSubject->schoolClass
            ->classStudents()
            ->active()
            ->currentYear()
            ->pluck('student_id');

        $attendanceData = $students->map(fn($studentId) => [
            'student_id' => $studentId,
            'status' => 'present',
            'remarks' => null,
        ])->toArray();

        $this->attendanceService->recordBulkAttendance(
            $classSubject->id,
            Carbon::parse($validated['date']),
            $attendanceData,
            $request->user()->id
        );

        return redirect()->route('teacher.attendance.index', [
            'class_subject' => $classSubject->id,
            'date' => $validated['date'],
        ])->with('success', 'All students marked as present.');
    }

    /**
     * Export attendance report.
     */
    public function export(Request $request)
    {
        $validated = $request->validate([
            'class_subject_id' => ['required', 'exists:class_subject,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $classSubject = ClassSubject::findOrFail($validated['class_subject_id']);

        // Verify teacher owns this class subject
        if ($classSubject->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $summary = $this->attendanceService->getClassAttendanceSummary(
            $classSubject->id,
            Carbon::parse($validated['start_date']),
            Carbon::parse($validated['end_date'])
        );

        // Generate CSV
        $filename = 'attendance_' . $classSubject->schoolClass->name . '_' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($summary) {
            $file = fopen('php://output', 'w');

            // Header row
            fputcsv($file, ['Student', 'Present', 'Absent', 'Late', 'Excused', 'Total', 'Attendance %']);

            // Data rows
            foreach ($summary['students'] ?? [] as $student) {
                fputcsv($file, [
                    $student['name'],
                    $student['present'],
                    $student['absent'],
                    $student['late'],
                    $student['excused'],
                    $student['total'],
                    $student['percentage'] . '%',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
