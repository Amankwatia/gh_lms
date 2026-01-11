<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'student_id',
        'started_at',
        'completed_at',
        'total_marks_obtained',
        'is_graded',
        'graded_by',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'total_marks_obtained' => 'decimal:2',
            'is_graded' => 'boolean',
        ];
    }

    /**
     * Get the quiz.
     */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Get the student.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    /**
     * Get the grader.
     */
    public function grader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'graded_by');
    }

    /**
     * Get responses for this attempt.
     */
    public function responses(): HasMany
    {
        return $this->hasMany(QuestionResponse::class);
    }

    /**
     * Check if the attempt is in progress.
     */
    public function isInProgress(): bool
    {
        return $this->started_at !== null && $this->completed_at === null;
    }

    /**
     * Check if the attempt is completed.
     */
    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    /**
     * Check if time is expired for this attempt.
     */
    public function isTimeExpired(): bool
    {
        if (!$this->started_at) {
            return false;
        }

        $endTime = $this->started_at->addMinutes($this->quiz->duration_minutes);
        return now()->isAfter($endTime);
    }

    /**
     * Get remaining time in seconds.
     */
    public function getRemainingTimeAttribute(): int
    {
        if (!$this->started_at || $this->isCompleted()) {
            return 0;
        }

        $endTime = $this->started_at->addMinutes($this->quiz->duration_minutes);
        $remaining = now()->diffInSeconds($endTime, false);

        return max(0, $remaining);
    }

    /**
     * Get percentage score.
     */
    public function getPercentageAttribute(): ?float
    {
        if (!$this->is_graded || $this->quiz->total_marks == 0) {
            return null;
        }

        return round(($this->total_marks_obtained / $this->quiz->total_marks) * 100, 2);
    }

    /**
     * Start the attempt.
     */
    public function start(): void
    {
        $this->update(['started_at' => now()]);
    }

    /**
     * Complete the attempt.
     */
    public function complete(): void
    {
        $this->update(['completed_at' => now()]);
        $this->autoGrade();
    }

    /**
     * Auto-grade the attempt (for auto-gradable questions).
     */
    public function autoGrade(): void
    {
        $totalMarks = 0;
        $allAutoGraded = true;

        foreach ($this->responses as $response) {
            $question = $response->question;

            if ($question->isAutoGradable()) {
                $isCorrect = $question->checkAnswer($response->response ?? '');
                $marks = $isCorrect ? $question->marks : 0;

                $response->update([
                    'is_correct' => $isCorrect,
                    'marks_obtained' => $marks,
                ]);

                $totalMarks += $marks;
            } else {
                // Has manual grading questions
                $allAutoGraded = false;
                
                // Add any already graded manual question marks
                if ($response->marks_obtained !== null) {
                    $totalMarks += $response->marks_obtained;
                }
            }
        }

        $this->update([
            'total_marks_obtained' => $totalMarks,
            'is_graded' => $allAutoGraded,
        ]);
    }

    /**
     * Manually grade the attempt (update totals after manual grading).
     */
    public function calculateTotal(int $graderId): void
    {
        $totalMarks = $this->responses()->sum('marks_obtained');

        $this->update([
            'total_marks_obtained' => $totalMarks,
            'is_graded' => true,
            'graded_by' => $graderId,
        ]);
    }

    /**
     * Scope to get completed attempts.
     */
    public function scopeCompleted($query)
    {
        return $query->whereNotNull('completed_at');
    }

    /**
     * Scope to get graded attempts.
     */
    public function scopeGraded($query)
    {
        return $query->where('is_graded', true);
    }
}
