<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSubject;
use App\Models\Grade;
use App\Services\GradeService;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    protected GradeService $gradeService;

    public function __construct(GradeService $gradeService)
    {
        $this->gradeService = $gradeService;
    }

    /**
     * Display the grade management page.
     */
    public function index(Request $request)
    {
        $teacher = $request->user();
        $classSubjectIds = $teacher->teachingClasses()->currentYear()->pluck('id');

        $classSubjects = ClassSubject::whereIn('id', $classSubjectIds)
            ->with(['schoolClass', 'subject', 'term'])
            ->get();

        $selectedClassSubject = null;
        $students = collect();
        $existingGrades = collect();

        if ($request->filled('class_subject')) {
            $selectedClassSubject = ClassSubject::with([
                'schoolClass.classStudents.student.user',
                'term',
            ])->findOrFail($request->class_subject);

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

            // Get existing grades
            $existingGrades = Grade::where('class_subject_id', $selectedClassSubject->id)
                ->where('term_id', $selectedClassSubject->term_id)
                ->get()
                ->keyBy('student_id');
        }

        return view('teacher.grades.index', compact(
            'classSubjects',
            'selectedClassSubject',
            'students',
            'existingGrades'
        ));
    }

    /**
     * Store or update grades for students.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_subject_id' => ['required', 'exists:class_subject,id'],
            'grades' => ['required', 'array'],
            'grades.*.student_id' => ['required', 'exists:student_profiles,id'],
            'grades.*.class_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'grades.*.exam_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'grades.*.remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $classSubject = ClassSubject::findOrFail($validated['class_subject_id']);

        // Verify teacher owns this class subject
        if ($classSubject->teacher_id !== $request->user()->id) {
            abort(403);
        }

        foreach ($validated['grades'] as $gradeData) {
            $grade = Grade::updateOrCreate(
                [
                    'student_id' => $gradeData['student_id'],
                    'class_subject_id' => $classSubject->id,
                    'term_id' => $classSubject->term_id,
                ],
                [
                    'subject_id' => $classSubject->subject_id,
                    'class_score' => $gradeData['class_score'],
                    'exam_score' => $gradeData['exam_score'],
                    'remarks' => $gradeData['remarks'] ?? null,
                    'graded_by' => $request->user()->id,
                    'graded_at' => now(),
                ]
            );

            // Auto-calculate total and letter grade
            $grade->calculateGrade();
        }

        return redirect()->route('teacher.grades.index', [
            'class_subject' => $classSubject->id,
        ])->with('success', 'Grades saved successfully.');
    }

    /**
     * View class grade report.
     */
    public function report(Request $request)
    {
        $teacher = $request->user();
        $classSubjectIds = $teacher->teachingClasses()->currentYear()->pluck('id');

        $classSubjects = ClassSubject::whereIn('id', $classSubjectIds)
            ->with(['schoolClass', 'subject', 'term'])
            ->get();

        $report = null;
        $selectedClassSubject = null;

        if ($request->filled('class_subject')) {
            $selectedClassSubject = ClassSubject::with(['schoolClass', 'subject', 'term'])
                ->findOrFail($request->class_subject);

            // Verify teacher owns this class subject
            if ($selectedClassSubject->teacher_id !== $teacher->id) {
                abort(403);
            }

            $grades = Grade::where('class_subject_id', $selectedClassSubject->id)
                ->where('term_id', $selectedClassSubject->term_id)
                ->with('student.user')
                ->get();

            $report = [
                'grades' => $grades,
                'statistics' => $this->calculateStatistics($grades),
                'distribution' => $this->calculateGradeDistribution($grades),
            ];
        }

        return view('teacher.grades.report', compact('classSubjects', 'selectedClassSubject', 'report'));
    }

    /**
     * View individual student grades.
     */
    public function studentGrades(Request $request, $studentId)
    {
        $teacher = $request->user();
        $classSubjectIds = $teacher->teachingClasses()->currentYear()->pluck('id');

        $grades = Grade::whereIn('class_subject_id', $classSubjectIds)
            ->where('student_id', $studentId)
            ->with(['classSubject.subject', 'term'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('teacher.grades.student', compact('grades', 'studentId'));
    }

    /**
     * Export grades to CSV.
     */
    public function export(Request $request)
    {
        $validated = $request->validate([
            'class_subject_id' => ['required', 'exists:class_subject,id'],
        ]);

        $classSubject = ClassSubject::with(['schoolClass', 'subject', 'term'])
            ->findOrFail($validated['class_subject_id']);

        // Verify teacher owns this class subject
        if ($classSubject->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $grades = Grade::where('class_subject_id', $classSubject->id)
            ->where('term_id', $classSubject->term_id)
            ->with('student.user')
            ->get();

        $filename = 'grades_' . $classSubject->schoolClass->name . '_' .
            $classSubject->subject->name . '_' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($grades) {
            $file = fopen('php://output', 'w');

            // Header row
            fputcsv($file, [
                'Student Name',
                'Class Score (30%)',
                'Exam Score (70%)',
                'Total Score',
                'Letter Grade',
                'Remarks',
            ]);

            // Data rows
            foreach ($grades as $grade) {
                fputcsv($file, [
                    $grade->student->user->full_name ?? 'N/A',
                    $grade->class_score,
                    $grade->exam_score,
                    $grade->total_score,
                    $grade->letter_grade,
                    $grade->remarks,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Calculate statistics for a set of grades.
     */
    protected function calculateStatistics($grades): array
    {
        if ($grades->isEmpty()) {
            return [
                'average' => 0,
                'highest' => 0,
                'lowest' => 0,
                'pass_rate' => 0,
                'total_students' => 0,
                'graded_students' => 0,
            ];
        }

        $scores = $grades->pluck('total_score')->filter();

        return [
            'average' => round($scores->avg(), 2),
            'highest' => $scores->max(),
            'lowest' => $scores->min(),
            'pass_rate' => round($grades->where('letter_grade', '!=', 'F9')->count() / $grades->count() * 100, 1),
            'total_students' => $grades->count(),
            'graded_students' => $scores->count(),
        ];
    }

    /**
     * Calculate grade distribution.
     */
    protected function calculateGradeDistribution($grades): array
    {
        $distribution = [
            'A1' => 0, 'B2' => 0, 'B3' => 0, 'C4' => 0, 'C5' => 0,
            'C6' => 0, 'D7' => 0, 'E8' => 0, 'F9' => 0,
        ];

        foreach ($grades as $grade) {
            if (isset($distribution[$grade->letter_grade])) {
                $distribution[$grade->letter_grade]++;
            }
        }

        return $distribution;
    }
}
