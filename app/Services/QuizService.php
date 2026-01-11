<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\QuestionResponse;
use App\Models\StudentProfile;
use Illuminate\Support\Collection;

/**
 * QuizService - Handles quiz/exam management and auto-grading
 */
class QuizService
{
    /**
     * Start a quiz attempt for a student.
     */
    public function startAttempt(Quiz $quiz, StudentProfile $student): ?QuizAttempt
    {
        // Check if student can attempt
        if (!$quiz->canAttempt($student)) {
            return null;
        }

        // Create the attempt
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'started_at' => now(),
        ]);

        // Pre-create response records for each question
        foreach ($quiz->questions as $question) {
            QuestionResponse::create([
                'quiz_attempt_id' => $attempt->id,
                'question_id' => $question->id,
            ]);
        }

        return $attempt;
    }

    /**
     * Save a response for a question.
     */
    public function saveResponse(QuizAttempt $attempt, int $questionId, ?string $response): void
    {
        QuestionResponse::updateOrCreate(
            [
                'quiz_attempt_id' => $attempt->id,
                'question_id' => $questionId,
            ],
            [
                'response' => $response,
            ]
        );
    }

    /**
     * Submit and complete a quiz attempt.
     */
    public function submitAttempt(QuizAttempt $attempt): void
    {
        $attempt->complete();
    }

    /**
     * Auto-grade a quiz attempt.
     */
    public function autoGrade(QuizAttempt $attempt): array
    {
        $results = [
            'auto_graded' => 0,
            'manual_required' => 0,
            'total_auto_marks' => 0,
        ];

        foreach ($attempt->responses as $response) {
            $question = $response->question;

            if ($question->isAutoGradable()) {
                $isCorrect = $question->checkAnswer($response->response ?? '');
                $marks = $isCorrect ? $question->marks : 0;

                $response->update([
                    'is_correct' => $isCorrect,
                    'marks_obtained' => $marks,
                ]);

                $results['auto_graded']++;
                $results['total_auto_marks'] += $marks;
            } else {
                $results['manual_required']++;
            }
        }

        // Update attempt totals
        $totalMarks = $attempt->responses()->sum('marks_obtained');
        $allGraded = $results['manual_required'] === 0;

        $attempt->update([
            'total_marks_obtained' => $totalMarks,
            'is_graded' => $allGraded,
        ]);

        return $results;
    }

    /**
     * Manually grade a response.
     */
    public function gradeResponse(
        QuestionResponse $response,
        float $marks,
        bool $isCorrect
    ): void {
        $response->grade($marks, $isCorrect);
    }

    /**
     * Finalize grading for an attempt (after manual grading).
     */
    public function finalizeGrading(QuizAttempt $attempt, int $graderId): void
    {
        $attempt->calculateTotal($graderId);
    }

    /**
     * Get quiz statistics.
     */
    public function getQuizStatistics(Quiz $quiz): array
    {
        $attempts = $quiz->attempts()->completed()->graded()->get();

        if ($attempts->isEmpty()) {
            return [
                'total_attempts' => 0,
                'average_score' => 0,
                'highest_score' => 0,
                'lowest_score' => 0,
                'pass_rate' => 0,
            ];
        }

        $scores = $attempts->pluck('total_marks_obtained');
        $passingScore = $quiz->total_marks * 0.5; // 50% pass mark
        $passCount = $scores->filter(fn($s) => $s >= $passingScore)->count();

        return [
            'total_attempts' => $attempts->count(),
            'average_score' => round($scores->avg(), 2),
            'highest_score' => $scores->max(),
            'lowest_score' => $scores->min(),
            'pass_rate' => round(($passCount / $attempts->count()) * 100, 2),
        ];
    }

    /**
     * Get question-wise analysis.
     */
    public function getQuestionAnalysis(Quiz $quiz): Collection
    {
        return $quiz->questions->map(function ($question) {
            $responses = $question->responses()
                ->whereHas('quizAttempt', fn($q) => $q->completed())
                ->get();

            $total = $responses->count();
            $correct = $responses->where('is_correct', true)->count();

            return [
                'question_id' => $question->id,
                'question_text' => $question->question_text,
                'type' => $question->type,
                'marks' => $question->marks,
                'total_responses' => $total,
                'correct_responses' => $correct,
                'success_rate' => $total > 0 ? round(($correct / $total) * 100, 2) : 0,
            ];
        });
    }

    /**
     * Get student's quiz history for a class subject.
     */
    public function getStudentQuizHistory(StudentProfile $student, int $classSubjectId): Collection
    {
        return QuizAttempt::with('quiz')
            ->where('student_id', $student->id)
            ->whereHas('quiz', fn($q) => $q->where('class_subject_id', $classSubjectId))
            ->orderBy('started_at', 'desc')
            ->get()
            ->map(function ($attempt) {
                return [
                    'quiz_id' => $attempt->quiz_id,
                    'quiz_title' => $attempt->quiz->title,
                    'quiz_type' => $attempt->quiz->type,
                    'started_at' => $attempt->started_at,
                    'completed_at' => $attempt->completed_at,
                    'marks_obtained' => $attempt->total_marks_obtained,
                    'total_marks' => $attempt->quiz->total_marks,
                    'percentage' => $attempt->percentage,
                    'is_graded' => $attempt->is_graded,
                ];
            });
    }
}
