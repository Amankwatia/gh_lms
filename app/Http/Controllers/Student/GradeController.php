<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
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
     * Display the student's grades.
     */
    public function index(Request $request)
    {
        $student = $request->user()->studentProfile;

        $grades = $student->grades()
            ->with(['subject', 'classSubject.schoolClass', 'term.academicYear'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(fn($grade) => $grade->term->academicYear->name ?? 'Unknown');

        return view('student.grades.index', compact('grades'));
    }

    /**
     * View grades for a specific term.
     */
    public function term(Request $request, $termId)
    {
        $student = $request->user()->studentProfile;

        $grades = $student->grades()
            ->where('term_id', $termId)
            ->with(['subject', 'classSubject.schoolClass', 'term.academicYear'])
            ->get();

        if ($grades->isEmpty()) {
            abort(404);
        }

        $term = $grades->first()->term;

        // Calculate GPA and totals
        $totalScore = $grades->avg('total_score');
        $subjectCount = $grades->count();

        return view('student.grades.term', compact('grades', 'term', 'totalScore', 'subjectCount'));
    }

    /**
     * View report card.
     */
    public function reportCard(Request $request, $termId)
    {
        $student = $request->user()->studentProfile;

        $reportCard = $this->gradeService->generateReportCard($student->id, $termId);

        if (!$reportCard) {
            abort(404, 'Report card not available.');
        }

        return view('student.grades.report-card', compact('reportCard'));
    }

    /**
     * Download report card as PDF.
     */
    public function downloadReportCard(Request $request, $termId)
    {
        $student = $request->user()->studentProfile;

        $reportCard = $this->gradeService->generateReportCard($student->id, $termId);

        if (!$reportCard) {
            abort(404, 'Report card not available.');
        }

        // For now, redirect to view - PDF generation would require additional package
        return redirect()->route('student.grades.report-card', $termId)
            ->with('info', 'Print this page using Ctrl+P / Cmd+P');
    }

    /**
     * View academic progress/trends.
     */
    public function progress(Request $request)
    {
        $student = $request->user()->studentProfile;

        $grades = $student->grades()
            ->with(['subject', 'term.academicYear'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Group by term for trend analysis
        $termProgress = $grades->groupBy('term_id')->map(function ($termGrades) {
            return [
                'term' => $termGrades->first()->term,
                'average' => round($termGrades->avg('total_score'), 2),
                'subjects' => $termGrades->count(),
                'passed' => $termGrades->where('letter_grade', '!=', 'F9')->count(),
            ];
        })->values();

        // Subject-wise progress
        $subjectProgress = $grades->groupBy('subject_id')->map(function ($subjectGrades) {
            return [
                'subject' => $subjectGrades->first()->subject,
                'grades' => $subjectGrades->sortBy('created_at')->values(),
                'average' => round($subjectGrades->avg('total_score'), 2),
                'trend' => $this->calculateTrend($subjectGrades),
            ];
        })->values();

        return view('student.grades.progress', compact('termProgress', 'subjectProgress'));
    }

    /**
     * Calculate grade trend (improving, declining, stable).
     */
    protected function calculateTrend($grades): string
    {
        if ($grades->count() < 2) {
            return 'stable';
        }

        $sorted = $grades->sortBy('created_at')->values();
        $first = $sorted->first()->total_score;
        $last = $sorted->last()->total_score;

        $difference = $last - $first;

        if ($difference > 5) {
            return 'improving';
        } elseif ($difference < -5) {
            return 'declining';
        }

        return 'stable';
    }
}
