<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\StudentProfile;
use App\Models\Attendance;
use App\Models\AssignmentSubmission;
use App\Models\QuizAttempt;
use App\Models\Term;
use Illuminate\Support\Collection;

/**
 * GradeService - Handles grade calculations and Ghana SHS grading logic
 */
class GradeService
{
    /**
     * Calculate and save grades for a student in a subject.
     */
    public function saveGrade(
        int $studentId,
        int $classSubjectId,
        int $termId,
        ?float $classScore,
        ?float $examScore,
        ?string $remarks,
        int $recordedBy
    ): Grade {
        return Grade::updateOrCreate(
            [
                'student_id' => $studentId,
                'class_subject_id' => $classSubjectId,
                'term_id' => $termId,
            ],
            [
                'class_score' => $classScore,
                'exam_score' => $examScore,
                'remarks' => $remarks,
                'recorded_by' => $recordedBy,
            ]
        );
    }

    /**
     * Get student report card for a term.
     */
    public function getStudentReportCard(StudentProfile $student, Term $term): array
    {
        $grades = Grade::with(['classSubject.subject', 'classSubject.schoolClass'])
            ->where('student_id', $student->id)
            ->where('term_id', $term->id)
            ->get();

        $totalScore = 0;
        $subjectCount = 0;
        $subjects = [];

        foreach ($grades as $grade) {
            $subjects[] = [
                'subject' => $grade->classSubject->subject->name,
                'class_score' => $grade->class_score,
                'exam_score' => $grade->exam_score,
                'total_score' => $grade->total_score,
                'grade' => $grade->grade_letter,
                'interpretation' => $grade->interpretation,
                'remarks' => $grade->remarks,
            ];

            if ($grade->total_score !== null) {
                $totalScore += $grade->total_score;
                $subjectCount++;
            }
        }

        $average = $subjectCount > 0 ? round($totalScore / $subjectCount, 2) : 0;

        return [
            'student' => [
                'name' => $student->user->full_name,
                'id_number' => $student->student_id_number,
                'class' => $student->current_class?->name ?? 'N/A',
            ],
            'term' => [
                'name' => $term->name,
                'academic_year' => $term->academicYear->name,
            ],
            'subjects' => $subjects,
            'summary' => [
                'total_subjects' => $subjectCount,
                'average_score' => $average,
                'overall_grade' => Grade::getGradeLetter($average),
                'overall_interpretation' => Grade::getInterpretation(Grade::getGradeLetter($average)),
            ],
        ];
    }

    /**
     * Calculate class rankings for a term.
     */
    public function getClassRankings(int $classId, int $termId): Collection
    {
        $students = StudentProfile::whereHas('classEnrollments', function ($query) use ($classId) {
            $query->where('class_id', $classId)->active()->currentYear();
        })->get();

        $rankings = collect();

        foreach ($students as $student) {
            $grades = Grade::where('student_id', $student->id)
                ->where('term_id', $termId)
                ->whereNotNull('total_score')
                ->get();

            if ($grades->isEmpty()) {
                continue;
            }

            $average = $grades->avg('total_score');

            $rankings->push([
                'student_id' => $student->id,
                'student_name' => $student->user->full_name,
                'average' => round($average, 2),
                'grade' => Grade::getGradeLetter($average),
                'subjects_count' => $grades->count(),
            ]);
        }

        // Sort by average descending and add rank
        return $rankings->sortByDesc('average')
            ->values()
            ->map(function ($item, $index) {
                $item['rank'] = $index + 1;
                return $item;
            });
    }

    /**
     * Get subject performance analysis.
     */
    public function getSubjectAnalysis(int $classSubjectId, int $termId): array
    {
        $grades = Grade::where('class_subject_id', $classSubjectId)
            ->where('term_id', $termId)
            ->whereNotNull('total_score')
            ->get();

        if ($grades->isEmpty()) {
            return [
                'total_students' => 0,
                'average' => 0,
                'highest' => 0,
                'lowest' => 0,
                'pass_rate' => 0,
                'grade_distribution' => [],
            ];
        }

        $gradeDistribution = [];
        foreach (Grade::GRADING_SCALE as $scale) {
            $gradeDistribution[$scale['grade']] = $grades->where('grade_letter', $scale['grade'])->count();
        }

        $passCount = $grades->filter(fn($g) => $g->isPassing())->count();

        return [
            'total_students' => $grades->count(),
            'average' => round($grades->avg('total_score'), 2),
            'highest' => $grades->max('total_score'),
            'lowest' => $grades->min('total_score'),
            'pass_rate' => round(($passCount / $grades->count()) * 100, 2),
            'grade_distribution' => $gradeDistribution,
        ];
    }
}
